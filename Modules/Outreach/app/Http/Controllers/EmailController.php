<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Exceptions\MailSafetyException;
use Modules\Outreach\Http\Requests\EmailRequest;
use Modules\Outreach\Jobs\GenerateEmailJob;
use Modules\Outreach\Jobs\SendTestEmailJob;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\EmailGenerationService;
use Modules\Outreach\Support\LocalMailGuard;

class EmailController extends Controller
{
    public function __construct(private EmailGenerationService $emails) {}

    public function show(OutreachCompany $company, LocalMailGuard $guard)
    {
        $company->load(['campaign', 'email.logs', 'landingPage', 'primaryContact']);

        return view('outreach::admin.emails.show', ['company' => $company, 'email' => $company->email, 'mail' => $guard->status()]);
    }

    public function update(EmailRequest $request, OutreachCompany $company)
    {
        $email = $company->email ?? abort(404);
        try {
            $this->emails->update($email, $request->input('subject'), $request->input('body'));
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Email saved. Approve it when you are happy with it.');
    }

    public function generate(OutreachCompany $company)
    {
        if (! $company->research || ! $company->landingPage) {
            return back()->with('error', 'Research and a landing page are required first.');
        }
        GenerateEmailJob::dispatch($company->id, true);

        return back()->with('success', 'Email generation queued.');
    }

    public function decide(Request $request, OutreachCompany $company, string $op)
    {
        $email = $company->email ?? abort(404);

        try {
            if ($op === 'approve') {
                $this->emails->approve($email);

                return back()->with('success', 'Email approved.');
            }
            if ($op === 'reject') {
                $this->emails->reject($email);

                return back()->with('success', 'Email rejected.');
            }

            // send / retry: the job re-checks test mode and the mailer before delivering.
            if (! in_array($email->status, [EmailStatus::Approved, EmailStatus::Failed], true) || ! $email->approved_at) {
                return back()->with('error', 'Approve the email before sending.');
            }
            SendTestEmailJob::dispatch($email->id);

            return back()->with('success', 'Queued for delivery to the TEST inbox only.');
        } catch (MailSafetyException|\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
