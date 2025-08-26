function showAdmin() {
    document.getElementById("admin-form").classList.remove("hidden");
    document.getElementById("guest-form").classList.add("hidden");
}

function showGuest() {
    document.getElementById("guest-form").classList.remove("hidden");
    document.getElementById("admin-form").classList.add("hidden");
    showGuestLogin(); // Default to the login form
}

function showGuestRegister() {
    document.getElementById("guest-register-form").classList.remove("hidden");
    document.getElementById("guest-login-form").classList.add("hidden");
    document.getElementById("admin-form").classList.add("hidden");
}

function showGuestLogin() {
    document.getElementById("guest-login-form").classList.remove("hidden");
    document.getElementById("guest-register-form").classList.add("hidden");
    document.getElementById("admin-form").classList.add("hidden");
}
