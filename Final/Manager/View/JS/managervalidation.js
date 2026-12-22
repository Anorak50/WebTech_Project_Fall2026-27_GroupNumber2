// Client-side JS validation for Final/Manager (server-side PHP validation runs as fallback/authority)

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("managerLoginForm", validateManagerLoginForm, "MgrLoginMsg");
    hookValidatedForm("managerRegisterForm", validateManagerRegisterForm, "MgrRegMsg");
    hookValidatedForm("carForm", validateCarForm, "msg");
    hookValidatedForm("maintenanceForm", validateMaintenanceForm, "msg");
    hookValidatedForm("profileForm", validateProfileForm, "msg");
});

function hookValidatedForm(formId, validatorFn, bannerId) {
    var form = document.getElementById(formId);
    if (!form) {
        return;
    }

    form.addEventListener("submit", function (event) {
        if (!validatorFn()) {
            event.preventDefault();
            showBannerError(bannerId, "Please fix the errors highlighted below.");
        }
    });

    form.addEventListener("reset", function () {
        setTimeout(function () {
            clearFormErrors(form, bannerId);
        }, 0);
    });
}

function clearFormErrors(form, bannerId) {
    var errors = form.querySelectorAll(".error");
    for (var i = 0; i < errors.length; i++) {
        errors[i].textContent = "";
    }
    var ajaxStatus = document.getElementById("emailAjaxStatus");
    if (ajaxStatus) {
        ajaxStatus.innerHTML = "";
    }
    var banner = document.getElementById(bannerId);
    if (banner) {
        banner.innerHTML = "";
    }
}

function showBannerError(bannerId, text) {
    var banner = document.getElementById(bannerId);
    if (banner) {
        banner.innerHTML = '<span class="bad">' + text + "</span>";
    }
}

function setFieldError(errorId, message) {
    var el = document.getElementById(errorId);
    if (el) {
        el.textContent = message;
    }
    return false;
}

function clearFieldError(errorId) {
    var el = document.getElementById(errorId);
    if (el) {
        el.textContent = "";
    }
    return true;
}

function allPassed(results) {
    for (var i = 0; i < results.length; i++) {
        if (!results[i]) {
            return false;
        }
    }
    return true;
}

// ---------- Shared JS validators (intentionally distinct from PHP server-side rules) ----------

function jsCheckTextName(inputId, errorId) {
    var val = document.getElementById(inputId).value.trim();
    if (val === "") {
        return setFieldError(errorId, "Please enter your name.");
    }
    if (val.length < 3 || !/^[A-Za-z ]+$/.test(val)) {
        return setFieldError(errorId, "Name must be at least 3 letters (letters and spaces only).");
    }
    return clearFieldError(errorId);
}

function jsCheckEmail(inputId, errorId) {
    var val = document.getElementById(inputId).value.trim();
    if (val === "") {
        return setFieldError(errorId, "Please enter your email address.");
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
        return setFieldError(errorId, "Please enter a valid email format.");
    }
    return clearFieldError(errorId);
}

function jsCheckPhone(inputId, errorId) {
    var val = document.getElementById(inputId).value.trim();
    if (val === "") {
        return setFieldError(errorId, "Please enter your phone number.");
    }
    if (!/^01[0-9]{9}$/.test(val)) {
        return setFieldError(errorId, "Phone must be 11 digits starting with 01.");
    }
    return clearFieldError(errorId);
}

function jsCheckNumberRange(inputId, errorId, min, max, label) {
    var raw = document.getElementById(inputId).value.trim();
    if (raw === "") {
        return setFieldError(errorId, "Please enter " + label + ".");
    }
    var num = Number(raw);
    if (Number.isNaN(num) || num < min || num > max) {
        return setFieldError(errorId, label + " must be between " + min + " and " + max + ".");
    }
    return clearFieldError(errorId);
}

function jsCheckPasswordBasic(inputId, errorId, required) {
    var val = document.getElementById(inputId).value;
    if (val === "") {
        return required ? setFieldError(errorId, "Please enter a password.") : clearFieldError(errorId);
    }
    if (val.length < 6 || !/[A-Za-z]/.test(val) || !/[0-9]/.test(val)) {
        return setFieldError(errorId, "Password must be at least 6 characters with a letter and a number.");
    }
    return clearFieldError(errorId);
}

