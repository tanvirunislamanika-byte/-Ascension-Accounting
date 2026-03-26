<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Request</title>
</head>
<body style="margin:0; padding:0; background:#f4f4f4; font-family:Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden;">
                    <tr>
                        <td style="background:#0d6efd; color:#ffffff; padding:20px; text-align:center;">
                            <h2 style="margin:0;">New Contact Request</h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 20px; font-size:16px; color:#333;">
                                You have received a new contact form submission.
                            </p>

                            <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="border:1px solid #ddd; font-weight:bold; width:150px;">Name</td>
                                    <td style="border:1px solid #ddd;">{{ $contact['name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ddd; font-weight:bold;">Email</td>
                                    <td style="border:1px solid #ddd;">{{ $contact['email'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ddd; font-weight:bold;">Phone</td>
                                    <td style="border:1px solid #ddd;">{{ $contact['phone'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ddd; font-weight:bold;">Service</td>
                                    <td style="border:1px solid #ddd;">{{ $contact['service'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border:1px solid #ddd; font-weight:bold;">Message</td>
                                    <td style="border:1px solid #ddd;">{{ $contact['message'] ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="background:#f8f9fa; text-align:center; padding:15px; color:#777; font-size:13px;">
                            This email was sent from your website contact form.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>