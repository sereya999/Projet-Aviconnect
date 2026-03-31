{{-- Vérification d'email --}}
@extends('emails.layout')

@section('email_content')
    <h1 style="text-align: center; color: #007bff; margin-bottom: 30px;">
        Vérification de votre adresse email
    </h1>

    <p>Bonjour {{ $notifiable->name ?? 'cher utilisateur' }},</p>

    <p>Merci de vous être inscrit sur <strong>AvisConnect</strong> !</p>

    <p>Pour activer votre compte et commencer à publier vos avis, cliquez sur le bouton ci-dessous :</p>

    <p style="text-align: center; margin: 40px 0;">
        <a href="{{ $url }}" class="button">
            Vérifier mon email maintenant
        </a>
    </p>

    <p>Ce lien est valable pendant <strong>60 minutes</strong>.</p>

    <p>Si vous n’avez pas créé de compte, ignorez cet email.</p>

    <p>À très bientôt !<br><strong>L’équipe AvisConnect</strong></p>

    <p><small>Si le bouton ne fonctionne pas :<br>{{ $url }}</small></p>
@endsection