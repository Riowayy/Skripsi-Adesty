const passwordField = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');
const eyeOn = document.getElementById('eyeOn');
const eyeOff = document.getElementById('eyeOff');

if (passwordField && togglePassword && eyeOn && eyeOff) {
  togglePassword.addEventListener('click', () => {
    const showPassword = passwordField.type === 'password';
    passwordField.type = showPassword ? 'text' : 'password';
    eyeOn.hidden = !showPassword;
    eyeOff.hidden = showPassword;
    eyeOn.style.display = showPassword ? 'block' : 'none';
    eyeOff.style.display = showPassword ? 'none' : 'block';
    togglePassword.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
    togglePassword.setAttribute('aria-pressed', String(showPassword));
  });
}
