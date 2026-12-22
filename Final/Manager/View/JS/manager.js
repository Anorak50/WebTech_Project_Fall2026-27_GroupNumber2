// Client-side validation, edit helper & live fleet search AJAX for manager.php

document.addEventListener("DOMContentLoaded", function () {
    hookValidatedForm("carForm", validateCarForm, "msg", resetCarFormState);
});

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

function searchFleetCars() {
    var searchInput = document.getElementById("carSearch");
    var rows = document.getElementById("carRows");
    if (!searchInput || !rows) {
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            rows.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/managerController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajaxSearch=1&search=" + encodeURIComponent(searchInput.value.trim()));
}

function editCar(button) {
    document.getElementById("CarId").value = button.getAttribute("data-id") || "";
    document.getElementById("CarName").value = button.getAttribute("data-name") || "";
    document.getElementById("CarType").value = button.getAttribute("data-type") || "";
    document.getElementById("CarSeats").value = button.getAttribute("data-seats") || "";
    document.getElementById("CarPrice").value = button.getAttribute("data-price") || "";
    document.getElementById("CarBranch").value = button.getAttribute("data-branch") || "";
    document.getElementById("CarStatus").value = button.getAttribute("data-status") || "Available";
    document.getElementById("carFormTitle").textContent = "Edit Car";
    document.getElementById("carSubmit").value = "Update Car";

    var form = document.getElementById("carForm");
    if (form) {
        clearFormErrors(form, "msg");
        form.scrollIntoView({ behavior: "smooth" });
    }
}

function resetCarFormState() {
    var idField = document.getElementById("CarId");
    var title = document.getElementById("carFormTitle");
    var submit = document.getElementById("carSubmit");
    if (idField) idField.value = "";
    if (title) title.textContent = "Add New Car";
    if (submit) submit.value = "Add Car";
}
