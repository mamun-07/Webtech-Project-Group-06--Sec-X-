// Shopping form checks; valid forms continue to the PHP database controller.
var ingredientForm = document.getElementById('ingredientForm');
if (ingredientForm) {
  ingredientForm.addEventListener('submit', function (event) {
    var name = ingredientForm.elements.name;
    var quantity = ingredientForm.elements.quantity;
    var unit = ingredientForm.elements.unit;
    var ok = true;
    document.getElementById('nameError').textContent = '';
    document.getElementById('qtyError').textContent = '';
    document.getElementById('unitError').textContent = '';
    document.getElementById('successMsg').textContent = '';

    if (name.value.trim().length < 2) {
      document.getElementById('nameError').textContent = 'Enter at least 2 characters.';
      ok = false;
    }
    if (!Number.isFinite(Number(quantity.value)) || Number(quantity.value) <= 0) {
      document.getElementById('qtyError').textContent = 'Quantity must be greater than 0.';
      ok = false;
    }
    if (!unit.value) {
      document.getElementById('unitError').textContent = 'Please select a unit.';
      ok = false;
    }
    if (!ok) event.preventDefault();
  });
}
