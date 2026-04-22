<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zambezi Diamond Group | Portal</title>
    <meta name="description" content="Zambezi Diamond Group of Companies – Your gateway to ZD Limited, ZDC Limited, IBS Limited and Blu Reef Limited.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a href="#" class="navbar-brand">
                <div class="logo-icon">ZDG</div>
                <span>Zambezi Diamond</span>
            </a>
            <ul class="nav-links">
                <li><a href="#hero" class="active">Home</a></li>
                <li><a href="#companies">Companies</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- ========== HERO ========== -->
    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Welcome to the Group Portal
                </div>
                <h1>Powering Zambia's <span>Future</span> Together</h1>
                <p>The Zambezi Diamond Group of Companies brings together industry leaders across construction, technology, sustainable investment, and business services — driving growth and innovation in Zambia and beyond.</p>
                <div class="hero-buttons">
                    <a href="#companies" class="btn btn-primary">Our Companies</a>
                    <a href="#contact" class="btn btn-outline">Get in Touch</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-graphic">
                    <div class="circle-outer">
                        <div class="node">ZDG</div>
                        <div class="node">ZD<br>Limited</div>
                        <div class="node">ZDC<br>Limited</div>
                        <div class="node">IBS<br>Limited</div>
                        <div class="node">Blu Reef<br>Limited</div>
                    </div>
                    <div class="circle-inner"></div>
                    <div class="center-logo">ZDG</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== COMPANIES ========== -->
    <section class="companies" id="companies">
        <div class="container">
            <div class="section-title fade-up">
                <h2>Our Companies</h2>
                <p>Five dynamic companies united under one vision — excellence, innovation, and sustainable growth.</p>
                <div class="accent-line"></div>
            </div>
            <div class="companies-grid" id="companiesGrid">
                <!-- Loaded via JS from API / fallback -->
                <div class="skeleton"></div>
                <div class="skeleton"></div>
                <div class="skeleton"></div>
                <div class="skeleton"></div>
                <div class="skeleton"></div>
            </div>
        </div>
    </section>

    <!-- ========== ABOUT ========== -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-visual fade-up">
                    <div class="stats-box">
                        <div class="stat-item">
                            <div class="stat-number">4</div>
                            <div class="stat-label">Group Companies</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">10+</div>
                            <div class="stat-label">Years Experience</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">200+</div>
                            <div class="stat-label">Team Members</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Projects Delivered</div>
                        </div>
                    </div>
                </div>
                <div class="about-content fade-up">
                    <h2>Building a Legacy of <span>Excellence</span></h2>
                    <p>The Zambezi Diamond Group is a proudly Zambian conglomerate with interests spanning construction, technology, sustainable resources, and integrated business services.</p>
                    <p>Our mission is to create lasting value for our stakeholders, empower communities, and drive economic progress through our diverse portfolio of companies.</p>
                    <ul class="values-list">
                        <li><span class="check">&#10003;</span> Integrity &amp; Transparency</li>
                        <li><span class="check">&#10003;</span> Innovation &amp; Excellence</li>
                        <li><span class="check">&#10003;</span> Community Empowerment</li>
                        <li><span class="check">&#10003;</span> Sustainable Development</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CONTACT ========== -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="section-title fade-up">
                <h2>Contact Us</h2>
                <p>Have a question or want to work with us? We'd love to hear from you.</p>
                <div class="accent-line"></div>
            </div>
            <div class="contact-wrapper fade-up">
                <div class="contact-info">
                    <h3>Let's Connect</h3>
                    <p>Reach out to the Zambezi Diamond Group head office. Our team is ready to assist you with any enquiries.</p>
                    <div class="contact-detail">
                        <div class="icon-circle">&#9993;</div>
                        <div class="detail-text">
                            <div class="label">Email</div>
                            <div class="value">info@zambezidiamond.co.zm</div>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="icon-circle">&#9742;</div>
                        <div class="detail-text">
                            <div class="label">Phone</div>
                            <div class="value">+260 211 000 000</div>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="icon-circle">&#9873;</div>
                        <div class="detail-text">
                            <div class="label">Address</div>
                            <div class="value">Lusaka, Zambia</div>
                        </div>
                    </div>
                </div>
                <div class="contact-form-wrap">
                    <h3>Send a Message</h3>
                    <form id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="John Mwanza" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="john@example.com" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company">Company / Organisation</label>
                                <input type="text" id="company" name="company" placeholder="Your company">
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" id="subject" name="subject" placeholder="How can we help?">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                        <div id="formMessage" class="form-message"></div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#" class="navbar-brand" style="color:#fff;">
                        <div class="logo-icon">ZDG</div>
                        <span>Zambezi Diamond Group</span>
                    </a>
                    <p>A proudly Zambian conglomerate committed to excellence, innovation, and sustainable growth across diverse industries.</p>
                </div>
                <div>
                    <h4>Companies</h4>
                    <ul class="footer-links">
                        <li><a href="#">Zambezi Diamond Group</a></li>
                        <li><a href="#">ZD Limited</a></li>
                        <li><a href="#">ZDC Limited</a></li>
                        <li><a href="#">IBS Limited</a></li>
                        <li><a href="#">Blu Reef Limited</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#companies">Companies</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Contact</h4>
                    <ul class="footer-links">
                        <li><a href="mailto:info@zambezidiamond.co.zm">info@zambezidiamond.co.zm</a></li>
                        <li><a href="tel:+260211000000">+260 211 000 000</a></li>
                        <li><a>Lusaka, Zambia</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; <?php echo date('Y'); ?> Zambezi Diamond Group. All rights reserved.</span>
                <span>portal.zambezidiamond.co.zm</span>
            </div>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
