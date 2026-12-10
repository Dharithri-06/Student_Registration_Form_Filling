
// JavaScript - Form Validation

function validateForm() {

    var phone = document.getElementById("phone").value;
    var dob = document.getElementById("dob").value;
    var error = document.getElementById("errorMessage");

    var today = new Date();
    var birthDate = new Date(dob);

    if (!/^[0-9]{10}$/.test(phone)) {
        error.innerHTML = "Enter a valid 10-digit phone number.";
        return false;
    }

    if (birthDate > today) {
        error.innerHTML = "Date of birth cannot be a future date.";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// jQuery - Event Handling

$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        if (!validateForm()) {
            event.preventDefault();
        }

    });

    $("button[type='reset']").click(function() {

        $("#errorMessage").text("");

    });

    $("input, select, textarea").on("input change", function() {

        $("#errorMessage").text("");

    });

});