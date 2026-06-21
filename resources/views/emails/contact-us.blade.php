<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Us Message</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>New Contact Us Message</h2>
    <p>You have received a new message from the Contact Us form on SpiceItUp.</p>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold; width: 30%;">Name</td>
            <td style="padding: 10px; border: 1px solid #ddd;">{{ $contactData['name'] }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Email</td>
            <td style="padding: 10px; border: 1px solid #ddd;">{{ $contactData['email'] }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Phone</td>
            <td style="padding: 10px; border: 1px solid #ddd;">{{ $contactData['phone'] }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Message</td>
            <td style="padding: 10px; border: 1px solid #ddd;">{!! nl2br(e($contactData['message'])) !!}</td>
        </tr>
    </table>
</body>
</html>
