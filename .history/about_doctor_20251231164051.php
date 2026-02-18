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


</head>

<body class="custom-cursor">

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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
            line-height: 1.6;
        } */

        /* Header Section */
        .page-header {
            background: linear-gradient(135deg, #018BD3 0%, #062368 100%);
            /* padding: 120px 20px 80px; */
            /* text-align: center; */
            position: relative;
            overflow: hidden;
        }

        /* .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(114, 183, 41, 0.1);
            border-radius: 50%;
        } */

        /* .page-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(241, 141, 1, 0.1);
            border-radius: 50%;
        } */

        .page-header h1 {
            color: white;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .page-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 20px;
            position: relative;
            z-index: 1;
        }

        /* Main Container */
        /* .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        } */

        /* Doctor Profile Section */
        .doctor-profile {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin: -60px auto 80px;
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .doctor-image {
            position: relative;
        }

        .doctor-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(1, 139, 211, 0.2);
        }

        .experience-badge {
            position: absolute;
            bottom: -20px;
            right: 20px;
            background: linear-gradient(135deg, #72B729, #5a9321);
            color: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(114, 183, 41, 0.3);
        }

        .experience-badge h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .experience-badge p {
            font-size: 14px;
            opacity: 0.95;
        }

        .doctor-info h2 {
            color: #062368;
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .doctor-info .specialization {
            color: #018BD3;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
            display: inline-block;
            padding: 8px 20px;
            background: rgba(1, 139, 211, 0.1);
            border-radius: 25px;
        }

        .education-section {
            margin: 30px 0;
            padding: 25px;
            background: linear-gradient(135deg, rgba(114, 183, 41, 0.05), rgba(1, 139, 211, 0.05));
            border-radius: 15px;
            border-left: 4px solid #72B729;
        }

        .education-section h3 {
            color: #062368;
            font-size: 22px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .education-section h3::before {
            content: '🎓';
            font-size: 24px;
        }

        .education-item {
            margin: 10px 0;
            padding-left: 20px;
            color: #555;
            font-size: 16px;
        }

        .education-item strong {
            color: #062368;
        }

        /* Specialization Cards */
        .specialization-section {
            margin: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            color: #062368;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #666;
            font-size: 18px;
        }

        .specialization-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .specialization-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-top: 4px solid #72B729;
        }

        .specialization-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .specialization-card:nth-child(2) {
            border-top-color: #018BD3;
        }

        .specialization-card:nth-child(3) {
            border-top-color: #F18D01;
        }

        .specialization-card:nth-child(4) {
            border-top-color: #062368;
        }

        .specialization-card:nth-child(5) {
            border-top-color: #72B729;
        }

        .specialization-card:nth-child(6) {
            border-top-color: #018BD3;
        }

        .spec-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .specialization-card h3 {
            color: #062368;
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .specialization-card p {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
        }

        /* Experience Timeline */
        .experience-section {
            /* margin: 20px 0; */
            background: linear-gradient(135deg, rgba(1, 139, 211, 0.03), rgba(114, 183, 41, 0.03));
            padding: 80px 20px;
            border-radius: 30px;
        }

        .timeline {
            position: relative;
            padding-left: 40px;
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, #72B729, #018BD3, #F18D01);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 40px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateX(10px);
            box-shadow: 0 8px 30px rgba(1, 139, 211, 0.15);
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -50px;
            top: 35px;
            width: 20px;
            height: 20px;
            background: #72B729;
            border: 4px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(114, 183, 41, 0.2);
        }

        .timeline-item:nth-child(2)::before {
            background: #018BD3;
            box-shadow: 0 0 0 4px rgba(1, 139, 211, 0.2);
        }

        .timeline-item:nth-child(3)::before {
            background: #F18D01;
            box-shadow: 0 0 0 4px rgba(241, 141, 1, 0.2);
        }

        .timeline-item:nth-child(4)::before {
            background: #062368;
            box-shadow: 0 0 0 4px rgba(6, 35, 104, 0.2);
        }

        .timeline-item h4 {
            color: #062368;
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .timeline-item p {
            color: #018BD3;
            font-size: 16px;
            font-weight: 500;
        }

        /* Approach Section */
        .approach-section {
            margin: 80px 0;
        }

        .approach-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .approach-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .approach-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #72B729, #018BD3);
        }

        .approach-card:nth-child(2)::before {
            background: linear-gradient(90deg, #018BD3, #F18D01);
        }

        .approach-card:nth-child(3)::before {
            background: linear-gradient(90deg, #F18D01, #062368);
        }

        .approach-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .approach-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, rgba(114, 183, 41, 0.1), rgba(1, 139, 211, 0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
        }

        .approach-card h3 {
            color: #062368;
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .approach-card p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            text-align: center;
            padding: 80px 40px;
            background: linear-gradient(135deg, #062368 0%, #018BD3 100%);
            border-radius: 30px;
            margin: 80px auto;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(114, 183, 41, 0.15);
            border-radius: 50%;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -20%;
            width: 400px;
            height: 400px;
            background: rgba(241, 141, 1, 0.15);
            border-radius: 50%;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-section h2 {
            color: white;
            font-size: 42px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .cta-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            margin-bottom: 35px;
        }

        .btn-primary {
            display: inline-block;
            padding: 18px 45px;
            background: linear-gradient(135deg, #72B729, #5a9321);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(114, 183, 41, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(114, 183, 41, 0.5);
        }

        /* Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 60px 0;
        }

        .info-card {
            background: linear-gradient(135deg, white, #f8f9fa);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #72B729;
            transition: all 0.3s ease;
        }

        .info-card:nth-child(2) {
            border-left-color: #018BD3;
        }

        .info-card:nth-child(3) {
            border-left-color: #F18D01;
        }

        .info-card:nth-child(4) {
            border-left-color: #062368;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .info-card-icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .info-card h4 {
            color: #062368;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .info-card p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .doctor-profile {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 40px 30px;
                margin-top: -40px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .section-title h2 {
                font-size: 29px;
            }

            .timeline {
                padding-left: 30px;
            }

            .timeline-item::before {
                left: -40px;
            }

            .experience-badge {
                position: static;
                margin-top: 20px;
                display: inline-block;
            }

            .cta-section {
                padding: 60px 30px;
            }

            .cta-section h2 {
                font-size: 32px;
            }
        }
    </style>




    <div class="page-wrapper">

        <?php include 'nav.php'; ?>

        <div style=" background: #f8f9fa;">
            <!--Page Header Start-->
            <section class="page-header">
                <div class="page-header__bg" style="background-image: url(img/section_img_2.png);">
                </div>
                <div class="container">
                    <div class="page-header__inner">
                        <h3>About Doctor</h3>

                    </div>
                </div>
            </section>
            <!--Page Header End-->


            <!--Why Choose One Start -->
            <section class="why-choose-one" style="padding: 0px;">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 order-2 order-md-1">
                            <div class="why-choose-one__left">
                                <div class="section-title-two text-left sec-title-animation animation-style2">
                                    <h3 class="section-title-two__title title-animation mb-2" style="font-family: 'Bree Serif', serif; letter-spacing: 2px;">
                                        Dr. Sudhir Jadav
                                    </h3>
                                    <div class="doctor-info">
                                        <div class="specialization">MD Pediatric</div>
                                        <div class="specialization">Neonatal and Child Specialist</div>
                                    </div>
                                </div>

                                <div class="doctor-info">
                                    <p style="color: #555; font-size: 17px; line-height: 1.8; margin-top: 25px;">
                                        Dedicated to providing comprehensive pediatric healthcare with compassion and expertise.
                                        Specialized in treating children from newborns to adolescents, ensuring the best possible
                                        care for your child's health, growth, and development.
                                    </p>

                                    <!-- Removed repeated sentence for clarity -->

                                    <div class="education-section">
                                        <h3>Educational Qualifications</h3>
                                        <div class="education-item">
                                            <strong>MBBS</strong> – BJ Medical College, Ahmedabad
                                        </div>
                                        <div class="education-item">
                                            <strong>MD Pediatrics</strong> – NHL Medical College, Ahmedabad
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-xl-6 order-1 order-md-2 mb-5">
                            <div class="why-choose-one__right wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">
                                <div class="why-choose-one__img">
                                    <img src="img/doctor.png" alt="">
                                    <div class="why-choose-one__img-shape-1">
                                        <img src="assets/images/shapes/why-choose-one-img-shape-1.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
            <!--Why Choose One End -->


            <!-- Experience Timeline -->
            <div class="experience-section">
                <div class="section-title">
                    <h2 style="font-family: 'Bree Serif', serif; letter-spacing: 2px;">Professional Journey</h2>
                    <p>Over a Decade of Excellence in Pediatric Healthcare</p>
                </div>

                <div class="timeline">
                    <div class="timeline-item">
                        <h4>Senior Pediatric Consultant</h4>
                        <p>3 Years – Various Leading Hospitals, Ahmedabad</p>
                    </div>

                    <div class="timeline-item">
                        <h4>Pediatric Specialist</h4>
                        <p>2 Years – Om Hospital, Babra, Amreli</p>
                    </div>

                    <div class="timeline-item">
                        <h4>Consultant Pediatrician</h4>
                        <p>1 Year – Sadvichar Hospital, Bhavnagar</p>
                    </div>

                    <div class="timeline-item">
                        <h4>Pediatric Doctor</h4>
                        <p>6 Years – Pulse+ Hospital, Bhavnagar</p>
                    </div>
                </div>
            </div>





            <!--Why Choose Three -->

            <section class="why-choose-three">
                <!-- Video Background -->
                <div class="why-choose-three__bg" style="background-image: url('gallery_new/gallery_6.jpeg'); background-size: cover; background-repeat: no-repeat;">
                  
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-8">
                            <div class="why-choose-three__left">

                                <div class="section-title-three text-left sec-title-animation animation-style2">
                                    <h3 class="section-title-three__title title-animation"
                                        style="font-family: 'Bree Serif', serif; letter-spacing: 2px;">
                                        Why Choose Us
                                    </h3>
                                </div>

                                <p class="why-choose-three__text">
                                    At Shivaay Children Hospital, Bhavnagar, Dr. Sudhir Jadav provides expert pediatric care with
                                    advanced newborn services, NICU support, child surgery, and emergency treatment. Your child’s
                                    health, comfort, and future are always our top priority.
                                </p>

                                <ul class="list-unstyled why-choose-three__point">

                                    <li>
                                        <div class="why-choose-three__point-icon">
                                            <span><i class="fas fa-user-doctor"></i></span>
                                        </div>
                                        <div class="why-choose-three__point-content">
                                            <h4 class="why-choose-three__point-title">Expert Pediatrician</h4>
                                            <p class="why-choose-three__point-text">
                                                NICU, PICU, and child OPD services are overseen by Dr. Sudhir Jadav, ensuring
                                                professional, gentle, and compassionate care for every child.
                                            </p>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="why-choose-three__point-icon">
                                            <span><i class="fas fa-shield-halved"></i></span>
                                        </div>
                                        <div class="why-choose-three__point-content">
                                            <h4 class="why-choose-three__point-title">Trusted & Reliable</h4>
                                            <p class="why-choose-three__point-text">
                                                Recognized as one of the most trusted child hospitals in Bhavnagar, we provide
                                                reliable, safe, and 24×7 pediatric support for your peace of mind.
                                            </p>
                                        </div>
                                    </li>

                                    <li>
                                        <div class="why-choose-three__point-icon">
                                            <span><i class="fas fa-hospital"></i></span>
                                        </div>
                                        <div class="why-choose-three__point-content">
                                            <h4 class="why-choose-three__point-title">Comprehensive Care</h4>
                                            <p class="why-choose-three__point-text">
                                                From advanced newborn care and child surgery to emergency pediatric treatment,
                                                we ensure complete and compassionate care focused on your child’s long-term health.
                                            </p>
                                        </div>
                                    </li>

                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <!--Why Choose Three End -->

            <!-- Info Cards -->
            <div class="info-cards p-4">
                <div class="info-card">
                    <div class="info-card-icon">🏥</div>
                    <h4>Multi-Hospital Experience</h4>
                    <p>Experience across leading hospitals in Gujarat, including Ahmedabad, Amreli, and Bhavnagar.</p>
                </div>

                <div class="info-card">
                    <div class="info-card-icon">👶</div>
                    <h4>Child-Centric Care</h4>
                    <p>Specialized in healthcare from newborns to adolescents, with a gentle and compassionate approach.</p>
                </div>

                <div class="info-card">
                    <div class="info-card-icon">🎓</div>
                    <h4>Premier Education</h4>
                    <p>Trained at top medical institutions, including BJ Medical College and NHL Medical College.</p>
                </div>

                <div class="info-card">
                    <div class="info-card-icon">⚕️</div>
                    <h4>Comprehensive Treatment</h4>
                    <p>Providing complete pediatric care—from preventive services to management of complex conditions.</p>
                </div>
            </div>


            <!-- Specialization Section -->
            <div class="specialization-section p-4">
                <div class="section-title">
                    <h2 style="font-family: 'Bree Serif', serif; letter-spacing: 2px;">Areas of Expertise</h2>
                    <p>Comprehensive Pediatric Services for Your Child's Health</p>
                </div>

                <div class="specialization-grid">

                    <div class="specialization-card">
                        <div class="spec-icon">🩺</div>
                        <h3>General Pediatrics</h3>
                        <p>Routine check-ups, vaccinations, growth monitoring, and developmental assessments for children of all ages.</p>
                    </div>

                    <div class="specialization-card">
                        <div class="spec-icon">👶</div>
                        <h3>Newborn Care</h3>
                        <p>Specialized care for newborns, including feeding guidance, jaundice management, and neonatal health monitoring.</p>
                    </div>

                    <div class="specialization-card">
                        <div class="spec-icon">🤒</div>
                        <h3>Infectious Diseases</h3>
                        <p>Treatment of common childhood infections, fever management, and preventive care for overall well-being.</p>
                    </div>

                    <div class="specialization-card">
                        <div class="spec-icon">🌬️</div>
                        <h3>Respiratory Care</h3>
                        <p>Management of asthma, bronchitis, pneumonia, and various respiratory conditions in children.</p>
                    </div>

                    <div class="specialization-card">
                        <div class="spec-icon">🍼</div>
                        <h3>Nutrition & Growth</h3>
                        <p>Nutritional counseling, growth assessment, and management of feeding difficulties for healthy development.</p>
                    </div>

                    <div class="specialization-card">
                        <div class="spec-icon">💉</div>
                        <h3>Immunization</h3>
                        <p>Complete vaccination programs following national and international immunization guidelines.</p>
                    </div>

                </div>
            </div>




            <!-- Approach Section -->
            <div class="approach-section p-4">
                <div class="section-title">
                    <h2 style="font-family: 'Bree Serif', serif; letter-spacing: 2px;">Our Care Philosophy</h2>
                    <p>Building Trust Through Compassionate Healthcare</p>
                </div>

                <div class="approach-grid">

                    <div class="approach-card">
                        <div class="approach-icon">❤️</div>
                        <h3>Patient-Centered Care</h3>
                        <p>Every child is unique. We provide personalized treatment plans tailored to your child's specific needs and family circumstances.</p>
                    </div>

                    <div class="approach-card">
                        <div class="approach-icon">👪</div>
                        <h3>Family Involvement</h3>
                        <p>We believe parents are partners in care. Clear communication and parental guidance are essential parts of our treatment approach.</p>
                    </div>

                    <div class="approach-card">
                        <div class="approach-icon">🌟</div>
                        <h3>Evidence-Based Medicine</h3>
                        <p>We use the latest medical research and proven treatment protocols to ensure the best outcomes for your child's health.</p>
                    </div>

                </div>
            </div>

            <br>
            <br>
            <br>


        </div>

    </div>



    

    <!-- <div style="height: 80px;"></div> -->






    <?php include 'footer.php'; ?>

    </div>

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