document.addEventListener('DOMContentLoaded', () => {
  const passwordInput = document.getElementById('password');
  const togglePasswordButton = document.querySelector('.toggle-password');

  if (passwordInput && togglePasswordButton) {
    togglePasswordButton.addEventListener('click', () => {
      const isPassword = passwordInput.type === 'password';
      passwordInput.type = isPassword ? 'text' : 'password';
      togglePasswordButton.classList.toggle('visible', isPassword);
      togglePasswordButton.setAttribute(
        'aria-label', 
        isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
      );
    });
  }
});