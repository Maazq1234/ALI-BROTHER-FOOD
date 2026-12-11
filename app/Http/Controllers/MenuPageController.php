<?php
namespace App\Http\Controllers;

use App\Jobs\SendLoggedMail;
use App\Models\{Booking, BookingStatusHistory, MenuDish, MenuPackage, MenuSection, Setting};
use App\Services\{BookingService, MenuPricing};
use App\Support\BookingReference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class MenuPageController extends Controller
{
    public function index()
    {
        $slots = config('abf.single_slots');
        $secs = MenuSection::orderBy('sort_order')->get()->keyBy('id');
        $active = MenuDish::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        // Single Dish Menu: one list per category (admin assigns dishes to a category).
        $single = [];
        foreach ($slots as $key => $label) {
            $single[$key] = ['label' => $label, 'dishes' => $active->where('single_slot', $key)->values()];
        }
        $singleReady = collect($single)->every(fn ($s) => $s['dishes']->isNotEmpty());

        // Multiple Dish Menu: all active dishes admin has marked for it, grouped by section.
        $multi = $active->where('in_multiple', true)->groupBy('section_id');
        $sections = $secs->where('is_active', true)->filter(fn ($s) => $multi->has($s->id))->values();

        $packages = MenuPackage::where('is_active', true)->orderBy('sort_order')->with('dishes')->get();
        $groups = []; $pk = []; $nm = [];
        foreach ($packages as $p) {
            $act = $p->dishes->where('is_active', true);
            $groups[$p->id] = $act->sortBy(fn ($d) => (($secs[$d->section_id]->sort_order ?? 0) * 1000000) + ($d->sort_order * 1000) + $d->id)->groupBy('section_id');
            $pk[$p->id] = $act->pluck('id')->values()->all();
        }
        foreach ($active as $d) $nm[$d->id] = ['n' => $d->t('name'), 's' => $secs->get($d->section_id)?->t('name') ?? ''];
        $slotOf = [];
        foreach ($single as $key => $s) foreach ($s['dishes'] as $d) $slotOf[$d->id] = $key;
        $cfg = ['packages' => (object) $pk, 'names' => (object) $nm, 'slots' => $slots, 'slotOf' => (object) $slotOf,
            'old' => ['type' => old('menu_type'), 'dishes' => array_map('intval', (array) old('dishes', [])), 'pkg' => old('package_id') ? (int) old('package_id') : null]];

        return view('menu.page', ['sections' => $sections, 'dishes' => $multi, 'packages' => $packages, 'groups' => $groups, 'secs' => $secs,
            'single' => $single, 'singleReady' => $singleReady, 'cfg' => $cfg, 'hero' => Setting::get('menu_hero_image'),
            'rates' => ['single' => MenuPricing::publicRate('single'), 'multiple' => MenuPricing::publicRate('multiple')]]);
    }

    public function book(Request $r, BookingService $svc)
    {
        try {
        $d = $r->validate([
            'name' => 'required|string|max:120', 'phone' => ['required', 'regex:/^\+?[0-9 \-]{10,16}$/'], 'email' => 'nullable|email',
            'event_type' => 'required|string|max:60', 'event_date' => 'required|date|after:today', 'event_time' => ['required', 'date_format:H:i'],
            'location' => 'required|string|max:255',
            'guests' => 'required|integer|min:1|max:5000', 'notes' => 'nullable|string|max:2000', 'menu_type' => 'required|in:single,multiple',
            'package_id' => 'nullable|integer', 'dishes' => 'nullable|array|max:200', 'dishes.*' => 'integer',
            'nonce' => 'required|string|max:64', 'accept_terms' => 'accepted', 'website' => 'prohibited',
        ], ['menu_type.required' => 'Please choose the Single Dish Menu or the Multiple Dish Menu.', 'event_time.required' => 'Please enter the event time.', 'accept_terms.accepted' => 'Please tick the box to confirm you understand this is a request.', 'event_date.after' => 'The event date must be a future date.']);
        } catch (ValidationException $e) { return $this->fail($e->errors()); }

        $type = $d['menu_type'];
        $raw = array_map('intval', $d['dishes'] ?? []);
        $ids = array_values(array_unique($raw));
        if (count($ids) !== count($raw)) return $this->fail(['dishes' => 'The same dish was selected twice. Please select each dish only once.']);

        $dishes = MenuDish::with('section')->whereIn('id', $ids)->where('is_active', true)->get();
        if ($dishes->count() !== count($ids)) return $this->fail(['dishes' => 'Some selected dishes are no longer available.']);

        $slots = config('abf.single_slots');
        $pkg = null;
        if ($type === 'single') {
            // Exactly ONE dish from EACH category: Rice, Qorma, Sweet, Drinks, Bread.
            $errs = [];
            foreach ($slots as $key => $label) {
                $n = $dishes->where('single_slot', $key)->count();
                if ($n === 0) $errs[] = "Please select one item from {$label}.";
                elseif ($n > 1) $errs[] = "Please select ONLY ONE item from {$label}.";
            }
            if ($dishes->whereNull('single_slot')->isNotEmpty()) $errs[] = 'Some selected dishes are not part of the Single Dish Menu.';
            if ($errs) return $this->fail(['dishes' => $errs]);
        } else {
            if (!empty($d['package_id'])) {
                $pkg = MenuPackage::where('is_active', true)->with('dishes')->find($d['package_id']);
                if (!$pkg) return $this->fail(['package_id' => 'That package is no longer available.']);
            }
            if (!$pkg && !$ids) return $this->fail(['dishes' => 'Please choose at least one dish for your menu.']);
            $inPkg = $pkg ? $pkg->dishes->pluck('id')->all() : [];
            if ($dishes->contains(fn ($x) => !$x->in_multiple && !in_array($x->id, $inPkg, true))) {
                return $this->fail(['dishes' => 'Some selected dishes are not part of the Multiple Dish Menu.']);
            }
        }

        $key = hash('sha256', 'menu:' . $d['nonce']);
        if ($dup = Booking::where('idempotency_key', $key)->first()) return redirect()->route('menu.thanks', $dup->reference);

        // Same phone + same event date with a request still open = probable duplicate.
        $tail = substr(preg_replace('/\D+/', '', $d['phone']), -10);
        $open = Booking::whereDate('event_date', $d['event_date'])->whereNotIn('status', ['cancelled', 'rejected', 'completed'])->get()
            ->first(fn ($x) => substr(preg_replace('/\D+/', '', (string) $x->phone), -10) === $tail);
        if ($open) return $this->fail(['phone' => 'You already have an open request for that date (reference ' . $open->reference . '). Please contact us if you want to change it.']);

        try { $svc->assertDateOpen($d['event_date']); }
        catch (RuntimeException $e) { return $this->fail(['event_date' => $e->getMessage()]); }

        $b = DB::transaction(function () use ($d, $dishes, $pkg, $key, $type, $slots) {
            $b = BookingReference::retry(fn ($ref) => Booking::create(['reference' => $ref, 'user_id' => auth()->id(),
                'name' => $d['name'], 'phone' => $d['phone'], 'email' => $d['email'] ?? null, 'event_type' => $d['event_type'],
                'event_date' => $d['event_date'], 'event_time' => $d['event_time'], 'location' => $d['location'], 'guests' => $d['guests'], 'notes' => $d['notes'] ?? null,
                'snapshot' => ['type' => 'menu', 'lines' => []], 'estimated_total' => 0, 'booking_type' => 'menu', 'menu_type' => $type,
                'menu_package_id' => $pkg?->id, 'package_name' => $pkg?->t('name'), 'idempotency_key' => $key]));
            foreach ($dishes as $x) {
                DB::table('booking_menu_dishes')->insert(['booking_id' => $b->id, 'menu_dish_id' => $x->id, 'dish_name' => $x->t('name'),
                    'section_name' => $type === 'single' ? $slots[$x->single_slot] : $x->section->t('name'), 'created_at' => now(), 'updated_at' => now()]);
            }
            BookingStatusHistory::create(['booking_id' => $b->id, 'to_status' => 'new_request', 'note' => 'Menu request submitted online (' . ($type === 'single' ? 'Single' : 'Multiple') . ' Dish Menu)']);
            return $b;
        });
        try {   // the order is already saved: a mail problem must not hide that or make the customer submit twice
            SendLoggedMail::notify('booking_received', $b->email, 'We received your menu request ' . $b->reference,
                ['Thank you ' . $b->name . '. We will review your menu and send you a per-head quotation. This is not yet a confirmed booking.', 'Reference: ' . $b->reference], $b->id);
            SendLoggedMail::notify('admin_new_booking', Setting::get('business_email'), 'New menu request ' . $b->reference,
                [$b->name . ' ' . $b->phone . ', ' . $b->event_date->toDateString() . ', ' . $b->guests . ' guests, ' . $b->menuTypeLabel()], $b->id);
        } catch (Throwable $e) { report($e); }
        return redirect()->route('menu.thanks', $b->reference);
    }

    public function thanks(string $ref)
    {
        $b = Booking::where('reference', $ref)->firstOrFail();
        return view('menu.thanks', ['ref' => $b->reference, 'wa' => Setting::whatsapp()->link('Menu request ' . $b->reference)]);
    }

    /** Back to the booking form WITH the messages and what the customer typed, so a failed submit is never silent. */
    private function fail(array $errors)
    {
        return redirect()->to(route('menu') . '#booking')->withInput()->withErrors($errors);
    }
}
