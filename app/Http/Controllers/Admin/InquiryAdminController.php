<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, ContactInquiry};
use Illuminate\Http\Request;

/** Contact messages. "handled" in the database means READ. */
class InquiryAdminController extends Controller
{
    public function index(Request $r)
    {
        $items = ContactInquiry::query()
            ->when($r->filter === 'unread', fn ($q) => $q->where('handled', false))
            ->when($r->filter === 'read', fn ($q) => $q->where('handled', true))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('message', 'like', "%$s%")))
            ->orderBy('handled')->latest('id')->paginate(20)->withQueryString();
        return view('admin.inquiries.index', ['items' => $items, 'unread' => ContactInquiry::where('handled', false)->count()]);
    }

    public function show(ContactInquiry $inquiry)
    {
        if (!$inquiry->handled) $inquiry->update(['handled' => true]);   // opening a message marks it read
        return view('admin.inquiries.show', ['i' => $inquiry]);
    }

    public function toggle(ContactInquiry $inquiry)
    {
        $inquiry->update(['handled' => !$inquiry->handled]);
        AuditLog::record('inquiry.toggled', $inquiry);
        return back()->with('ok', $inquiry->handled ? 'Marked as read.' : 'Marked as unread.');
    }

    public function destroy(ContactInquiry $inquiry)
    {
        $inquiry->delete();
        AuditLog::record('inquiry.deleted');
        return redirect()->route('admin.inquiries')->with('ok', 'Message deleted.');
    }
}
