{{-- Réinitialisation de mot de passe --}}
@extends('emails.layout')

@section('email_content')
    <h1 style="text-align: center; color: #007bff; margin-bottom: 30px;">
        Réinitialisation de votre mot de passe
    </h1>

    <p>Bonjour {{ $notifiable->name ?? 'cher utilisateur' }},</p>

    <p>Vous avez demandé une réinitialisation de mot de passe pour votre compte AvisConnect.</p>

    <p>Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :</p>
    
    <p style="text-align: center; margin: 40px 0;">
        <a href="{{ $actionUrl }}" class="button">
            Réinitialiser mon mot de passe
        </a>
    </p>

    <p>Ce lien expire dans <strong>{{ config('auth.passwords.users.expire', 60) }} minutes</strong>.</p>

    <p>Si vous n’êtes pas à l’origine de cette demande, ignorez cet email.</p>

    <p>Cordialement,<br><strong>L’équipe AvisConnect</strong></p>

    <p><small>Si le bouton ne fonctionne pas, copiez ce lien :<br>{{ $actionUrl }}</small></p>
@endsection