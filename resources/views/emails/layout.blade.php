<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'AvisConnect' }}</title>
    <style>
        body { font-family: 'Source Sans Pro', sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .email-wrapper { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .email-header { background-color: #007bff; padding: 20px; text-align: center; }
        .email-header img { max-height: 50px; }
        .email-body { padding: 40px 30px; }
        .email-footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #6c757d; }
        .button { display: inline-block; padding: 12px 24px; background-color: #007bff; color: #ffffff; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f9; padding: 40px 0;">
        <tr>
            <td align="center">
                <table class="email-wrapper" cellpadding="0" cellspacing="0">
                    <!-- Header -->
                    <tr>
                        <td class="email-header">
                            <a href="{{ url('/') }}" style="text-decoration: none;">
                                <h1 style="color: white; margin: 0; font-size: 28px; text-align: center;">
                                    <b>Avis</b>Connect
                                </h1>
                            </a>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            @yield('email_content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="email-footer">
                            <p>&copy; {{ date('Y') }} AvisConnect. Tous droits réservés.</p>
                            <p>
                                Vous recevez cet email car vous avez un compte sur notre plateforme.<br>
                                <a href="{{ url('/unsubscribe') }}" style="color: #6c757d; text-decoration: none;">Se désabonner</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>