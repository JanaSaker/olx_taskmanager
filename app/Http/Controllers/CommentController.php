<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Http\Resources\CommentResource;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\TaskCommentAdded;

class CommentController extends Controller
{
    public function store(CommentStoreRequest $request, Task $task)
    {
        $validated = $request->validated();

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = Storage::disk('s3')->put(
                'attachments',
                $request->file('attachment')
            );
        }

        $comment = $task->comments()->create([
            'user_id'         => $request->user()->id,
            'body'            => $validated['body'],
            'attachment_path' => $attachmentPath,
        ]);

        Mail::to($task->user->email)
            ->queue(new TaskCommentAdded($comment));

        return new CommentResource($comment->load(['user']));
    }
}
