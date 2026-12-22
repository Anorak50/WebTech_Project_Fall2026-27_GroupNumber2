// Booking status filter AJAX & driver selection sync for managerapprovals.php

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
    if (select) {
        var val = select.value.trim();
        if (val !== "" && !/^\d+$/.test(val)) {
            var msgBox = document.getElementById("msg");
            if (msgBox) {
                msgBox.innerHTML = '<span class="bad">Please select a valid driver.</span>';
            }
            return false;
        }
        if (hidden) {
            hidden.value = val;
        }
    }
    return true;
}
