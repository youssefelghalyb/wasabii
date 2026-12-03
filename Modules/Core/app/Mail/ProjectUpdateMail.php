<?php

namespace Modules\Core\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Core\Models\Project;
use Modules\Core\Models\ProjectUpdate;

class ProjectUpdateMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Project $project, public ProjectUpdate $update) {}

    public function envelope(): Envelope
    {
        $brand = config('core.brand.name');

        return new Envelope(
            subject: "{$this->project->title}: {$this->update->title}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'core::mail.project-update');
    }
}
