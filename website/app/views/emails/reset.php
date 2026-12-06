Hi <?= htmlspecialchars($name ?? '') ?>,<br><br>

We received a request to reset your password.<br><br>

Use the recovery code below to create a new password:<br><br>

<div style='text-align: center; font-size: 24px; letter-spacing: 4px; font-family: monospace; font-weight: bold; background: #f3f4f6; padding: 15px; border-radius: 8px; color: #1C1A22;'>
    <?= htmlspecialchars($otp ?? '') ?>
</div><br><br>

This code expires in <strong>30 minutes</strong>.<br><br>

If you didn't request a password reset, you can safely ignore this email. Your account remains secure.
