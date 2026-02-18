<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shivaay Children Hospital</title>
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">


    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&amp;display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />
    <link rel="stylesheet" href="assets/css/timePicker.css" />


    <link rel="stylesheet" href="assets/css/module-css/slider.css" />
    <link rel="stylesheet" href="assets/css/module-css/banner.css" />
    <link rel="stylesheet" href="assets/css/module-css/footer.css" />
    <link rel="stylesheet" href="assets/css/module-css/feature.css" />
    <link rel="stylesheet" href="assets/css/module-css/about.css" />
    <link rel="stylesheet" href="assets/css/module-css/brand.css" />
    <link rel="stylesheet" href="assets/css/module-css/service.css" />
    <link rel="stylesheet" href="assets/css/module-css/project.css" />
    <link rel="stylesheet" href="assets/css/module-css/team.css" />
    <link rel="stylesheet" href="assets/css/module-css/faq.css" />
    <link rel="stylesheet" href="assets/css/module-css/testimonial.css" />
    <link rel="stylesheet" href="assets/css/module-css/blog.css" />
    <link rel="stylesheet" href="assets/css/module-css/contact.css" />
    <link rel="stylesheet" href="assets/css/module-css/sliding-text.css" />
    <link rel="stylesheet" href="assets/css/module-css/newsletter.css" />
    <link rel="stylesheet" href="assets/css/module-css/why-choose.css" />
    <link rel="stylesheet" href="assets/css/module-css/appiontment.css" />
    <link rel="stylesheet" href="assets/css/module-css/counter.css" />
    <link rel="stylesheet" href="assets/css/module-css/page-header.css" />


    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <style>
        :root {
            --primary-green: #66c447;
            --primary-blue: #0083e1;
            --primary-orange: #ff9f1c;
            --primary-navy: #041c4a;
            --light-bg: #f2f6ff;
            --card-bg: #ffffffee;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }



        /* HERO SECTION */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-navy), var(--primary-blue));
            padding: 90px 0;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before,
        .hero-section::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(60px);
        }

        .hero-section::before {
            width: 520px;
            height: 520px;
            background: var(--primary-green);
            top: -35%;
            right: -12%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-section::after {
            width: 420px;
            height: 420px;
            background: var(--primary-orange);
            bottom: -25%;
            left: -8%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(20px, 20px);
            }
        }

        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            letter-spacing: 1px;
            position: relative;
            z-index: 2;
        }

        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-top: 10px;
            position: relative;
            z-index: 2;
        }

        /* CONTACT CARDS */
        .contact-item {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 32px 26px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.6);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            height: 100%;
        }

        .contact-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: 0.6s;
        }

        .contact-item:hover::before {
            left: 100%;
        }

        .contact-item:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border-color: rgba(255, 255, 255, 0.9);
        }

        .contact-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            border-radius: 20px;
            margin-right: 18px;
            color: #fff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            transition: 0.4s;
            flex-shrink: 0;
        }

        .contact-item:hover .contact-icon {
            transform: rotate(10deg) scale(1.1);
        }

        .icon-phone {
            background: linear-gradient(135deg, #66c447, #4a9a2e);
            box-shadow: 0 8px 24px rgba(102, 196, 71, 0.4);
        }

        .icon-email {
            background: linear-gradient(135deg, #0083e1, #005ba8);
            box-shadow: 0 8px 24px rgba(0, 131, 225, 0.4);
        }

        .icon-location {
            background: linear-gradient(135deg, #ff9f1c, #e68a00);
            box-shadow: 0 8px 24px rgba(255, 159, 28, 0.4);
        }

        .icon-time {
            background: linear-gradient(135deg, #041c4a, #082d6f);
            box-shadow: 0 8px 24px rgba(4, 28, 74, 0.4);
        }

        .contact-item h5 {
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        .contact-item p,
        .contact-item a {
            margin: 0;
            line-height: 1.6;
        }

        .contact-item a {
            text-decoration: none;
            color: var(--primary-blue);
            font-weight: 500;
            transition: 0.3s;
            display: inline-block;
        }

        .contact-item a:hover {
            color: var(--primary-orange);
            transform: translateX(5px);
        }

        /* FORM CARD */
        .form-card {
            background: linear-gradient(145deg, #ffffff, #f8fbff);
            padding: 50px 45px;
            border-radius: 28px;
            backdrop-filter: blur(12px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .form-card::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 196, 71, 0.08) 0%, transparent 70%);
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .form-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15);
        }

        .form-card h3 {
            color: var(--primary-navy);
            font-weight: 800;
            margin-bottom: 30px;
            font-size: 1.8rem;
            position: relative;
            z-index: 2;
        }

        .form-card h3 i {
            color: var(--primary-blue);
            margin-right: 12px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-navy);
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            padding: 15px 22px;
            border: 2px solid #e8eef7;
            transition: all 0.3s ease;
            background: #ffffff;
            font-size: 1rem;
            position: relative;
            z-index: 2;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 6px rgba(0, 131, 225, 0.15);
            transform: translateY(-2px);
            background: #fff;
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, #66c447, #4a9a2e);
            border: none;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(102, 196, 71, 0.35);
            color: #fff;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .btn-submit::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.6s;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 12px 35px rgba(102, 196, 71, 0.5);
        }

        .btn-submit:active {
            transform: translateY(-2px) scale(0.98);
        }

        /* MAP */
        .map-container {
            height: 100%;
            min-height: 450px;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: all 0.4s ease;
        }

        .map-container:hover {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .hero-title {
                font-size: 2.3rem;
            }

            .hero-section p {
                font-size: 1rem;
            }

            .contact-item {
                flex-direction: column;
                text-align: center;
            }

            .contact-icon {
                margin: 0 auto 12px;
            }

            .form-card {
                padding: 35px 25px;
            }

            .form-card h3 {
                font-size: 1.5rem;
            }

            .map-container {
                min-height: 350px;
            }
        }

        /* SUCCESS MESSAGE STYLING */
        .success-message {
            display: none;
            background: linear-gradient(135deg, #66c447, #4a9a2e);
            color: white;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            margin-top: 20px;
            animation: slideIn 0.5s ease;
            position: relative;
            z-index: 2;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* Professional Contact Card */
        .pro-contact-card {
            position: relative;
            background: #ffffff;
            padding: 20px;
            border-radius: 22px;
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9edf5;
            overflow: hidden;
            display: flex;
            align-items: center;
            transition: all 0.35s ease;
        }

        /* Hover Effect */
        .pro-contact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
            border-color: #d8e2f1;
        }

        /* Left Icon */
        .pro-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            flex-shrink: 0;
            /* margin-right: 18px; */
            z-index: 2;
        }

        /* Background watermark icon */
        .pro-bg-icon {
            position: absolute;
            bottom: -10px;
            right: -5px;
            font-size: 90px;
            color: rgba(0, 0, 0, 0.05);
            transition: all 0.45s ease;
            z-index: 1;
        }

        .pro-contact-card:hover .pro-bg-icon {
            transform: translate(6px, 6px) scale(1.12);
            color: rgba(0, 0, 0, 0.08);
        }

        /* Text styling */
        .pro-text h5 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #041c4a;
            margin-bottom: 6px;
        }

        .pro-text a,
        .pro-text p {
            margin: 0;
            font-size: 0.98rem;
            line-height: 1.55;
            color: #555;
            text-decoration: none;
        }

        .pro-text a:hover {
            color: #0083e1;
        }

        /* COLORS */
        .icon-phone {
            background: linear-gradient(135deg, #66c447, #4a9a2e);
        }

        .icon-email {
            background: linear-gradient(135deg, #0083e1, #005ba8);
        }

        .icon-location {
            background: linear-gradient(135deg, #ff9f1c, #e68a00);
        }

        .icon-time {
            background: linear-gradient(135deg, #041c4a, #082d6f);
        }
    </style>


    <style>
        .page-header {
            position: relative;
            display: block;
            overflow: hidden;
            z-index: 1;
        }

        .page-header__bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            z-index: -1;
        }

        .page-header__bg::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, #BEE1E6 0%, rgba(190, 225, 230, 0) 100%);
        }

        .thm-breadcrumb__inner {
            position: relative;
            display: block;
        }

        .page-header__inner {
            position: relative;
            display: block;
            padding: 190px 0 168px;
            z-index: 15;
        }

        .page-header__inner h3 {
            font-size: 40px;
            color: var(--careon-black);
            line-height: 40px;
            font-weight: 500;
            margin-bottom: 18px;
        }


        .thm-breadcrumb__inner {
            position: relative;
            display: block;
        }


        @media (max-width: 600px) {
            .page-header__inner {
                padding: 100px 0 50px;

            }
        }
    </style>


    <style>
        .pro-text a,
        .pro-text p {
            word-break: break-word;
            /* Allows long words/emails to wrap */
            display: inline-block;
            max-width: 100%;
            /* Ensures it doesn't overflow the card */
        }

        .pro-contact-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>


</head>

<body class="custom-cursor">

    <!-- <section class="hero-section" data-aos="fade-down">
  <h1 class="hero-title">Get In Touch With Us</h1>
  <p>We're Here to Care for Your Little Ones - 24/7</p>
</section> -->
    <div class="page-wrapper">

        <?php include 'nav.php'; ?>


        <div style="background: var(--light-bg);">
            <section class="page-header">
                <div class="page-header__bg" style="background-image: url(img/section_img_2.png);"></div>
                <div class="container">
                    <div class="page-header__inner">
                        <h3>Contact</h3>
                    </div>
                </div>
            </section>

            <div class="container py-5">

                <div class="row g-4 mb-5" data-aos="fade-up">

                    <!-- PHONE -->
                    <div class="col-lg-3 col-md-6">
                        <div class="pro-contact-card">
                            <center>
                                <div class="pro-icon icon-phone"><i class="fas fa-phone"></i></div>
                            </center>
                            <br>
                            <center>
                                <div class="pro-text">
                                    <h5 class="mb-3">Phone</h5>
                                    <a href="tel:+919662204948">+91 9662204948</a><br><br>
                                </div>
                            </center>
                            <br><br>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="col-lg-3 col-md-6">
                        <div class="pro-contact-card">
                            <center>
                                <div class="pro-icon icon-email"><i class="fas fa-envelope"></i></div>
                            </center>
                            <br>
                            <center>
                                <div class="pro-text">
                                    <h5 class="mb-3">Email</h5>
                                    <a href="mailto:shivaaychildrenhospital14@gmail.com">shivaaychildrenhospital14@gmail.com</a>
                                </div>
                            </center>
                            <br><br>
                        </div>
                    </div>

                    <!-- LOCATION -->
                    <div class="col-lg-3 col-md-6">
                        <div class="pro-contact-card">
                            <center>
                                <div class="pro-icon icon-location"><i class="fas fa-map-marker-alt"></i></div>
                            </center>
                            <br>
                            <center>
                                <div class="pro-text">
                                    <a href="https://maps.app.goo.gl/sVZywqDYfxtF8Drw9" target="_blank">
                                        <h5 class="mb-3">Location</h5>
                                        <p>3rd Floor, Shree Shanti Heights, Opposite D-Mart, Top-3 Circle, Adhewada, Bhavnagar</p>
                                    </a>
                                </div>
                            </center>
                            <br>
                        </div>
                    </div>

                    <!-- WORKING HOURS -->
                    <div class="col-lg-3 col-md-6">
                        <div class="pro-contact-card">
                            <center>
                                <div class="pro-icon icon-time"><i class="fas fa-clock"></i></div>
                            </center>
                            <br>
                            <center>
                                <div class="pro-text">
                                    <h5 class="mb-3">Working Hours</h5>
                                    <p>
                                        <strong>OPD:</strong> 9:00 AM to 2:00 PM <br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        5:00 PM to 8:00 PM
                                    </p>
                                    <br>
                                    <p><strong>Emergency:</strong> 24/7</p>
                                </div>
                            </center>
                            <br>
                        </div>
                    </div>

                </div>

                <div class="row g-4" data-aos="fade-up" data-aos-delay="200">

                    <div class="col-lg-6">
                        <div class="map-container">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3706.3114965108593!2d72.14857007478786!3d21.729446363345417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395f5bb39729498f%3A0x83ad4fac39300cfe!2sShivaay%20Children%20Hospital%20-%20Dr.%20Sudhir%20Jadav!5e0!3m2!1sen!2sin!4v1764750336788!5m2!1sen!2sin"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-card">
                            <h3><i class="fas fa-paper-plane"></i> Send Us a Message</h3>
                            <form class="gform pure-form pure-form-stacked" method="POST" data-email=""
                                action="" id="contactForm">
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="fullname" required />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="tel" class="form-control" name="phone" required />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" required />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Message *</label>
                                    <textarea class="form-control" rows="4" name="message" required></textarea>
                                </div>

                                <button type="submit" class="btn-submit w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>

                                <div class="success-message" id="successMessage">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Thank you! Your message has been sent successfully. We'll get back to you soon.
                                </div>


                                <!-- Thankyou_message --><br>
                                <div class="thankyou_message" style="display:none;background:none;border:8px solid gray;border-radius: 40px;width: 400px;padding-top: 15px;padding-bottom: 40px;padding-left: 20px;padding-right: 20px;"><br><br>
                                    <h1>Thanks for contacting us!</h1>
                                    <h1>*******</h1>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!--Site Footer Start-->
        <?php include 'footer.php'; ?>
        <!--Site Footer End-->


    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Form submission handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Show success message
            const successMsg = document.getElementById('successMessage');
            successMsg.style.display = 'block';

            // Reset form
            this.reset();

            // Hide success message after 5 seconds
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 5000);
        });
    </script>

    <script data-cfasync="false" type="text/javascript">
        (function() {
            function validEmail(email) {
                var re = /^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i;
                return re.test(email);
            }

            function validateHuman(honeypot) {
                if (honeypot) {
                    console.log("Robot Detected!");
                    return true;
                } else {
                    console.log("Welcome Human!");
                }
            }

            function getFormData(form) {
                var elements = form.elements;

                var fields = Object.keys(elements).filter(function(k) {
                    return (elements[k].name !== "honeypot");
                }).map(function(k) {
                    if (elements[k].name !== undefined) {
                        return elements[k].name;
                    } else if (elements[k].length > 0) {
                        return elements[k].item(0).name;
                    }
                }).filter(function(item, pos, self) {
                    return self.indexOf(item) == pos && item;
                });

                var formData = {};
                fields.forEach(function(name) {
                    var element = elements[name];
                    formData[name] = element.value;
                    if (element.length) {
                        var data = [];
                        for (var i = 0; i < element.length; i++) {
                            var item = element.item(i);
                            if (item.checked || item.selected) {
                                data.push(item.value);
                            }
                        }
                        formData[name] = data.join(', ');
                    }
                });

                // add form-specific values into the data
                formData.formDataNameOrder = JSON.stringify(fields);
                formData.formGoogleSheetName = form.dataset.sheet || "Sheet1"; // default sheet name
                formData.formGoogleSendEmail = form.dataset.email || ""; // no email by default

                console.log(formData);
                return formData;
            }

            function handleFormSubmit(event) {
                event.preventDefault();
                var form = event.target;
                var data = getFormData(form);
                if (data.email && !validEmail(data.email)) {
                    var invalidEmail = form.querySelector(".email-invalid");
                    if (invalidEmail) {
                        invalidEmail.style.display = "block";
                        return false;
                    }
                } else {
                    disableAllButtons(form);
                    var url = form.action;
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', url);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onreadystatechange = function() {
                        console.log(xhr.status, xhr.statusText);
                        console.log(xhr.responseText);
                        var formElements = form.querySelector(".form-elements")
                        if (formElements) {
                            formElements.style.display = "none"; // hide form
                        }
                        var thankYouMessage = form.querySelector(".thankyou_message");
                        if (thankYouMessage) {
                            thankYouMessage.style.display = "block";
                        }
                        return;
                    };
                    var encoded = Object.keys(data).map(function(k) {
                        return encodeURIComponent(k) + "=" + encodeURIComponent(data[k]);
                    }).join('&');
                    xhr.send(encoded);
                }
            }

            function loaded() {
                console.log("Contact form submission handler loaded successfully.");
                var forms = document.querySelectorAll("form.gform");
                for (var i = 0; i < forms.length; i++) {
                    forms[i].addEventListener("submit", handleFormSubmit, false);
                }
            };
            document.addEventListener("DOMContentLoaded", loaded, false);

            function disableAllButtons(form) {
                var buttons = form.querySelectorAll("button");
                for (var i = 0; i < buttons.length; i++) {
                    buttons[i].disabled = true;
                }
            }
        })();
    </script>

    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jarallax.min.js"></script>
    <script src="assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="assets/js/jquery.appear.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.circle-progress.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/jquery.validate.min.js"></script>
    <script src="assets/js/wNumb.min.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/jquery-ui.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/jquery-sidebar-content.js"></script>
    <script src="assets/js/marquee.min.js"></script>
    <script src="assets/js/gsap/gsap.js"></script>
    <script src="assets/js/gsap/ScrollTrigger.js"></script>
    <script src="assets/js/gsap/SplitText.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/timePicker.js"></script>




    <!-- template js -->
    <script src="assets/js/script.js"></script>

</body>

</html>