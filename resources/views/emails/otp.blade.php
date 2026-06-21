<x-mail::message>
# Your Verification Code

Here is your verification code to complete your checkout at SpiceItUp.

<x-mail::panel>
# {{ $otp }}
</x-mail::panel>

This code will expire in 15 minutes. Please do not share this code with anyone.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
