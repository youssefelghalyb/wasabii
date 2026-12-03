<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Modules\Core\Enums\ChangeRequestStatus;
use Modules\Core\Mail\ChangeRequestRespondedMail;
use Modules\Core\Mail\ChangeRequestSubmittedMail;
use Modules\Core\Models\ChangeRequest;
use Modules\Core\Models\Project;

class ChangeRequestService extends Service
{
    public function __construct(private NotificationRecipients $recipients) {}

    public function submit(Project $project, User $user, array $data): ChangeRequest
    {
        $request = $project->changeRequests()->create($data + ['user_id' => $user->id, 'status' => ChangeRequestStatus::Pending]);
        $project->logActivity("{$user->name} requested: {$request->title}", $user->id);

        $staff = $this->recipients->staff();
        if ($staff->isNotEmpty()) {
            Mail::to($staff)->send(new ChangeRequestSubmittedMail($request));
        }

        return $request;
    }

    public function respond(ChangeRequest $request, array $data): ChangeRequest
    {
        $previous = $request->status;
        $request->fill($data);
        $request->responded_at = now();
        $request->save();

        if ($previous !== $request->status || filled($data['admin_response'] ?? null)) {
            Mail::to($this->recipients->client($request->project))->send(new ChangeRequestRespondedMail($request));
        }

        $request->project->logActivity("Request “{$request->title}” marked {$request->status->label()}");

        return $request;
    }
}
