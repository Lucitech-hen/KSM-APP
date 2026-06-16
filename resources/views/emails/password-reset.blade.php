<x-mail::message>
# Reset your KSM Dashboard password

Use the button below to choose a new password and return to your dashboard.

<x-mail::button :url="$url">
Reset Password
</x-mail::button>

If you did not request this password reset, no further action is required.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
