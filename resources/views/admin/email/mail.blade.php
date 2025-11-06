<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
  <body style="margin:0; padding:0; font-family: Arial, sans-serif; margin-left:20px; margin-right:20px;">

<div style=" margin:20px auto; background:#fff; border:1px solid #ddd;">

    <!-- Header -->
    <div style="background-color:#F86E07; color:#ffffff; padding:12px 16px; text-align:center;">
        <h4 style="margin:0; font-size:18px; font-weight:bold;">Company Newsletter</h4>
    </div>

    <!-- Body -->
    <div style="padding:16px; color:#333333; font-size:14px; line-height:1.6;">
        <p style="margin:0 0 12px 0;"><strong>Subject: {{ $emailSubject }}</strong></p>
        <p style="margin:0 0 12px 0;">Dear <strong>{{ $recipientName }}</strong>,</p>

        <div style="padding:10px;">
            {!! html_entity_decode($emailMessage) !!}
        </div>
    </div>

    <!-- Footer -->
    <div style="background-color:#F86E07; color:#ffffff; text-align:center; font-size:12px; line-height:1.4; padding:10px;">
        <p style="margin:0;">This email was sent by <strong>{{ config('app.name') }}</strong></p>
        <p style="margin:0;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>

</div>

</body>
</html>
