// Recipe search and browser-side meal-plan checks. PHP repeats the checks.
var recipeSearch = document.getElementById('search');
if (recipeSearch) {
  recipeSearch.addEventListener('input', function () {
    var text = recipeSearch.value.trim().toLowerCase();
    document.querySelectorAll('#recipeList .recipe-item').forEach(function (item) {
      item.style.display = item.dataset.name.indexOf(text) !== -1 ? 'block' : 'none';
    });
  });
}

var mealForm = document.querySelector('form.reciptionplandiv');
if (mealForm) {
  mealForm.addEventListener('submit', function (event) {
    var selectedRecipe = mealForm.querySelector('input[name="recipe_id"]:checked');
    var day = mealForm.elements.day;
    var meal = mealForm.elements.meal;
    if (!selectedRecipe || !day.value || !meal.value) {
      event.preventDefault();
      var message = document.getElementById('errormsg');
      if (message) {
        message.textContent = !selectedRecipe ? 'Please choose a recipe.' : (!day.value ? 'Please select a day.' : 'Please select a meal.');
        message.style.color = 'red';
      }
      if (!selectedRecipe) mealForm.querySelector('input[name="recipe_id"]')?.reportValidity();
      else if (!day.value) day.reportValidity();
      else meal.reportValidity();
    }
  });
}
