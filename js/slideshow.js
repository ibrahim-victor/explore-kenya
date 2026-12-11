// Select all slideshow images
const slides = document.querySelectorAll(".slide");

// Start with the first image
let currentSlide = 0;

// Function to change images
function showNextSlide() {

    // Remove active class from current image
    slides[currentSlide].classList.remove("active");

    // Move to the next image
    currentSlide = (currentSlide + 1) % slides.length;

    // Display the next image
    slides[currentSlide].classList.add("active");
}

// Automatically change image every 5 seconds
setInterval(showNextSlide, 5000);