// Browser-side recipe form checks; database writes are still validated in PHP.
document.querySelectorAll('form').forEach(function (form) {
  var title = form.querySelector('[name="title"]');
  var ingredients = form.querySelector('[name="ingredients"]');
  var steps = form.querySelector('[name="steps"]');
  if (!title || !ingredients || !steps) return;

  form.addEventListener('input', function () {
    [title, ingredients, steps].forEach(function (field) { field.setCustomValidity(''); });
  });
  form.addEventListener('submit', function (event) {
    var time = form.querySelector('[name="time"]');
    var servings = form.querySelector('[name="servings"]');
    var description = form.querySelector('[name="description"]');
    title.setCustomValidity(title.value.trim() ? '' : 'Enter a recipe name.');
    time.setCustomValidity(Number(time.value) >= 1 && Number(time.value) <= 720 ? '' : 'Enter a cooking time from 1 to 720 minutes.');
    servings.setCustomValidity(Number(servings.value) >= 1 && Number(servings.value) <= 50 ? '' : 'Enter servings from 1 to 50.');
    description.setCustomValidity(description.value.trim() ? '' : 'Enter a short description.');
    ingredients.setCustomValidity(ingredients.value.trim() ? '' : 'Add at least one ingredient.');
    steps.setCustomValidity(steps.value.trim() ? '' : 'Add at least one cooking step.');
    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
    }
  });
});
