<form method="post" action="../login/logout.php" class="inline">
  <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
  <button type="submit" class="font-semibold hover:underline">Keluar</button>
</form>
