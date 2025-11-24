// FORGOT PASSWORD FORM VALIDATION
document.addEventListener("DOMContentLoaded", () => {
    const forgotForm = document.getElementById("forgotForm");

    if (forgotForm) {
        forgotForm.addEventListener("submit", function(event) {
            let valid = true;

            const email = document.getElementById("email");
            const newPass = document.getElementById("newPassword");

            const errEmail = document.getElementById("err-email");
            const errPass = document.getElementById("err-password");

            errEmail.textContent = "";
            errPass.textContent = "";

            if (email.value.trim() === "") {
                errEmail.textContent = "Email is required";
                valid = false;
            }

            if (newPass.value.trim().length < 6) {
                errPass.textContent = "Minimum 6 characters required";
                valid = false;
            }

            if (!valid) event.preventDefault();
        });
    }
});
