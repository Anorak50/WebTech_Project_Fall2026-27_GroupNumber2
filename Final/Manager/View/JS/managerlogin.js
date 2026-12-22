// Client-side validation for managerlogin.php

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("managerLoginForm", validateManagerLoginForm, "MgrLoginMsg");
});

function validateManagerLoginForm() {
    var results = [
        jsCheckEmail("MgrLoginEmail", "MgrLoginEmailError"),
        jsCheckPasswordBasic("MgrLoginPassword", "MgrLoginPasswordError", true)
    ];
    return allPassed(results);
}
