@extends('emails.layouts.app')

@section('content')

<h2 style="margin-top: 0; color: #1a202c;">Nouveau message de contact</h2>

<p>Bonjour,</p>

<p>Vous avez reçu le message suivant via le formulaire de contact :</p>

<div style="background: #f8fafc; padding: 24px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #007bff;">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 10px 0; font-weight: 600; width: 140px; color: #4a5568;">Expéditeur :</td>
            <td style="padding: 10px 0;">{{ $data['first_name'] }} {{ $data['last_name'] ?? '' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px 0; font-weight: 600; color: #4a5568;">Email :</td>
            <td style="padding: 10px 0;">
                <a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a>
            </td>
        </tr>
        @if(!empty($data['phone']))
        <tr>
            <td style="padding: 10px 0; font-weight: 600; color: #4a5568;">Téléphone :</td>
            <td style="padding: 10px 0;">{{ $data['phone'] }}</td>
        </tr>
        @endif
        <tr>
            <td style="padding: 10px 0; font-weight: 600; color: #4a5568;">Reçu le :</td>
            <td style="padding: 10px 0;">{{ now()->format('d/m/Y à H:i') }}</td>
        </tr>
    </table>
</div>

<div style="margin: 30px 0;">
    <strong style="display: block; margin-bottom: 12px; color: #2d3748;">Message :</strong>
    <div style="white-space: pre-wrap; line-height: 1.6;">
        {!! nl2br(e($data['message'])) !!}
    </div>
</div>

<div style="text-align: center; margin: 40px 0;">
    <a href="{{ url('/contact') }}" class="button">
        Voir la page Contact
    </a>
</div>

<p style="color: #4a5568; margin-top: 30px;">
    Merci de traiter cette demande dans les meilleurs délais !<br>
    <strong>L'équipe AvisConnect</strong>
</p>

@endsection