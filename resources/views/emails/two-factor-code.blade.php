<!DOCTYPE html>
<html>
<body style="margin:0; padding:24px; background:#f3f4f6; font-family: Arial, Helvetica, sans-serif;">
    <div style="max-width:480px; margin:0 auto; background:#ffffff; border-radius:12px; padding:32px;">
        <h2 style="margin:0 0 16px; color:#4f46e5;">Product Manager</h2>

        <p style="color:#1f2937; font-size:16px;">{{ __('Hello :p0,', ['p0' => $user->name]) }}</p>
        <p style="color:#1f2937; font-size:16px;">{{ __('Use this code to finish logging in:') }}</p>

        <p style="text-align:center; margin:28px 0;">
            <span style="display:inline-block; padding:14px 28px; border-radius:10px; background:#eef0ff; color:#4f46e5; font-size:32px; font-weight:bold; letter-spacing:8px;">{{ $code }}</span>
        </p>

        <p style="color:#6b7280; font-size:14px;">{{ __('This code expires in :p0 minutes.', ['p0' => $minutes]) }}</p>
        <p style="color:#6b7280; font-size:14px;">{{ __("If you didn't try to log in, please change your password right away.") }}</p>
    </div>
</body>
</html>
