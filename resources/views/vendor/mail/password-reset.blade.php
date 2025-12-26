<x-mail::message>
# Réinitialisation de votre mot de passe

Bonjour {{ $user->name ?? 'cher utilisateur' }},

Vous avez demandé une réinitialisation de mot de passe pour votre compte sur **ProductReview**.

Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :

<x-mail::button :url="$actionUrl" color="primary">
    Réinitialiser mon mot de passe
</x-mail::button>

Ce lien expirera dans **{{ config('auth.passwords.users.expire', 60) }} minutes** pour des raisons de sécurité.

Si vous n'avez pas demandé cette réinitialisation, ignorez cet email : personne ne pourra changer votre mot de passe.

À bientôt sur ProductReview !

**L’équipe ProductReview**

<small>Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
{{ $actionUrl }}</small>
</x-mail::message>