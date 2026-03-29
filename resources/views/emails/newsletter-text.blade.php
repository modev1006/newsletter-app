{{ $newsletter->subject }}
================================================================================

@if($subscriber->name)Bonjour {{ $subscriber->name }},@else Bonjour,@endif

{!! strip_tags(str_replace(['<br>', '<br/>', '<br />', '<p>', '</p>'], "\n", $newsletter->body)) !!}

--------------------------------------------------------------------------------
Vous recevez cet email car vous êtes abonné à notre newsletter avec l'adresse
{{ $subscriber->email }}.

Pour vous désabonner : {{ route('unsubscribe', $subscriber->token) }}

© {{ date('Y') }} {{ config('app.name') }}
