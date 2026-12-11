<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Share Your Experience | Explore Kenya</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <header>
        <nav>
           <h2>
    <a href="index.html">EXPLORE KENYA</a>
</h2>

            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="destinations.html">Destinations</a></li>
                <li><a href="feedback.php">Share Feedback</a></li>
                <li><a href="about.html">About Us</a></li>
            </ul>
        </nav>
    </header>

    <!-- Feedback Form Introduction -->
    <section class="feedback-hero">
        <h1>Share Your Experience</h1>

        <p>
            Have you visited any of Kenya's beautiful destinations?
            Tell us about your experience and help other travellers.
        </p>
    </section>

    <!-- Feedback Form -->
    <section class="feedback-form-section">

        <div class="feedback-form-container">

            <h2>Visitor Feedback Form</h2>

            <p class="form-description">
                Please complete the form below to share your experience.
            </p>

            <form id="feedbackForm" action="php/process_feedback.php" method="POST">

                <!-- Visitor Name -->
                <div class="form-group">
                    <label for="visitor_name">Full Name</label>

                    <input type="text" id="visitor_name" name="visitor_name"
                        placeholder="Enter your full name" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input type="email" id="email" name="email"
                        placeholder="Enter your email address" required>
                </div>

                <!-- Destination -->
                <div class="form-group">
                    <label for="destination">Destination Visited</label>

                    <select id="destination" name="destination" required>

                        <option value="">Select a destination</option>

                        <option value="Maasai Mara National Reserve">Maasai Mara National Reserve</option>

                        <option value="Amboseli National Park">Amboseli National Park</option>

                        <option value="Diani Beach">Diani Beach</option>

                        <option value="Lake Naivasha">Lake Naivasha</option>

                        <option value="Hell's Gate National Park">Hell's Gate National Park</option>

                        <option value="Karura Forest">Karura Forest</option>

                        <option value="Tsavo National Park">Tsavo National Park</option>

                        <option value="Mount Kenya National Park">Mount Kenya National Park</option>

                    </select>
                </div>

                <!-- Visit Date -->
                <div class="form-group">
                    <label for="visit_date">Date of Visit</label>

                    <input type="date" id="visit_date" name="visit_date" required>
                </div>

                <!-- Rating -->
                <div class="form-group">
                    <label for="rating">Overall Rating</label>

                    <select id="rating" name="rating" required>

                        <option value="">Rate your experience</option>

                        <option value="5">★★★★★ - Excellent</option>

                        <option value="4">★★★★ - Very Good</option>

                        <option value="3">★★★ - Good</option>

                        <option value="2">★★ - Fair</option>

                        <option value="1">★ - Poor</option>

                    </select>
                </div>

                <!-- Experience -->
                <div class="form-group">

                    <label>Overall Experience</label>

                    <div class="radio-group">

                        <label>
                            <input type="radio" name="experience" value="Excellent" required>
                            Excellent
                        </label>

                        <label>
                            <input type="radio" name="experience" value="Good">
                            Good
                        </label>

                        <label>
                            <input type="radio" name="experience" value="Average">
                            Average
                        </label>

                        <label>
                            <input type="radio" name="experience" value="Poor">
                            Poor
                        </label>

                    </div>

                </div>

                <!-- Comments -->
                <div class="form-group">

                    <label for="comments">Additional Comments</label>

                   <textarea id="comments" name="comments" rows="5"
    maxlength="500"
    placeholder="Tell us more about your experience..."
    required></textarea>

<p id="charCounter">0/500 characters</p>
                </div>
<div id="formMessage"></div>
                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    Submit Feedback
                </button>

            </form>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Explore Kenya. All Rights Reserved.</p>
        <p>Explore. Experience. Review.</p>
    </footer>

<script src="js/script.js"></script>

</body>

</html>