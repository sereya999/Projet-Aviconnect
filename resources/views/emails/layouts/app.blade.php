<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? 'AvisConnect' }}</title>

    <style type="text/css">
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }

        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            padding: 35px 20px;
            text-align: center;
            color: white;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .content {
            padding: 40px 35px;
            line-height: 1.65;
            font-size: 16px;
        }

        .footer {
            background: #f8f9fa;
            padding: 25px;
            text-align: center;
            font-size: 13px;
            color: #6c757d;
        }

        .button {
            display: inline-block;
            padding: 14px 32px;
            background-color: #007bff;
            color: white !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            margin: 25px 0;
        }

        a { color: #007bff; }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f6f9; padding: 30px 0;">
        <tr>
            <td align="center">
                <table class="container" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="header">
                            <h1>AvisConnect</h1>
                        </td>
                    </tr>

                    <tr>
                        <td class="content">
                            @yield('content')
                        </td>
                    </tr>

                    <tr>
                        <td class="footer">
                            <p>© {{ date('Y') }} AvisConnect - Tous droits réservés</p>
                            <p style="margin: 10px 0 0;">
                                <small>
                                    Vous recevez ce message car vous avez un compte sur AvisConnect<br>
                                    <a href="{{ url('/') }}" style="color: #6c757d;">Site web</a> •
                                    <a href="{{ url('/contact') }}" style="color: #6c757d;">Contact</a>
                                </small>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>