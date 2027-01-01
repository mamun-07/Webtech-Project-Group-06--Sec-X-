// management.js - search and filter on the Management page, and the message box (toast)
var toast = document.getElementById("toast");
var searchInput = document.getElementById("userSearch");
var roleFilter = document.getElementById("roleFilter");
var statusFilter = document.getElementById("statusFilter");

function showToast(message)
{
    toast.textContent = message;
    toast.style.display = "block";
}

// Click on the message box to close it
toast.addEventListener("click", function ()
{
    toast.style.display = "none";
});

// PHP puts the message (for example "User suspended.") inside the box. Show it if there is one.
if (toast.textContent.trim() !== "")
{
    showToast(toast.textContent.trim());
}

function filterUsers()
{
    var rows = document.querySelectorAll(".user");

    rows.forEach(function (row)
    {
        var name = row.children[0].textContent.toLowerCase();
        var email = row.children[1].textContent.toLowerCase();
        var role = row.children[2].textContent.trim();
        var status = row.children[3].textContent.trim();

        var matchesSearch = name.includes(searchInput.value.toLowerCase()) || email.includes(searchInput.value.toLowerCase());

        var matchesRole = roleFilter.value === "All Roles" || role === roleFilter.value;

        var matchesStatus = statusFilter.value === "All Status" || status === statusFilter.value;

        row.style.display =
            matchesSearch && matchesRole && matchesStatus ? "" : "none";
    });
}
// View button: show the recipe name, like in the midterm
document.querySelectorAll(".view").forEach(function (button)
{
    button.addEventListener("click", function ()
    {
        var row = button.closest("tr");
        showToast("Recipe: " + row.children[0].textContent);
    });
});
searchInput.addEventListener("input", filterUsers);
roleFilter.addEventListener("change", filterUsers);
statusFilter.addEventListener("change", filterUsers);