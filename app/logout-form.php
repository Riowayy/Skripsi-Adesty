<form method="post" action="../login/logout.php">
  <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
  <button type="submit" class="logout-button flex w-full items-center justify-center gap-2 rounded-lg border border-red-200/20 bg-red-500/10 px-3 py-2.5 text-[12px] font-semibold text-red-100 transition-colors hover:bg-red-500/20 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-200" aria-label="Keluar dari akun">
    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">logout</span>
    <span class="sidebar-text">Keluar</span>
  </button>
</form>
