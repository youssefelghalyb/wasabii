<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\InquiryStatus;
use Modules\Core\Models\Inquiry;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $inquiries = Inquiry::when($request->status, fn ($q, $s) => $q->where('status', $s))->latest()->paginate(15)->withQueryString();

        return view('admin::inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        if ($inquiry->status === InquiryStatus::New) {
            $inquiry->update(['status' => InquiryStatus::Read]);
        }

        return view('admin::inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate(['status' => ['required', Rule::enum(InquiryStatus::class)]]);
        $inquiry->update($data);

        return back()->with('success', 'Inquiry marked '.$inquiry->status->label().'.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted.');
    }
}
