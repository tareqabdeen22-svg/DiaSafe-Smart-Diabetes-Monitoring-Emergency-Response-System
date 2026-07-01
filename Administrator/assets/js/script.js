function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

function confirmLogout() {
    return confirm("Are you sure you want to logout?");
}

document.addEventListener("DOMContentLoaded", function () {
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener("click", function () {
            sidebar.classList.toggle("active");
        });
    }

    const alerts = document.querySelectorAll(".alert.auto-hide");
    alerts.forEach(function (alertBox) {
        setTimeout(function () {
            alertBox.style.opacity = "0";
            setTimeout(function () {
                alertBox.remove();
            }, 500);
        }, 3000);
    });
});