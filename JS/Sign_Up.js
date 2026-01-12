function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let nic = document.getElementById("nic").value;
    let password = document.getElementById("password").value;

    if (name === "" || email === "" || phone === "" || nic === "" || password === "") {
        alert("All fields must be filled out.");
        return false;
    }

    // Password validation
    let lengthCheck = password.length >= 8;
    let lettersNumbersCheck = /[a-zA-Z]/.test(password) && /[0-9]/.test(password);
    let specialCheck = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
    let caseCheck = /[a-z]/.test(password) && /[A-Z]/.test(password);

    // Update UI feedback
    updateCheckmark("length-check", lengthCheck, "At least 8 characters");
    updateCheckmark("letters-numbers-check", lettersNumbersCheck, "Mix of letters and numbers");
    updateCheckmark("special-check", specialCheck, "Contains a special character");
    updateCheckmark("case-check", caseCheck, "Mix of uppercase and lowercase letters");

    document.getElementById("password-feedback").style.display = "block";

    // Check if all requirements are met
    if (!lengthCheck || !lettersNumbersCheck || !specialCheck || !caseCheck) {
        alert("Password does not meet all requirements.");
        return false;
    }

    return true;
}

function updateCheckmark(elementId, isValid, text) {
    let element = document.getElementById(elementId);
    if (isValid) {
        element.style.color = "green";
        element.innerHTML = '<i class="fas fa-check"></i> ' + text;
    } else {
        element.style.color = "red";
        element.innerHTML = '<i class="fas fa-times"></i> ' + text;
    }
}