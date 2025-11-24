document.getElementById("signupForm").addEventListener("submit", function(event) {

    event.preventDefault(); // STOP submission first

    let name = document.getElementById("username").value.trim();
    let email = document.getElementById("email").value.trim();
    let pass = document.getElementById("password").value.trim();
    let terms = document.getElementById("terms").checked;

    let valid = true;

    // Reset errors
    document.getElementById("err-username").innerText = "";
    document.getElementById("err-email").innerText = "";
    document.getElementById("err-password").innerText = "";
    document.getElementById("err-terms").innerText = "";

    // Name Validation
    if (name === "") {
        document.getElementById("err-username").innerText = "Name is required.";
        valid = false;
    }

    // Email Validation
    if (email === "") {
        document.getElementById("err-email").innerText = "Email is required.";
        valid = false;
    } else if (!email.includes("@")) {
        document.getElementById("err-email").innerText = "Enter a valid email.";
        valid = false;
    }

    // Password Validation
    if (pass.length < 6) {
        document.getElementById("err-password").innerText = "Minimum 6 characters required.";
        valid = false;
    }

    // Terms Validation
    if (!terms) {
        document.getElementById("err-terms").innerText = "You must agree before registering.";
        valid = false;
    }

    // ❌ If any validation failed → DO NOT submit
    if (!valid) {
        return;
    }

    // ✅ If validation success → Submit to backend
    this.submit();
});

