// Basic login form validation
document.addEventListener("DOMContentLoaded", function() {
    const loginForm = document.querySelector(".login-form");

    if (loginForm) {
        loginForm.addEventListener("submit", function(e) {
            const username = loginForm.querySelector('input[name="username"]').value.trim();
            const password = loginForm.querySelector('input[name="password"]').value.trim();

            if (username === "" || password === "") {
                e.preventDefault();
                alert("Please enter both username and password.");
            }
        });
    }
});
