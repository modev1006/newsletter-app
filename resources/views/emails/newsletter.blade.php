<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $newsletter->subject }}</title>
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        * { box-sizing: border-box; }
        body { margin: 0 !important; padding: 0 !important; width: 100% !important; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }

        /* Styles */
        .email-wrapper { background-color: #f1f5f9; padding: 40px 20px; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.07); }
        .email-header { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); padding: 40px 40px 36px; text-align: center; }
        .email-logo { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(255,255,255,0.2); border-radius: 12px; margin-bottom: 16px; }
        .email-logo svg { color: white; }
        .email-header h1 { color: #ffffff; font-size: 22px; font-weight: 700; margin: 0; letter-spacing: -0.025em; }
        .email-header p { color: rgba(255,255,255,0.8); font-size: 14px; margin: 8px 0 0; }
        .email-body { padding: 40px; }
        .email-body h1, .email-body h2, .email-body h3 { color: #0f172a; font-weight: 700; margin-top: 0; line-height: 1.3; }
        .email-body p { color: #475569; font-size: 15px; line-height: 1.7; margin: 0 0 16px; }
        .email-body ul { color: #475569; font-size: 15px; line-height: 1.7; padding-left: 20px; }
        .email-body a { color: #4f46e5; text-decoration: underline; }
        .divider { height: 1px; background-color: #e2e8f0; margin: 32px 0; }
        .email-footer { background-color: #f8fafc; padding: 28px 40px; border-top: 1px solid #e2e8f0; }
        .email-footer p { color: #94a3b8; font-size: 12px; line-height: 1.6; margin: 0; text-align: center; }
        .email-footer a { color: #64748b; text-decoration: underline; }
        .unsubscribe-btn { display: inline-block; margin-top: 12px; padding: 8px 16px; background-color: #f1f5f9; border-radius: 8px; color: #64748b !important; font-size: 12px; text-decoration: none !important; border: 1px solid #e2e8f0; }
        .unsubscribe-btn:hover { background-color: #e2e8f0; }

        @media only screen and (max-width: 600px) {
            .email-body { padding: 28px 24px; }
            .email-header { padding: 28px 24px; }
            .email-footer { padding: 20px 24px; }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">

            {{-- Header --}}
            <div class="email-header">
                <div class="email-logo">
                    <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h1>{{ config('app.name') }}</h1>
                <p>Newsletter</p>
            </div>

            {{-- Body --}}
            <div class="email-body">
                @if($subscriber->name)
                    <p>Bonjour <strong>{{ $subscriber->name }}</strong>,</p>
                @else
                    <p>Bonjour,</p>
                @endif

                {!! $trackedBody !!}

                <div class="divider"></div>

                <p style="font-size: 13px; color: #94a3b8;">
                    Vous recevez cet email car vous êtes abonné à notre newsletter avec l'adresse <strong>{{ $subscriber->email }}</strong>.
                </p>
            </div>

            {{-- Footer --}}
            <div class="email-footer">
                <p>
                    © {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.
                    <br>
                    <a href="{{ $unsubscribeUrl }}" class="unsubscribe-btn">
                        🔕 Me désabonner
                    </a>
                </p>
            </div>

        </div>
    </div>
</body>
</html>
