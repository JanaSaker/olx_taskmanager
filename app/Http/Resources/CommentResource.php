<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CommentResource extends JsonResource
{
    public function toArray($request): array
    {
 /** @var FilesystemAdapter $disk */
$disk = Storage::disk('s3');

return [
    'id'             => $this->id,
    'body'           => $this->body,
    'attachment_url' => $this->attachment_path
        ? $disk->url($this->attachment_path)
        : null,
    'user'           => new UserResource($this->whenLoaded('user')),
    'created_at'     => $this->created_at,
];
    }
}