function jsCheckPasswordConfirm(passId, confirmId, errorId, required) {
    var pass = document.getElementById(passId).value;
    var confirm = document.getElementById(confirmId).value;
    if (pass === "" && !required && confirm === "") {
        return clearFieldError(errorId);
    }
    if (confirm === "") {
        return setFieldError(errorId, "Please confirm your password.");
    }
    if (confirm !== pass) {
        return setFieldError(errorId, "Passwords do not match.");
    }
    return clearFieldError(errorId);
}

function jsCheckSelect(selectId, errorId, message) {
    var val = document.getElementById(selectId).value.trim();
    if (val === "") {
        return setFieldError(errorId, message);
    }
    return clearFieldError(errorId);
}

function jsCheckRadio(radioName, errorId, message) {
    var radios = document.querySelectorAll('input[name="' + radioName + '"]');
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            return clearFieldError(errorId);
        }
    }
    return setFieldError(errorId, message);
}

function jsCheckCheckbox(boxId, errorId, message) {
    if (!document.getElementById(boxId).checked) {
        return setFieldError(errorId, message);
    }
    return clearFieldError(errorId);
}

// ---------- Per-form validators ----------

function validateManagerLoginForm() {
    var results = [
        jsCheckEmail("MgrLoginEmail", "MgrLoginEmailError"),
        jsCheckPasswordBasic("MgrLoginPassword", "MgrLoginPasswordError", true)
    ];
    return allPassed(results);
}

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

function validateCarForm() {
    var carName = document.getElementById("CarName").value.trim();
    var nameOk = carName === ""
        ? setFieldError("CarNameError", "Please enter the car name.")
        : clearFieldError("CarNameError");

    var seatsRaw = document.getElementById("CarSeats").value.trim();
    var seatsNum = Number(seatsRaw);
    var seatsOk = (seatsRaw === "" || Number.isNaN(seatsNum) || !Number.isInteger(seatsNum) || seatsNum < 1)
        ? setFieldError("CarSeatsError", "Seats must be a whole number greater than 0.")
        : clearFieldError("CarSeatsError");

    var priceRaw = document.getElementById("CarPrice").value.trim();
    var priceNum = Number(priceRaw);
    var priceOk = (priceRaw === "" || Number.isNaN(priceNum) || priceNum <= 0)
        ? setFieldError("CarPriceError", "Price per day must be greater than 0.")
        : clearFieldError("CarPriceError");

    var results = [
        nameOk,
        jsCheckSelect("CarType", "CarTypeError", "Please select the car type."),
        seatsOk,
        priceOk,
        jsCheckSelect("CarBranch", "CarBranchError", "Please select the branch."),
        jsCheckSelect("CarStatus", "CarStatusError", "Please select the car status.")
    ];
    return allPassed(results);
}

function validateMaintenanceForm() {
    var noteVal = document.getElementById("MaintenanceNote").value.trim();
    var noteOk = noteVal === ""
        ? setFieldError("MaintenanceNoteError", "Please enter a maintenance note.")
        : clearFieldError("MaintenanceNoteError");

    var dateVal = document.getElementById("MaintenanceDate").value.trim();
    var dateOk = dateVal === "" || !/^\d{4}-\d{2}-\d{2}$/.test(dateVal)
        ? setFieldError("MaintenanceDateError", "Please enter a date in YYYY-MM-DD format.")
        : clearFieldError("MaintenanceDateError");

    var results = [
        jsCheckSelect("MaintenanceCar", "MaintenanceCarError", "Please select a car."),
        noteOk,
        dateOk
    ];
    return allPassed(results);
}

function validateProfileForm() {
    var results = [
        jsCheckTextName("ProfileName", "ProfileNameError"),
        jsCheckEmail("ProfileEmail", "ProfileEmailError"),
        jsCheckPhone("ProfilePhone", "ProfilePhoneError"),
        jsCheckNumberRange("ProfileAge", "ProfileAgeError", 21, 65, "Age"),
        jsCheckNumberRange("ProfileExperience", "ProfileExperienceError", 0, 45, "Experience"),
        jsCheckSelect("ProfileGender", "ProfileGenderError", "Please select a gender."),
        jsCheckSelect("ProfileBranch", "ProfileBranchError", "Please select a branch."),
        jsCheckPasswordBasic("ProfilePassword", "ProfilePasswordError", false),
        jsCheckPasswordConfirm("ProfilePassword", "ProfileConfirm", "ProfileConfirmError", false)
    ];
    return allPassed(results);
}
