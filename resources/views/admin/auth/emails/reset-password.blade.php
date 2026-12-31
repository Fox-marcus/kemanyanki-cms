<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>
<body style="margin:0; padding:0; background:#F5F6F7; font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#F5F6F7; padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.05);">
                    <tr>
                        <td style="background:#14283F; padding:30px 40px; border-bottom:4px solid #D68B32;">
                            <h1 style="margin:0; color:#ffffff; font-size:22px;">Kemanyanki Contractors</h1>
                            <p style="margin:5px 0 0; color:#D68B32; font-size:13px;">Admin Panel — Password Reset</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:40px;">
                            <p style="margin:0 0 20px; color:#252A30; font-size:15px;">Hi {{ $name }},</p>
                            <p style="margin:0 0 20px; color:#252A30; font-size:15px; line-height:1.6;">
                                We received a request to reset your admin password. Click the button below to set a new password.
                            </p>
                            <table cellpadding="0" cellspacing="0" style="margin:30px 0;">
                                <tr>
                                    <td style="background:#D68B32; border-radius:8px;">
                                        <a href="{{ $url }}" style="display:inline-block; padding:14px 32px; color:#ffffff; text-decoration:none; font-weight:bold; font-size:15px;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 20px; color:#252A30; font-size:14px; line-height:1.6;">
                                Or copy and paste this link into your browser:
                            </p>
                            <p style="margin:0 0 20px; color:#14283F; font-size:13px; word-break:break-all;">
                                {{ $url }}
                            </p>
                            <p style="margin:30px 0 0; padding-top:20px; border-top:1px solid #e0e0e0; color:#6c757d; font-size:12px; line-height:1.6;">
                                This link will expire in 60 minutes. If you did not request a password reset, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8f9fa; padding:20px 40px; text-align:center; color:#6c757d; font-size:12px;">
                            &copy; {{ date('Y') }} Kemanyanki Contractors, Manpower &amp; General Supply Co. Limited
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>