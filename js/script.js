// Get the feedback form elements
const feedbackForm = document.getElementById("feedbackForm");
const comments = document.getElementById("comments");
const charCounter = document.getElementById("charCounter");
const visitDate = document.getElementById("visit_date");
const formMessage = document.getElementById("formMessage");

// Set today's date as the maximum visit date
const today = new Date().toISOString().split("T")[0];

visitDate.setAttribute("max", today);


// CHARACTER COUNTER
comments.addEventListener("input", function () {

    const currentLength = comments.value.length;

    charCounter.textContent = currentLength + "/500 characters";

});


// FORM VALIDATION
feedbackForm.addEventListener("submit", function (event) {

    let errors = [];

    // Check visitor name
    const visitorName = document.getElementById("visitor_name").value.trim();

    if (visitorName.length < 2) {
        errors.push("Please enter a valid full name.");
    }

    // Check email address
    const email = document.getElementById("email").value.trim();

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        errors.push("Please enter a valid email address.");
    }

    // Check destination
    const destination = document.getElementById("destination").value;

    if (destination === "") {
        errors.push("Please select a destination.");
    }

    // Check visit date
    if (visitDate.value === "") {
        errors.push("Please select your visit date.");
    } else if (visitDate.value > today) {
        errors.push("Visit date cannot be in the future.");
    }

    // Check rating
    const rating = document.getElementById("rating").value;

    if (rating === "") {
        errors.push("Please provide an overall rating.");
    }

    // Check experience
    const experience = document.querySelector(
        'input[name="experience"]:checked'
    );

    if (!experience) {
        errors.push("Please select your overall experience.");
    }

    // Check comments
    if (comments.value.trim().length < 10) {
        errors.push("Please provide at least 10 characters in your comments.");
    }

    // Display validation messages
    if (errors.length > 0) {

        event.preventDefault();

        formMessage.innerHTML = errors.join("<br>");

        formMessage.style.color = "red";

        formMessage.style.backgroundColor = "#ffe6e6";

        formMessage.style.padding = "12px";

        formMessage.style.marginBottom = "15px";

        formMessage.style.borderRadius = "5px";

    } else {

        formMessage.textContent = "";

    }

});