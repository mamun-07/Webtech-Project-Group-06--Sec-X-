// Registration checks for convenience. The PHP controller is still authoritative.
var registerForm = document.getElementById('registerForm');
if (registerForm) {
  var usernameField = registerForm.elements.username;
  var passwordField = registerForm.elements.password;
  var confirmField = registerForm.elements.confirm_password;

  registerForm.addEventListener('input', function () {
    usernameField.setCustomValidity('');
    passwordField.setCustomValidity('');
    confirmField.setCustomValidity('');
  });

  registerForm.addEventListener('submit', function (event) {
    var usernameOK = /^[A-Za-z0-9_-]{3,30}$/.test(usernameField.value.trim());
    usernameField.setCustomValidity(usernameOK ? '' : 'Use 3–30 letters, numbers, _ or -.');
    passwordField.setCustomValidity(passwordField.value.length >= 8 ? '' : 'Password must have at least 8 characters.');
    confirmField.setCustomValidity(confirmField.value === passwordField.value ? '' : 'Passwords do not match.');
    if (!registerForm.checkValidity()) {
      event.preventDefault();
      registerForm.reportValidity();
    }
  });
}
