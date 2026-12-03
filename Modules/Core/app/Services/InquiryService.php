<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\Mail;
use Modules\Core\Mail\InquiryAutoReplyMail;
use Modules\Core\Mail\InquiryReceivedMail;
use Modules\Core\Models\Inquiry;

class InquiryService extends Service
{
    public function __construct(private NotificationRecipients $recipients) {}

    public function submit(array $data, ?string $ip = null): Inquiry
    {
        $inquiry = Inquiry::create($data + ['ip_address' => $ip]);

        $staff = $this->recipients->staff();
        if ($staff->isNotEmpty()) {
            Mail::to($staff)->send(new InquiryReceivedMail($inquiry));
        }
        Mail::to($inquiry->email)->send(new InquiryAutoReplyMail($inquiry));

        return $inquiry;
    }
}
