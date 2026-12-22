// Focused AJAX & UI helpers for Final/Manager (server-side validation lives in PHP Controllers)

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

function filterBookingsAjax() {
    var filter = document.getElementById("bookingFilter");
    var rows = document.getElementById("bookingRows");
    if (!filter || !rows) {
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            rows.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/managerapprovalsController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajaxFilter=1&status=" + encodeURIComponent(filter.value));
}

function syncDriverInput(form, bookingId) {
    var select = document.getElementById("driver_" + bookingId);
    var hidden = form.querySelector('input[name="driver_id"]');
    if (hidden && select) {
        hidden.value = select.value;
    }
    return true;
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
        form.scrollIntoView({ behavior: "smooth" });
    }
}

function resetCarFormState() {
    setTimeout(function () {
        var idField = document.getElementById("CarId");
        var title = document.getElementById("carFormTitle");
        var submit = document.getElementById("carSubmit");
        if (idField) idField.value = "";
        if (title) title.textContent = "Add New Car";
        if (submit) submit.value = "Add Car";
    }, 0);
}
