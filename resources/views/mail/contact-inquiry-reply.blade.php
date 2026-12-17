<x-mail::message>
# Hello {{ $recipientName }},

{{ $reply }}

<x-mail::panel>
Your original message:

{{ $originalMessage }}
</x-mail::panel>

Warmly,<br>
The {{ config('app.name') }} team
</x-mail::message>
