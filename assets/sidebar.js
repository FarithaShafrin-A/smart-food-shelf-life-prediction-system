document.addEventListener("DOMContentLoaded", function () {

    const notifBtn = document.getElementById("notifBtn");
    const dropdown = document.getElementById("notifBox");

    // SAFETY CHECK
    if (!notifBtn || !dropdown) {
        return;
    }

    // TOGGLE DROPDOWN
    notifBtn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        dropdown.classList.toggle("show");
    });

    // CLOSE WHEN CLICK OUTSIDE
    document.addEventListener("click", function () {
        dropdown.classList.remove("show");
    });

    // PREVENT CLOSE WHEN CLICK INSIDE
    dropdown.addEventListener("click", function (e) {
        e.stopPropagation();
    });

});