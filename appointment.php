<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - RehabConnect Physiotherapy</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1 class="logo">RehabConnect Physiotherapy - Dr. Shriya</h1>
            <nav class="nav">
                <a href="index.html" class="nav-link">Home</a>
                <a href="about.html" class="nav-link">About</a>
                <a href="services.html" class="nav-link">Services</a>
                <a href="appointment.php" class="nav-link active">Book Appointment</a>
                <a href="chatbot.html" class="btn-nav">Ask Our Chatbot</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero -->
        <section class="appointment-hero">
            <div class="container">
                <div class="appointment-icon"></div>
                <h2>Schedule Your Consultation</h2>
                <p>Fill in the details below, and we will reach out to confirm your appointment within 24 hours.</p>
            </div>
        </section>
        <?php if (isset($_GET['status'])): ?>
  <?php if ($_GET['status'] === 'success'): ?>
      <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:10px;">
         Appointment form is submitted successfully!
      </div>
  <?php elseif ($_GET['status'] === 'error'): ?>
      <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:10px;">
         Something is wrong. Please try again.
      </div>
  <?php endif; ?>
<?php endif; ?>


        <!-- Appointment Form -->
        <section class="appointment-section">
            <div class="container">
                <div class="appointment-grid">
                    <!-- Form -->
                    <div class="form-container">
                        <div class="card">
<form id="appointmentForm" action="submit_appointment.php" method="POST">
                                <div class="form-group">
                                    <label for="name"> Full Name</label>
                                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                                </div>

                                <div class="form-group">
                                    <label for="age"> Age</label>
                                    <input type="number" id="age" name="age" placeholder="Enter your age" min="1" max="120" required>
                                </div>

                                <div class="form-group">
                                    <label for="mobile"> Mobile Number</label>
                                    <input type="tel" id="mobile" name="mobile" placeholder="Enter your 10-digit mobile number" maxlength="10" required>
                                </div>

                                <div class="form-group">
                                    <label for="complaint"> Chief Complaint</label>
                                    <textarea id="complaint" name="complaint" rows="4" placeholder="Describe your main concern or symptoms in detail" required></textarea>
                                </div>

                                <button type="submit" class="btn-primary full-width">Submit Appointment Request</button>
                            </form>

                            <!-- Success Message -->
                            <div id="successMessage" class="success-message" style="display: none;">
                                <div class="success-icon"></div>
                                <h3>Request Submitted!</h3>
                                <p>Thank you for your appointment request. We will contact you within 24 hours to confirm your appointment.</p>
                                <p class="small-text">You can also call us directly at 7768014940 for immediate assistance.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Sidebar -->
                    <div class="info-sidebar">
                        <!-- Clinic Hours -->
                        <div class="card">
                            <h3> Clinic Hours</h3>
                            <div class="hours-info">
                                <p><strong>Morning:</strong> 11:00 AM - 2:00 PM</p>
                                <p><strong>Evening:</strong> 6:00 PM - 9:30 PM</p>
                                <p><strong>Days:</strong> Monday to Saturday</p>
                                <p class="closed-note">Closed on Sundays</p>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="card">
                            <h3>Contact Information</h3>
                            <div class="contact-details">
                                <p> 7768014940</p>
                                <p> patilshriya333@gmail.com</p>
                            </div>
                        </div>

                        <!-- What to Expect -->
                        <div class="card expect-card">
                            <h3>What to Expect</h3>
                            <ul class="expect-list">
                                <li>Comprehensive assessment of your condition</li>
                                <li>Personalized treatment plan discussion</li>
                                <li>Initial treatment session if appropriate</li>
                                <li>Home exercise recommendations</li>
                            </ul>
                        </div>

                        <!-- Emergency Note -->
                        <div class="card emergency-card">
                            <h3>Emergency Cases</h3>
                            <p>For urgent medical emergencies, please visit the nearest hospital or call emergency services immediately.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="contact-info">
                    <span> 7768014940</span>
                    <span> patilshriya333@gmail.com</span>
                </div>
                <p>&copy; 2025 RehabConnect Physiotherapy - Dr. Shriya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script src="appointment.js"></script>
</body>
</html>
