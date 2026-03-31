{{-- resources/views/vendor/notifications/email.blade.php --}}

@extends('emails.layout')

@section('email_content')
    <h1 style="text-align: center; color: #007bff; margin-bottom: 30px;">
        {{ $subject ?? 'Notification AvisConnect' }}
    </h1>

    {!! $content ?? '' !!}

    @if(isset($actionText) && isset($actionUrl))
        <p style="text-align: center; margin: 40px 0;">
            <a href="{{ $actionUrl }}" class="button">
                {{ $actionText }}
            </a>
        </p>
    @endif

    <p>
        Cordialement,<br>
        <strong>L’équipe AvisConnect</strong>
    </p>

    <p>
        <small>
            Si vous avez reçu cet email par erreur, ignorez-le simplement.
            @if(isset($actionUrl))
                <br>Lien direct : {{ $actionUrl }}
            @endif
        </small>
    </p>
@endsection