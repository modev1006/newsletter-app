<x-mail::message>
# Bienvenue chez nous !

Merci de vous être inscrit à notre newsletter. Pour finaliser votre inscription et commencer à recevoir nos actualités, merci de confirmer votre adresse email en cliquant sur le bouton ci-dessous.

<x-mail::button :url="route('verify', ['token' => $subscriber->token])">
Confirmer mon inscription
</x-mail::button>

Si vous n'avez pas sollicité cette inscription, vous pouvez ignorer cet email.

Merci,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
