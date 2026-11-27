const passwordField = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const eyeOn = document.getElementById('eyeOn');
    const eyeOff = document.getElementById('eyeOff');
    toggle.addEventListener('click', () => {
      const shown = passwordField.type === 'password';
      passwordField.type = shown ? 'text' : 'password';
      eyeOn.hidden = !shown; eyeOff.hidden = shown;
      toggle.setAttribute('aria-label', shown ? 'Sembunyikan password' : 'Tampilkan password');
      toggle.setAttribute('aria-pressed', String(shown));
    });
    document.getElementById('loginForm').addEventListener('submit', (event) => {
      event.preventDefault();
      document.getElementById('statusText').textContent = 'Mode prototipe: autentikasi belum terhubung. Hubungkan ke backend PHP Native saat implementasi.';
    });
