<?php

namespace Modules\Website\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Core\Services\InquiryService;
use Modules\Website\Http\Requests\ContactRequest;

class ContactController extends Controller
{
    public function show()
    {
        return view('website::pages.contact');
    }

    public function store(ContactRequest $request, InquiryService $inquiries)
    {
        // Honeypot: bots fill the hidden field, humans never see it.
        if (filled($request->input('website'))) {
            return redirect()->route('website.contact')->with('sent', true);
        }

        $inquiries->submit($request->safe()->only(['name', 'email', 'need', 'details']), $request->ip());

        return redirect()->route('website.contact')->with('sent', true);
    }
}
