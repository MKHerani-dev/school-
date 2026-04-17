<?php
include 'db.php'; // session_start() aur helpers yahan se aate hain

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- CSRF Check ---
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = "Invalid request. Please refresh the page and try again.";
    } else {

        // --- Input Sanitization ---
        $fname     = sanitize_input($_POST['fname']     ?? '');
        $lname     = sanitize_input($_POST['lname']     ?? '');
        $dob       = sanitize_input($_POST['dob']       ?? '');
        $email     = sanitize_input($_POST['email']     ?? '');
        $phone     = sanitize_input($_POST['phone']     ?? '');
        $class     = sanitize_input($_POST['class']     ?? '');
        $school    = sanitize_input($_POST['school']    ?? '');
        $gpa       = (int) ($_POST['gpa'] ?? 0);
        $interests = sanitize_input($_POST['interests'] ?? '');
        $gname     = sanitize_input($_POST['gname']     ?? '');
        $gphone    = sanitize_input($_POST['gphone']    ?? '');
        $gemail    = sanitize_input($_POST['gemail']    ?? '');

        // --- Server-side Validation ---
        $valid_classes = ['6','7','8','9','10','11','12'];

        if (empty($fname) || strlen($fname) > 100)
            $error = "Valid first name required.";
        elseif (empty($lname) || strlen($lname) > 100)
            $error = "Valid last name required.";
        elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob))
            $error = "Valid date of birth required.";
        elseif (!validate_email($email))
            $error = "Valid email address required.";
        elseif (!validate_phone($phone))
            $error = "Valid phone number required (7-20 digits).";
        elseif (!in_array($class, $valid_classes))
            $error = "Please select a valid grade.";
        elseif (empty($school) || strlen($school) > 200)
            $error = "Valid school name required.";
        elseif ($gpa < 0 || $gpa > 100)
            $error = "GPA must be between 0 and 100.";
        elseif (empty($gname) || strlen($gname) > 100)
            $error = "Guardian name required.";
        elseif (!validate_phone($gphone))
            $error = "Valid guardian phone required.";
        elseif (!empty($gemail) && !validate_email($gemail))
            $error = "Valid guardian email required.";
        else {
            // --- Prepared Statement (SQL Injection se 100% safe) ---
            $stmt = $conn->prepare(
                "INSERT INTO admissions 
                 (fname, lname, dob, email, phone, class, school, gpa, interests, gname, gphone, gemail)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if ($stmt) {
                $stmt->bind_param(
                    "sssssssissss",
                    $fname, $lname, $dob, $email, $phone,
                    $class, $school, $gpa, $interests,
                    $gname, $gphone, $gemail
                );

                if ($stmt->execute()) {
                    $success = "✅ Application submitted successfully! We will contact you soon.";
                    // CSRF token regenerate karo after successful submission
                    unset($_SESSION['csrf_token']);
                } else {
                    error_log("Admission insert error: " . $stmt->error);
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
    <title>Admission - Elite Academy</title>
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
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <h2>Admission Form</h2>
            <p>Join Elite Academy - Apply Today</p>
        </div>
    </section>

    <section class="admission-section">
        <div class="container">
            <div class="admission-info">
                <h3>Welcome to Elite Academy</h3>
                <p>We are excited that you are interested in joining our community of learners. Elite Academy offers a world-class education in a supportive and inclusive environment. Fill out the form below to begin your application process.</p>
                <div class="info-boxes">
                    <div class="info-box">
                        <h5>Application Requirements</h5>
                        <ul>
                            <li>Completed application form</li>
                            <li>Academic transcripts</li>
                            <li>Letters of recommendation</li>
                            <li>Entrance examination (if applicable)</li>
                        </ul>
                    </div>
                    <div class="info-box">
                        <h5>Admission Timeline</h5>
                        <ul>
                            <li>Application Deadline: March 31</li>
                            <li>Interview Period: April - May</li>
                            <li>Result Announcement: June 15</li>
                            <li>Registration: June 20 - July 15</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="admission-form-container">
                <h3>Admission Form</h3>

                <?php if ($success): ?>
                    <p class="msg-success"><?php echo $success; ?></p>
                <?php elseif ($error): ?>
                    <p class="msg-error"><?php echo $error; ?></p>
                <?php endif; ?>

                <form class="admission-form" action="admission.php" method="POST" novalidate>
                    <!-- CSRF Token - Security ke liye zaroori -->
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <fieldset>
                        <legend>Applicant Information</legend>
                        <div class="form-group">
                            <label for="fname">First Name *</label>
                            <input type="text" id="fname" name="fname" maxlength="100" required placeholder="Enter your first name">
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name *</label>
                            <input type="text" id="lname" name="lname" maxlength="100" required placeholder="Enter your last name">
                        </div>
                        <div class="form-group">
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" name="dob" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" maxlength="150" required placeholder="Enter your email">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" maxlength="20" required placeholder="Enter your phone number">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Academic Information</legend>
                        <div class="form-group">
                            <label for="class">Select Class/Grade *</label>
                            <select id="class" name="class" required>
                                <option value="">-- Please Select --</option>
                                <option value="6">Grade 6</option>
                                <option value="7">Grade 7</option>
                                <option value="8">Grade 8</option>
                                <option value="9">Grade 9</option>
                                <option value="10">Grade 10</option>
                                <option value="11">Grade 11</option>
                                <option value="12">Grade 12</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="school">Current School Name *</label>
                            <input type="text" id="school" name="school" maxlength="200" required placeholder="Enter your current school name">
                        </div>
                        <div class="form-group">
                            <label for="gpa">Previous Grade Average (%) *</label>
                            <input type="number" id="gpa" name="gpa" min="0" max="100" required placeholder="Enter your average percentage">
                        </div>
                        <div class="form-group">
                            <label for="interests">Areas of Interest</label>
                            <textarea id="interests" name="interests" rows="3" maxlength="1000" placeholder="Tell us about your academic interests"></textarea>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Guardian Information</legend>
                        <div class="form-group">
                            <label for="gname">Guardian Name *</label>
                            <input type="text" id="gname" name="gname" maxlength="100" required placeholder="Enter guardian's full name">
                        </div>
                        <div class="form-group">
                            <label for="gphone">Guardian Phone *</label>
                            <input type="tel" id="gphone" name="gphone" maxlength="20" required placeholder="Enter guardian's phone number">
                        </div>
                        <div class="form-group">
                            <label for="gemail">Guardian Email</label>
                            <input type="email" id="gemail" name="gemail" maxlength="150" placeholder="Enter guardian's email">
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Declaration</legend>
                        <div class="form-group checkbox">
                            <input type="checkbox" id="agreement" name="agreement" required>
                            <label for="agreement">I confirm that all information provided in this form is true and correct. I understand that false information may result in rejection of the application.</label>
                        </div>
                        <div class="form-group checkbox">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">I agree to the terms and conditions of Elite Academy.</label>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-large">Submit Application</button>
                        <button type="reset" class="btn btn-secondary btn-large">Clear Form</button>
                    </div>
                </form>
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
