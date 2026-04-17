<?php
include 'db.php';

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- CSRF Check ---
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = "Invalid request. Please refresh the page and try again.";
    } else {

        // --- Input Sanitization ---
        $name    = sanitize_input($_POST['name']    ?? '');
        $email   = sanitize_input($_POST['email']   ?? '');
        $phone   = sanitize_input($_POST['phone']   ?? '');
        $subject = sanitize_input($_POST['subject'] ?? '');
        $message = sanitize_input($_POST['message'] ?? '');

        // --- Server-side Validation ---
        if (empty($name) || strlen($name) > 100)
            $error = "Valid full name required.";
        elseif (!validate_email($email))
            $error = "Valid email address required.";
        elseif (!empty($phone) && !validate_phone($phone))
            $error = "Valid phone number required.";
        elseif (empty($subject) || strlen($subject) > 200)
            $error = "Subject is required (max 200 chars).";
        elseif (empty($message) || strlen($message) < 10 || strlen($message) > 2000)
            $error = "Message must be between 10 and 2000 characters.";
        else {
            // --- Prepared Statement ---
            $stmt = $conn->prepare(
                "INSERT INTO contacts (name, email, phone, subject, message) 
                 VALUES (?, ?, ?, ?, ?)"
            );

            if ($stmt) {
                $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

                if ($stmt->execute()) {
                    $success = "✅ Your message has been sent successfully! We'll get back to you soon.";
                    unset($_SESSION['csrf_token']);
                } else {
                    error_log("Contact insert error: " . $stmt->error);
                    $error = "Something went wrong. Please try again.";
                }
                $stmt->close();
            } else {
                error_log("Prepare failed: " . $conn->error);
                $error = "Server error. Please try again later.";
            }
        }
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Elite Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>Elite Academy</h1>
                <p class="tagline">Excellence in Education</p>
            </div>
            <nav class="navbar">
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="courses.php">Courses</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h2>Contact Us</h2>
            <p>We'd love to hear from you</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-form-container">
                    <h3>Send us a Message</h3>

                    <?php if ($success): ?>
                        <p class="msg-success"><?php echo $success; ?></p>
                    <?php elseif ($error): ?>
                        <p class="msg-error"><?php echo $error; ?></p>
                    <?php endif; ?>

                    <form class="contact-form" action="contact.php" method="POST" novalidate>
                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" maxlength="100" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" maxlength="150" required placeholder="Enter your email address">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" maxlength="20" placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" maxlength="200" required placeholder="What is this regarding?">
                        </div>
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" maxlength="2000" required placeholder="Please share your message or inquiry"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-large">Send Message</button>
                    </form>
                </div>

                <div class="contact-info-container">
                    <h3>Contact Information</h3>
                    <div class="info-card">
                        <h5>📍 Our Location</h5>
                        <p>123 Education Lane<br>Learning City, ST 12345<br>United States</p>
                    </div>
                    <div class="info-card">
                        <h5>📞 Phone Numbers</h5>
                        <p>Main Office: +1 (555) 123-4567<br>Admissions: +1 (555) 123-4568<br>Support: +1 (555) 123-4569</p>
                    </div>
                    <div class="info-card">
                        <h5>📧 Email Addresses</h5>
                        <p>General: info@eliteacademy.edu<br>Admissions: admissions@eliteacademy.edu<br>Support: support@eliteacademy.edu</p>
                    </div>
                    <div class="info-card">
                        <h5>🕐 Office Hours</h5>
                        <p>Monday - Friday: 9:00 AM - 5:00 PM<br>Saturday: 10:00 AM - 2:00 PM<br>Sunday: Closed</p>
                    </div>
                    <div class="info-card">
                        <h5>🗺️ How to Find Us</h5>
                        <p>Elite Academy is conveniently located in the heart of Learning City. We are accessible via public transportation and have ample parking for visitors.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h5>Elite Academy</h5>
                    <p>Inspiring generations to achieve excellence through quality education.</p>
                </div>
                <div class="footer-column">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="courses.php">Courses</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h5>Contact Info</h5>
                    <p>📍 123 Education Lane, Learning City</p>
                    <p>📞 +1 (555) 123-4567</p>
                    <p>📧 info@eliteacademy.edu</p>
                </div>
                <div class="footer-column">
                    <h5>Follow Us</h5>
                    <div class="social-links">
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                        <a href="#">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Elite Academy. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
