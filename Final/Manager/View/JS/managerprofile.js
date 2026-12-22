// Client-side validation for managerprofile.php

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("profileForm", validateProfileForm, "msg");
});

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
