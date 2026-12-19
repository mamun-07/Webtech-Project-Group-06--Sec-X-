// Basic browser-side checks; PHP repeats these checks before login.
var loginForm = document.getElementById('loginForm');
if (loginForm) {
  loginForm.addEventListener('submit', function (event) {
    var username = loginForm.elements.username;
    var password = loginForm.elements.password;
    username.setCustomValidity(username.value.trim() ? '' : 'Enter your username or email.');
    password.setCustomValidity(password.value ? '' : 'Enter your password.');
    if (!loginForm.checkValidity()) {
      event.preventDefault();
      loginForm.reportValidity();
    }
  });
}
