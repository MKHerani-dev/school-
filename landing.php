<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Academy - Excellence in Education</title>
    <meta name="description" content="Elite Academy - A premier institution offering world-class education from Grade 6 to 12. Apply now for admissions.">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #1a237e;
            --primary-light: #283593;
            --accent: #f9a825;
            --accent-dark: #e65100;
            --white: #fff;
            --light: #f5f6fa;
            --text: #333;
            --text-light: #666;
            --shadow: 0 8px 32px rgba(26,35,126,.13);
        }

        body { font-family: 'Poppins', sans-serif; color: var(--text); }

        /* ---- NAVBAR ---- */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 5%; height: 70px;
            background: rgba(26,35,126,.97);
            backdrop-filter: blur(8px);
            box-shadow: 0 2px 16px rgba(0,0,0,.2);
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-logo-icon {
            width: 42px; height: 42px; background: var(--accent);
            border-radius: 50%; display: grid; place-items: center;
            font-size: 1.3rem; font-weight: 800; color: var(--primary);
        }
        .nav-brand-text { color: var(--white); }
        .nav-brand-text h1 { font-size: 1.15rem; font-weight: 700; line-height: 1.1; }
        .nav-brand-text span { font-size: .7rem; opacity: .8; }
        .nav-links { list-style: none; display: flex; gap: 8px; }
        .nav-links a {
            color: rgba(255,255,255,.85); text-decoration: none;
            padding: 7px 14px; border-radius: 20px;
            font-size: .9rem; font-weight: 500; transition: .2s;
        }
        .nav-links a:hover, .nav-links a.active { background: var(--accent); color: var(--primary); font-weight: 600; }
        .nav-cta {
            background: var(--accent) !important; color: var(--primary) !important;
            font-weight: 700 !important; padding: 9px 20px !important;
        }

        /* ---- HERO ---- */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d1b6b 0%, #1a237e 40%, #283593 70%, #0d47a1 100%);
            display: flex; align-items: center; justify-content: center;
            text-align: center; position: relative; overflow: hidden;
            padding: 100px 5% 60px;
        }
        .hero-bg-shapes {
            position: absolute; inset: 0; pointer-events: none;
        }
        .hero-bg-shapes::before {
            content: ''; position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(249,168,37,.12), transparent 60%);
            top: -100px; right: -100px; border-radius: 50%;
        }
        .hero-bg-shapes::after {
            content: ''; position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,.05), transparent 60%);
            bottom: -50px; left: -80px; border-radius: 50%;
        }
        .hero-content { position: relative; z-index: 2; max-width: 820px; }
        .hero-badge {
            display: inline-block;
            background: rgba(249,168,37,.15); border: 1px solid rgba(249,168,37,.4);
            color: var(--accent); padding: 6px 18px; border-radius: 30px;
            font-size: .82rem; font-weight: 600; letter-spacing: 1px;
            text-transform: uppercase; margin-bottom: 24px;
        }
        .hero h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            color: var(--white); line-height: 1.15; margin-bottom: 20px;
        }
        .hero h2 span { color: var(--accent); }
        .hero p {
            font-size: clamp(1rem, 2vw, 1.2rem); color: rgba(255,255,255,.8);
            max-width: 600px; margin: 0 auto 36px; line-height: 1.7;
        }
        .hero-actions { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .btn-hero-primary {
            background: var(--accent); color: var(--primary);
            padding: 14px 36px; border-radius: 30px; font-weight: 700;
            font-size: 1rem; text-decoration: none; transition: .25s;
            box-shadow: 0 4px 20px rgba(249,168,37,.4);
        }
        .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(249,168,37,.5); }
        .btn-hero-secondary {
            border: 2px solid rgba(255,255,255,.5); color: var(--white);
            padding: 14px 36px; border-radius: 30px; font-weight: 600;
            font-size: 1rem; text-decoration: none; transition: .25s;
        }
        .btn-hero-secondary:hover { border-color: var(--white); background: rgba(255,255,255,.1); }
        .hero-stats {
            display: flex; justify-content: center; gap: 48px; margin-top: 60px;
            flex-wrap: wrap;
        }
        .stat-item { color: var(--white); text-align: center; }
        .stat-num { font-size: 2rem; font-weight: 800; color: var(--accent); line-height: 1; }
        .stat-label { font-size: .82rem; opacity: .75; margin-top: 4px; }

        /* ---- SECTIONS ---- */
        section { padding: 80px 5%; }
        .section-tag {
            display: inline-block; background: rgba(26,35,126,.08);
            color: var(--primary); padding: 5px 16px; border-radius: 20px;
            font-size: .8rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            color: var(--primary); margin-bottom: 14px; line-height: 1.2;
        }
        .section-sub { color: var(--text-light); font-size: 1rem; max-width: 560px; line-height: 1.7; }
        .section-center { text-align: center; }
        .section-center .section-sub { margin: 0 auto; }

        /* ---- FEATURES ---- */
        .features { background: var(--light); }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px; margin-top: 48px;
        }
        .feature-card {
            background: var(--white); border-radius: 16px; padding: 32px 24px;
            box-shadow: var(--shadow); transition: .3s; text-align: center;
            border-top: 4px solid transparent;
        }
        .feature-card:hover { transform: translateY(-6px); border-top-color: var(--accent); }
        .feature-icon { font-size: 2.4rem; margin-bottom: 16px; }
        .feature-card h4 { font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 10px; }
        .feature-card p { color: var(--text-light); font-size: .92rem; line-height: 1.6; }

        /* ---- WHY US ---- */
        .why-us { background: var(--white); }
        .why-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; margin-top: 48px; }
        .why-list { list-style: none; display: flex; flex-direction: column; gap: 20px; }
        .why-list li {
            display: flex; align-items: flex-start; gap: 16px;
            background: var(--light); border-radius: 12px; padding: 20px;
        }
        .why-icon {
            width: 44px; height: 44px; background: var(--primary);
            border-radius: 10px; display: grid; place-items: center;
            font-size: 1.2rem; flex-shrink: 0;
        }
        .why-text h5 { font-weight: 700; color: var(--primary); margin-bottom: 4px; }
        .why-text p { font-size: .88rem; color: var(--text-light); line-height: 1.5; }
        .why-visual {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px; padding: 40px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 20px;
        }
        .why-stat-card {
            background: rgba(255,255,255,.1); border-radius: 12px;
            padding: 24px 16px; text-align: center; color: var(--white);
        }
        .why-stat-card .num { font-size: 2rem; font-weight: 800; color: var(--accent); }
        .why-stat-card .lbl { font-size: .8rem; opacity: .8; margin-top: 4px; }

        /* ---- COURSES PREVIEW ---- */
        .courses { background: var(--light); }
        .courses-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px; margin-top: 48px;
        }
        .course-card {
            background: var(--white); border-radius: 14px; overflow: hidden;
            box-shadow: var(--shadow); transition: .3s;
        }
        .course-card:hover { transform: translateY(-4px); }
        .course-header {
            padding: 24px; text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }
        .course-header .icon { font-size: 2.2rem; }
        .course-body { padding: 20px; }
        .course-body h4 { font-weight: 700; color: var(--primary); margin-bottom: 8px; font-size: .98rem; }
        .course-body p { font-size: .84rem; color: var(--text-light); line-height: 1.5; }

        /* ---- EVENTS ---- */
        .events { background: var(--white); }
        .events-list { display: flex; flex-direction: column; gap: 16px; margin-top: 48px; }
        .event-item {
            display: flex; gap: 20px; align-items: flex-start;
            background: var(--light); border-radius: 12px; padding: 20px;
            border-left: 4px solid var(--accent); transition: .2s;
        }
        .event-item:hover { box-shadow: var(--shadow); }
        .event-date {
            background: var(--primary); color: var(--white);
            border-radius: 10px; padding: 12px 16px;
            text-align: center; flex-shrink: 0; min-width: 64px;
        }
        .event-date .day { font-size: 1.5rem; font-weight: 800; line-height: 1; }
        .event-date .month { font-size: .7rem; text-transform: uppercase; opacity: .8; margin-top: 2px; }
        .event-info h5 { font-weight: 700; color: var(--primary); margin-bottom: 4px; }
        .event-info p { font-size: .88rem; color: var(--text-light); }

        /* ---- CTA ---- */
        .cta {
            background: linear-gradient(135deg, var(--primary), #0d47a1);
            text-align: center; color: var(--white);
        }
        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 3rem); margin-bottom: 16px;
        }
        .cta p { opacity: .85; max-width: 520px; margin: 0 auto 36px; font-size: 1rem; }
        .cta-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .btn-cta-primary {
            background: var(--accent); color: var(--primary);
            padding: 14px 36px; border-radius: 30px; font-weight: 700;
            text-decoration: none; transition: .25s;
        }
        .btn-cta-primary:hover { transform: translateY(-3px); background: #ffc107; }
        .btn-cta-outline {
            border: 2px solid rgba(255,255,255,.6); color: var(--white);
            padding: 14px 36px; border-radius: 30px; font-weight: 600;
            text-decoration: none; transition: .25s;
        }
        .btn-cta-outline:hover { background: rgba(255,255,255,.1); border-color: var(--white); }

        /* ---- FOOTER ---- */
        .footer {
            background: #0d1b6b; color: rgba(255,255,255,.8);
            padding: 60px 5% 30px;
        }
        .footer-grid {
            display: grid; grid-template-columns: 1.5fr repeat(3, 1fr);
            gap: 40px; margin-bottom: 40px;
        }
        .footer h5 { color: var(--white); font-size: .95rem; margin-bottom: 16px; font-weight: 700; }
        .footer p { font-size: .88rem; line-height: 1.7; }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .footer-links a { color: rgba(255,255,255,.7); text-decoration: none; font-size: .88rem; transition: .2s; }
        .footer-links a:hover { color: var(--accent); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 24px; text-align: center;
            font-size: .82rem; opacity: .6;
        }

        /* ---- RESPONSIVE ---- */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .why-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
            .hero-stats { gap: 32px; }
        }
        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <a href="landing.php" class="nav-brand">
            <div class="nav-logo-icon">E</div>
            <div class="nav-brand-text">
                <h1>Elite Academy</h1>
                <span>Excellence in Education</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="admission.php" class="nav-cta">Apply Now</a></li>
        </ul>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="hero-bg-shapes"></div>
        <div class="hero-content">
            <div class="hero-badge">🎓 Admissions Open 2025-26</div>
            <h2>Where <span>Excellence</span> Meets<br>Education</h2>
            <p>Elite Academy provides a world-class learning environment that shapes students into confident, compassionate, and competitive leaders of tomorrow.</p>
            <div class="hero-actions">
                <a href="admission.php" class="btn-hero-primary">Apply for Admission →</a>
                <a href="about.php" class="btn-hero-secondary">Explore Our Campus</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-num">25+</div>
                    <div class="stat-label">Years of Excellence</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">5000+</div>
                    <div class="stat-label">Alumni Worldwide</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">98%</div>
                    <div class="stat-label">Pass Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">50+</div>
                    <div class="stat-label">Expert Teachers</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="features">
        <div class="section-center">
            <div class="section-tag">Why Choose Us</div>
            <h2 class="section-title">A Complete Learning Experience</h2>
            <p class="section-sub">We go beyond textbooks to build character, creativity, and confidence in every student.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h4>CBSE Curriculum</h4>
                <p>Comprehensive, structured curriculum that builds strong academic foundations from Grade 6 to 12.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔬</div>
                <h4>Modern Labs</h4>
                <p>State-of-the-art Science, Computer, and Language labs with the latest equipment for hands-on learning.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍🏫</div>
                <h4>Expert Teachers</h4>
                <p>Highly qualified and experienced educators with a passion for teaching and student mentorship.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏆</div>
                <h4>Sports & Activities</h4>
                <p>Robust extracurricular program including sports, arts, debate, and cultural activities.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💻</div>
                <h4>Digital Learning</h4>
                <p>Smart classrooms with digital whiteboards and e-learning tools to make learning engaging.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h4>Safe Campus</h4>
                <p>CCTV-monitored, secure campus with trained staff ensuring the safety of every student.</p>
            </div>
        </div>
    </section>

    <!-- ===== WHY US ===== -->
    <section class="why-us">
        <div style="max-width:1200px;margin:0 auto;">
            <div class="section-tag">Our Promise</div>
            <h2 class="section-title">Built for Student Success</h2>
            <p class="section-sub">Every program, every teacher, every facility — all designed to help your child reach their full potential.</p>
            <div class="why-grid">
                <ul class="why-list">
                    <li>
                        <div class="why-icon">🎯</div>
                        <div class="why-text">
                            <h5>Personalized Attention</h5>
                            <p>Small class sizes ensure every student gets the individual guidance they deserve.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon">🌍</div>
                        <div class="why-text">
                            <h5>Global Perspective</h5>
                            <p>International exposure through exchange programs, MUNs, and global competitions.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon">🤝</div>
                        <div class="why-text">
                            <h5>Parent Partnership</h5>
                            <p>Regular PTMs, parent portals, and open communication to keep families involved.</p>
                        </div>
                    </li>
                    <li>
                        <div class="why-icon">📈</div>
                        <div class="why-text">
                            <h5>Career Guidance</h5>
                            <p>Dedicated career counselors who help students choose the right path after school.</p>
                        </div>
                    </li>
                </ul>
                <div class="why-visual">
                    <div class="why-stat-card">
                        <div class="num">98%</div>
                        <div class="lbl">Board Pass Rate</div>
                    </div>
                    <div class="why-stat-card">
                        <div class="num">50+</div>
                        <div class="lbl">Teachers</div>
                    </div>
                    <div class="why-stat-card">
                        <div class="num">7</div>
                        <div class="lbl">Grades (6-12)</div>
                    </div>
                    <div class="why-stat-card">
                        <div class="num">25+</div>
                        <div class="lbl">Years Old</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== COURSES PREVIEW ===== -->
    <section class="courses">
        <div class="section-center">
            <div class="section-tag">Academics</div>
            <h2 class="section-title">Our Core Subjects</h2>
            <p class="section-sub">A balanced curriculum covering all major disciplines to create well-rounded students.</p>
        </div>
        <div class="courses-grid">
            <div class="course-card">
                <div class="course-header"><div class="icon">🔢</div></div>
                <div class="course-body"><h4>Mathematics</h4><p>From algebra to calculus — building logical thinking and problem-solving.</p></div>
            </div>
            <div class="course-card">
                <div class="course-header"><div class="icon">⚗️</div></div>
                <div class="course-body"><h4>Science</h4><p>Physics, Chemistry, Biology — hands-on experiments and theory combined.</p></div>
            </div>
            <div class="course-card">
                <div class="course-header"><div class="icon">🌐</div></div>
                <div class="course-body"><h4>English</h4><p>Language, literature, and communication skills for a global career.</p></div>
            </div>
            <div class="course-card">
                <div class="course-header"><div class="icon">🖥️</div></div>
                <div class="course-body"><h4>Computer Science</h4><p>Programming, digital literacy, and AI fundamentals for the modern world.</p></div>
            </div>
            <div class="course-card">
                <div class="course-header"><div class="icon">🗺️</div></div>
                <div class="course-body"><h4>Social Studies</h4><p>History, geography, civics — understanding the world we live in.</p></div>
            </div>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="courses.php" style="display:inline-block;background:var(--primary);color:#fff;padding:13px 34px;border-radius:30px;text-decoration:none;font-weight:600;transition:.2s;" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">View All Courses →</a>
        </div>
    </section>

    <!-- ===== EVENTS ===== -->
    <section class="events" style="background:#fff;">
        <div class="section-center">
            <div class="section-tag">Upcoming</div>
            <h2 class="section-title">Events & Activities</h2>
        </div>
        <div style="max-width:750px;margin:0 auto;">
            <div class="events-list">
                <div class="event-item">
                    <div class="event-date"><div class="day">31</div><div class="month">Mar</div></div>
                    <div class="event-info"><h5>Admission Deadline 2025-26</h5><p>Last date to submit applications for the upcoming academic year. Apply online or at the admission office.</p></div>
                </div>
                <div class="event-item">
                    <div class="event-date"><div class="day">15</div><div class="month">Apr</div></div>
                    <div class="event-info"><h5>Annual Science Exhibition</h5><p>Students present innovative science projects and experiments. Open to parents and guests.</p></div>
                </div>
                <div class="event-item">
                    <div class="event-date"><div class="day">10</div><div class="month">May</div></div>
                    <div class="event-info"><h5>Inter-School Sports Day</h5><p>Annual athletics meet featuring cricket, football, and track events across all grades.</p></div>
                </div>
                <div class="event-item">
                    <div class="event-date"><div class="day">15</div><div class="month">Jun</div></div>
                    <div class="event-info"><h5>Admission Results Announced</h5><p>Results for all admission applications will be communicated via email and SMS.</p></div>
                </div>
            </div>
            <div style="text-align:center;margin-top:28px;">
                <a href="events.php" style="display:inline-block;border:2px solid var(--primary);color:var(--primary);padding:11px 28px;border-radius:30px;text-decoration:none;font-weight:600;">All Events →</a>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta">
        <div class="hero-badge" style="margin-bottom:20px;">🎓 Admissions Open Now</div>
        <h2>Ready to Join Elite Academy?</h2>
        <p>Take the first step toward your child's bright future. Apply online in minutes — our team will guide you through the rest.</p>
        <div class="cta-buttons">
            <a href="admission.php" class="btn-cta-primary">Apply for Admission</a>
            <a href="contact.php" class="btn-cta-outline">Talk to Us First</a>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="footer-grid">
            <div>
                <h5>🎓 Elite Academy</h5>
                <p>Inspiring generations since 1999. We are committed to providing an exceptional educational experience in a safe, inclusive, and nurturing environment.</p>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="courses.php">Courses</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="admission.php">Admissions</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Academics</h5>
                <ul class="footer-links">
                    <li><a href="courses.php">Grade 6-8</a></li>
                    <li><a href="courses.php">Grade 9-10</a></li>
                    <li><a href="courses.php">Grade 11-12</a></li>
                    <li><a href="events.php">Events</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact Us</h5>
                <p style="font-size:.85rem;line-height:2;">
                    📍 123 Education Lane, Learning City<br>
                    📞 +1 (555) 123-4567<br>
                    📧 info@eliteacademy.edu<br>
                    🕐 Mon-Fri: 9am - 5pm
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Elite Academy. All rights reserved. | Built with care for education.</p>
        </div>
    </footer>

</body>
</html>
