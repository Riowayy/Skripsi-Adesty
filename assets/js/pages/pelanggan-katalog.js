document.addEventListener("DOMContentLoaded", () => {
  lucide.createIcons();
  document.querySelector('[data-category-filter]')?.addEventListener('change', (event) => {
    event.currentTarget.form.requestSubmit();
  });
});
