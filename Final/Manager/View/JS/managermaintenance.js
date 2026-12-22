// Client-side validation for managermaintenance.php

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("maintenanceForm", validateMaintenanceForm, "msg");
});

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
