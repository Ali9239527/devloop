<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject }}</title>
</head>

<body
    style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f5f7fa;">
    <!-- Email Container -->
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #00e1ff, #00a8ff); padding: 30px 20px; text-align: center;">
            <h1 style="color: white; margin: 0; font-size: 28px; font-weight: 600;">DevLoop.it</h1>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0; font-size: 16px;">Professional Portfolios Made
                Simple</p>
        </div>

        <!-- Content -->
        <div style="padding: 30px 20px;">
            <h2 style="color: #333333; margin-top: 0; font-size: 22px;">{{ $subject }}</h2>

            <div style="color: #555555; font-size: 16px; line-height: 1.6; margin-bottom: 25px;">
             
                 {{ $body }}
            </div>

            <div style="margin: 30px 0; text-align: center;">
                <p style="color: #666666; font-size: 15px; margin-bottom: 15px;">Quick access to your account:</p>

                <div style="display: flex; justify-content: center; gap: 15px; margin-bottom: 25px;">
                    <!-- Login Button -->
                    <a href="{{ route('dashboard.loginPage') }}"
                        style="display: inline-block; background-color: #00a8ff; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: 500; font-size: 15px;">
                        Login to Your Account
                    </a>

                    <!-- Portfolio Button -->
                    <a href="{{ route('portfolio', $user->user_name) }}"
                        style="display: inline-block; background-color: #00e1ff; color: white; text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: 500; font-size: 15px;">
                        View Your Portfolio
                    </a>
                </div>
            </div>

            <div style="border-top: 1px solid #eaeaea; padding-top: 20px; margin-top: 20px;">
                <p style="color: #777777; font-size: 14px; margin-bottom: 15px;">
                    Need help or have questions? Contact our support team at
                    <a href="mailto:support@devloop.it"
                        style="color: #00a8ff; text-decoration: none;">dev.alihasnain@gmail.com</a>
                </p>

                <p style="text-align: center; margin-top: 25px;">
                    <a href="https://devloop.it"
                        style="color: #00a8ff; text-decoration: none; font-weight: 500; font-size: 15px;">
                        Visit DevLoop.it
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div style="background-color: #f5f7fa; padding: 20px; text-align: center; font-size: 13px; color: #888888;">
            <p style="margin: 0;">© {{ date('Y') }} DevLoop.it. All rights reserved.</p>
            {{--  <p style="margin: 5px 0 0;">
                <a href="https://devloop.it/privacy" style="color: #888888; text-decoration: none; margin: 0 10px;">Privacy Policy</a>
                <a href="https://devloop.it/terms" style="color: #888888; text-decoration: none; margin: 0 10px;">Terms of Service</a>
            </p>  --}}
        </div>
    </div>
</body>

</html>
