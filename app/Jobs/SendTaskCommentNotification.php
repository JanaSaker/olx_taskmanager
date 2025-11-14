<?php

namespace App\Jobs;

use App\Mail\TaskCommentAdded;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;

class SendTaskCommentNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function handle(): void
    {
        $comment = $this->comment->load(['task.user', 'user']);

        $taskOwner = $comment->task->user;

        if (!$taskOwner || !$taskOwner->email) {
            return; 
        }

        // Send email to task owner
        Mail::to($taskOwner->email)->send(new TaskCommentAdded($comment));
    }
}
