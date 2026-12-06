Hi <?= htmlspecialchars($name ?? '') ?>,<br><br>

Thanks for creating your AtelierDesk account.<br><br>

To keep your account secure and unlock all features, please use the verification code below:<br><br>

<div style='text-align: center; font-size: 24px; letter-spacing: 4px; font-family: monospace; font-weight: bold; background: #f3f4f6; padding: 15px; border-radius: 8px; color: #1C1A22;'>
    <?= htmlspecialchars($otp ?? '') ?>
</div><br><br>

If you didn't create this account, you can safely ignore this email.<br><br>

This verification code expires in <strong>24 hours</strong>.<br><br>

See you inside AtelierDesk.
