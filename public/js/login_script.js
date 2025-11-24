// LOGIN FORM VALIDATION
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function (event) {
            let valid = true;

            const username = document.getElementById("username");
            const password = document.getElementById("password");

            const errUsername = document.getElementById("err-username");
            const errPassword = document.getElementById("err-password");

            // Clear old errors
            errUsername.textContent = "";
            errPassword.textContent = "";

            // Username empty
            if (username.value.trim() === "") {
                errUsername.textContent = "Username is required";
                valid = false;
            }

            // Password empty
            if (password.value.trim() === "") {
                errPassword.textContent = "Password is required";
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }
});
