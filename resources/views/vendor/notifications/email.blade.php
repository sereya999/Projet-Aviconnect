<x-mail::message>
# Vérification de votre adresse email

Bonjour {{ $user->name ?? 'cher utilisateur' }},

Merci de vous être inscrit sur **ProductReview** !

Pour activer votre compte et commencer à publier vos avis sur les produits, veuillez cliquer sur le bouton ci-dessous :

<x-mail::button :url="$url" color="primary">
    Vérifier mon email maintenant
</x-mail::button>

Ce lien est valable pendant **60 minutes** pour des raisons de sécurité.

Si vous n’avez pas créé de compte sur ProductReview, vous pouvez ignorer cet email en toute sécurité.

À très bientôt sur le site !  
**L’équipe ProductReview**

<small>Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
{{ $url }}</small>
</x-mail::message>