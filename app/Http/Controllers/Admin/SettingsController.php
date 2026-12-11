<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Setting};
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class SettingsController extends Controller
{
    private const KEYS = ['business_name', 'business_email', 'phone', 'whatsapp_number', 'address', 'business_hours', 'max_events_per_day', 'quotation_valid_days', 'about_text', 'google_maps_url', 'facebook_url', 'instagram_url', 'tiktok_url', 'youtube_url'];

    public function edit() { return view('admin.settings.edit', ['s' => Setting::pluck('value', 'key')]); }

    public function update(Request $r)
    {
        $d = $r->validate(['business_name' => 'required|max:120', 'business_email' => 'nullable|email', 'phone' => 'nullable|max:30',
            'whatsapp_number' => 'required|max:30', 'address' => 'nullable|max:255', 'business_hours' => 'nullable|max:255',
            'max_events_per_day' => 'nullable|integer|min:0|max:100', 'quotation_valid_days' => 'nullable|integer|min:1|max:90', 'about_text' => 'nullable|max:5000', 'google_maps_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:255', 'instagram_url' => 'nullable|url|max:255', 'tiktok_url' => 'nullable|url|max:255', 'youtube_url' => 'nullable|url|max:255']);
        try { $d['whatsapp_number'] = '+' . WhatsAppService::normalize($d['whatsapp_number']); }   // stored in international form
        catch (InvalidArgumentException) { return back()->withInput()->withErrors(['whatsapp_number' => 'Enter a valid phone number.']); }
        foreach (self::KEYS as $k) Setting::updateOrCreate(['key' => $k], ['value' => $d[$k] ?? null]);
        AuditLog::record('settings.updated', null, ['whatsapp_number' => $d['whatsapp_number']]);   // never log secrets
        return back()->with('ok', 'Settings saved. All WhatsApp links now use the new number.');
    }
}
