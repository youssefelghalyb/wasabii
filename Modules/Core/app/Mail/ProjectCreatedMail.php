<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Project;

class ProjectCreatedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Project $project) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "Your project “{$this->project->title}” is set up",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.project-created');
    }
}
