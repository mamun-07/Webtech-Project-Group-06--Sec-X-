// Client-side search/filter and small action checks for the Admin tables.
var searchBox = document.getElementById('userSearch');
var roleBox = document.getElementById('roleFilter');
var statusBox = document.getElementById('statusFilter');
function filterRows() {
  var rows = document.querySelectorAll('#userManagement tbody tr.user');
  rows.forEach(function (row) {
    var searchMatch = row.dataset.name.indexOf(searchBox.value.trim().toLowerCase()) !== -1;
    var roleMatch = !roleBox.value || row.dataset.role === roleBox.value;
    var statusMatch = !statusBox.value || row.dataset.status === statusBox.value;
    row.hidden = !(searchMatch && roleMatch && statusMatch);
  });
}
if (searchBox && roleBox && statusBox) {
  searchBox.addEventListener('input', filterRows);
  roleBox.addEventListener('change', filterRows);
  statusBox.addEventListener('change', filterRows);
}

document.querySelectorAll('#userManagement form, #recipes form').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    var id = Number(form.elements.id && form.elements.id.value);
    if (!Number.isInteger(id) || id < 1) {
      event.preventDefault();
      window.alert('Choose a valid record first.');
    }
  });
});
