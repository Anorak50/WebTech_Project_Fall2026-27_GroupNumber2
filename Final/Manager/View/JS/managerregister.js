// Client-side validation & live email AJAX check for managerregister.php

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("managerRegisterForm", validateManagerRegisterForm, "MgrRegMsg");
});

function validateManagerRegisterForm() {
    var results = [
        jsCheckTextName("MgrName", "MgrNameError"),
        jsCheckEmail("MgrEmail", "MgrEmailError"),
        jsCheckPhone("MgrPhone", "MgrPhoneError"),
        jsCheckNumberRange("MgrAge", "MgrAgeError", 21, 65, "Age"),
        jsCheckNumberRange("MgrExperience", "MgrExperienceError", 0, 45, "Experience"),
        jsCheckRadio("MgrGender", "MgrGenderError", "Please select a gender."),
        jsCheckSelect("MgrBranch", "MgrBranchError", "Please select a branch."),
        jsCheckPasswordBasic("MgrPassword", "MgrPasswordError", true),
        jsCheckPasswordConfirm("MgrPassword", "MgrConfirm", "MgrConfirmError", true),
        jsCheckCheckbox("MgrTerms", "MgrTermsError", "You must agree to the code of conduct.")
    ];
    return allPassed(results);
}

function checkManagerEmail() {
    var emailInput = document.getElementById("MgrEmail");
    var statusBox = document.getElementById("emailAjaxStatus");
    if (!emailInput || !statusBox) {
        return;
    }

    var email = emailInput.value.trim();
    if (email === "") {
        statusBox.innerHTML = "";
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                statusBox.innerHTML = this.responseText;
            } else {
                statusBox.innerHTML = "";
            }
        }
    };
    xhttp.open("POST", "../../Controller/managerregisterController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}
