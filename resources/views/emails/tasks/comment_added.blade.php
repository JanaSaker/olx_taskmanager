@component('mail::message')
# New Comment on Task: {{ $comment->task->title }}

{{ $comment->user->name }} wrote:

> "{{ $comment->body }}"

Thanks,  
{{ config('app.name') }}
@endcomponent
