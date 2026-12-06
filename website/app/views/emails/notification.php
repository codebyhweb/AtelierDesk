Hi there,<br><br>

<strong><?= htmlspecialchars($title ?? '') ?></strong><br>
<?= nl2br(htmlspecialchars($message ?? '')) ?><br><br>

This alert was sent for <strong><?= htmlspecialchars($studio_name ?? 'your studio') ?></strong> on AtelierDesk.<br><br>

No action needed if everything looks right — just stay on top of your deliveries and stock.
