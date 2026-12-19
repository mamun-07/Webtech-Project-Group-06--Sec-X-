// Health goals and manual-entry checks; PHP repeats every check before saving.
var goalsForm = document.getElementById('healthGoalsForm');
if (goalsForm) {
  goalsForm.addEventListener('submit', function (event) {
    if (event.submitter && event.submitter.name === 'reset') return;
    var valid = true;
    ['calories', 'protein', 'carbs', 'fat'].forEach(function (name) {
      var field = goalsForm.elements[name];
      field.setCustomValidity(Number(field.value) > 0 ? '' : 'Enter a number greater than zero.');
      if (!field.checkValidity()) valid = false;
    });
    if (!valid) { event.preventDefault(); goalsForm.reportValidity(); }
  });
}

var logForm = document.getElementById('healthLogForm');
if (logForm) {
  logForm.addEventListener('submit', function (event) {
    var valid = true;
    var food = logForm.elements.food;
    food.setCustomValidity(food.value.trim() ? '' : 'Enter a food or meal name.');
    if (!food.checkValidity()) valid = false;
    ['calories', 'protein', 'carbs', 'fat'].forEach(function (name) {
      var field = logForm.elements[name];
      field.setCustomValidity(Number(field.value) >= 0 ? '' : 'Value cannot be negative.');
      if (!field.checkValidity()) valid = false;
    });
    if (!valid) { event.preventDefault(); logForm.reportValidity(); }
  });
}
