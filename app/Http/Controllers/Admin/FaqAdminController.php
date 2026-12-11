<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Faq};
use Illuminate\Http\Request;

class FaqAdminController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.faqs.index', ['faqs' => Faq::orderBy('sort_order')->get(), 'edit' => $r->edit ? Faq::findOrFail($r->edit) : new Faq]);
    }

    public function save(Request $r, ?Faq $faq = null)
    {
        $d = $r->validate(['question.en' => 'required|max:255', 'question.ur' => 'nullable|max:255', 'answer.en' => 'required|max:2000', 'answer.ur' => 'nullable|max:2000', 'sort_order' => 'nullable|integer']);
        $faq = $faq ?? new Faq;
        $faq->fill(['question' => array_filter($d['question']), 'answer' => array_filter($d['answer']), 'sort_order' => $d['sort_order'] ?? 0, 'is_published' => $r->boolean('is_published')])->save();
        AuditLog::record('faq.saved', $faq);
        return redirect()->route('admin.faqs');
    }

    public function destroy(Faq $faq) { $faq->delete(); AuditLog::record('faq.deleted'); return back(); }
}