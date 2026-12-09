<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\MaterialAttachment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function materialAttachment(int $id): StreamedResponse
    {
        $attachment = MaterialAttachment::findOrFail($id);
        abort_unless(Storage::disk('public')->exists($attachment->file_path), 404);

        return Storage::disk('public')->response($attachment->file_path, $attachment->file_name);
    }

    public function assignmentAttachment(int $id): StreamedResponse
    {
        $assignment = Assignment::findOrFail($id);
        abort_unless($assignment->attachment_path && Storage::disk('public')->exists($assignment->attachment_path), 404);

        return Storage::disk('public')->response($assignment->attachment_path, $assignment->attachment_name);
    }

    public function submissionAttachment(int $id): StreamedResponse
    {
        $submission = AssignmentSubmission::findOrFail($id);
        abort_unless($submission->file_path && Storage::disk('public')->exists($submission->file_path), 404);

        return Storage::disk('public')->response($submission->file_path, $submission->file_name);
    }
}
