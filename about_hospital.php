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

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* background: linear-gradient(135deg, #f8f9ff 0%, #e8f5ff 100%); */
            overflow-x: hidden;
        }

        .hero {
            background: linear-gradient(135deg, #018BD3 0%, #062368 100%);
            padding: 100px 20px 120px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(114, 183, 41, 0.15);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 500px;
            height: 500px;
            background: rgba(241, 141, 1, 0.15);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(5deg);
            }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif !important;
            font-size: 3.8em;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-subtitle {
            font-size: 1.5em;
            opacity: 0.95;
            animation: fadeInUp 1s ease 0.2s both;
            margin-bottom: 30px;
        }

        .hero-tagline {
            font-size: 1.1em;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
            animation: fadeInUp 1s ease 0.4s both;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            opacity: 0.7;
        }

        .shape.star {
            width: 35px;
            height: 35px;
            background: #F18D01;
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
            animation: twinkle 3s ease-in-out infinite;
        }

        .shape.circle {
            width: 45px;
            height: 45px;
            background: #72B729;
            border-radius: 50%;
            animation: bounce 4s ease-in-out infinite;
        }

        .shape.heart {
            width: 35px;
            height: 35px;
            background: #F18D01;
            transform: rotate(-45deg);
            animation: pulse 2s ease-in-out infinite;
        }

        .shape.heart::before,
        .shape.heart::after {
            content: '';
            position: absolute;
            width: 35px;
            height: 35px;
            background: #F18D01;
            border-radius: 50%;
        }

        .shape.heart::before {
            top: -17px;
            left: 0;
        }

        .shape.heart::after {
            top: 0;
            left: 17px;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0.7;
                transform: scale(1) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.3) rotate(180deg);
            }
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-25px);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: rotate(-45deg) scale(1);
            }

            50% {
                transform: rotate(-45deg) scale(1.15);
            }
        }

        .about-intro {
            padding: 80px 20px;
            background: white;
        }





        @keyframes imageFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .intro-content h2 {
            font-family: 'Playfair Display', serif !important;
            font-size: 2.5em;
            color: #062368;
            margin-bottom: 25px;
        }

        .intro-content p {
            color: #555;
            line-height: 1.9;
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        .highlight {
            color: #018BD3;
            font-weight: 600;
        }

        .section-title {
            font-family: 'Playfair Display', serif !important;
            text-align: center;
            font-size: 2.8em;
            color: #062368;
            margin-bottom: 60px;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, #72B729, #018BD3, #F18D01);
            border-radius: 3px;
        }

        .services {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #fff5e8 100%);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
        }

        .service-card {
            background: white;
            border-radius: 25px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #72B729, #018BD3);
        }

        .service-card:nth-child(2)::before {
            background: linear-gradient(90deg, #018BD3, #F18D01);
        }

        .service-card:nth-child(3)::before {
            background: linear-gradient(90deg, #F18D01, #062368);
        }

        .service-card:nth-child(4)::before {
            background: linear-gradient(90deg, #062368, #72B729);
        }

        .service-card:nth-child(5)::before {
            background: linear-gradient(90deg, #72B729, #F18D01);
        }

        .service-card:nth-child(6)::before {
            background: linear-gradient(90deg, #018BD3, #062368);
        }

        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            transition: all 0.4s ease;
        }

        .service-card:nth-child(1) .service-icon {
            background: linear-gradient(135deg, #72B729, #5a9421);
        }

        .service-card:nth-child(2) .service-icon {
            background: linear-gradient(135deg, #018BD3, #0170a8);
        }

        .service-card:nth-child(3) .service-icon {
            background: linear-gradient(135deg, #F18D01, #c97201);
        }

        .service-card:nth-child(4) .service-icon {
            background: linear-gradient(135deg, #062368, #041a4d);
        }

        .service-card:nth-child(5) .service-icon {
            background: linear-gradient(135deg, #72B729, #F18D01);
        }

        .service-card:nth-child(6) .service-icon {
            background: linear-gradient(135deg, #018BD3, #062368);
        }

        .service-card:hover .service-icon {
            transform: rotateY(360deg);
        }

        .service-card h3 {
            /* font-family: 'Playfair Display', serif !important; */
            font-size: 1.6em;
            color: #062368;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #666;
            line-height: 1.7;
            font-size: 1.05em;
        }

        .facilities {
            padding: 80px 20px;
            background: white;
        }

        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
        }

        .facility-item {
            background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
            padding: 35px;
            border-radius: 20px;
            border-left: 5px solid #018BD3;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .facility-item:nth-child(2) {
            border-left-color: #72B729;
        }

        .facility-item:nth-child(3) {
            border-left-color: #F18D01;
        }

        .facility-item:nth-child(4) {
            border-left-color: #062368;
        }

        .facility-item:hover {
            transform: translateX(10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .facility-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .facility-icon {
            font-size: 2.5em;
        }

        .facility-item h3 {
            font-size: 1.5em;
            color: #062368;
        }

        .facility-item p {
            color: #666;
            line-height: 1.7;
            padding-left: 65px;
        }

        .why-choose {
            padding: 80px 20px;
            background: linear-gradient(135deg, #062368 0%, #018BD3 100%);
            position: relative;
            overflow: hidden;
        }

        .why-choose::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(114, 183, 41, 0.15) 0%, transparent 70%);
            animation: rotate 25s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .why-choose .section-title {
            font-family: 'Playfair Display', serif !important;
            color: white;
        }

        .why-choose .section-title::after {
            background: linear-gradient(90deg, #72B729, #F18D01);
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 1;
        }

        .why-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .why-card:hover {
            background: white;
            transform: translateY(-8px);
        }

        .why-card .icon {
            font-size: 3.5em;
            margin-bottom: 20px;
        }

        .why-card h4 {
            font-size: 1.4em;
            color: #062368;
            margin-bottom: 12px;
        }

        .why-card p {
            color: #555;
            line-height: 1.6;
            font-size: 1.05em;
        }



        .btn {
            padding: 18px 45px;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: white;
            color: #72B729;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #72B729;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5em;
            }

            .hero-subtitle {
                font-size: 1.2em;
            }

            .intro-grid {
                grid-template-columns: 1fr;
            }



            .facilities-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2em;
            }



            .btn {
                width: 80%;
            }
        }
    </style>


</head>

<body class="custom-cursor">

    <div class="page-wrapper">

        <?php include 'nav.php'; ?>
        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(img/section_img_2.png);">
            </div>
            <div class="container">
                <div class="page-header__inner">
                    <h3>About Hospital</h3>

                </div>
            </div>
        </section>
        <!--Page Header End-->
        <!-- 
        <div class="hero">
            <div class="floating-shapes">
                <div class="shape star" style="top: 12%; left: 8%;"></div>
                <div class="shape circle" style="top: 20%; right: 12%;"></div>
                <div class="shape heart" style="bottom: 25%; left: 15%;"></div>
                <div class="shape star" style="top: 55%; right: 20%;"></div>
                <div class="shape circle" style="bottom: 35%; right: 8%;"></div>
                <div class="shape star" style="top: 70%; left: 25%;"></div>
                <div class="shape heart" style="top: 35%; right: 35%;"></div>
            </div>
            <div class="container">
                <div class="hero-content">
                    <h1>Shivaay Children Hospital</h1>
                    <p class="hero-subtitle">Where Little Smiles Meet World-Class Care 🌟</p>
                    <p class="hero-tagline">Gujarat's premier pediatric healthcare destination dedicated to nurturing healthy, happy childhoods with compassion and cutting-edge medical excellence.</p>
                </div>
            </div>
        </div> -->

        <style>
            /* Modern About Intro Section */
            .modern-intro {
                padding: 100px 20px;
                background: #eef7ff;
                position: relative;
                overflow: hidden;
            }

            /* Image Styling */
            .intro-image-wrapper {
                text-align: center;
            }

            .intro-image-container {
                position: relative;
                display: inline-block;
            }

            .intro-img {
                width: 100%;
                max-width: 100%;
                /* height: 435px; */
                /* border-radius: 25px; */
                /* box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15); */
                animation: imageFloat 6s ease-in-out infinite;
            }

            /* Floating soft bubbles */
            .floating-bubble {
                position: absolute;
                border-radius: 50%;
                background: rgba(1, 139, 211, 0.15);
                animation: bubbleFloat 8s infinite ease-in-out;
            }

            .bubble1 {
                width: 90px;
                height: 90px;
                top: -40px;
                left: -30px;
                animation-duration: 6s;
                background: rgba(114, 183, 41, 0.18);
            }

            .bubble2 {
                width: 60px;
                height: 60px;
                bottom: -30px;
                right: -15px;
                animation-duration: 7s;
                background: rgba(241, 141, 1, 0.18);
            }

            .bubble3 {
                width: 45px;
                height: 45px;
                top: 40%;
                right: -20px;
                animation-duration: 9s;
            }

            /* Text Area */
            .intro-text-wrapper {
                padding-left: 40px;
            }

            .intro-title {
                font-size: 2.8em;
                font-family: 'Bree Serif', serif !important;
                letter-spacing: 2px;
                color: #062368;
                margin-bottom: 20px;
                font-weight: 700;
                position: relative;
            }

            .intro-title::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 0;
                width: 120px;
                height: 4px;
                border-radius: 2px;
                background: linear-gradient(90deg, #018BD3, #72B729, #F18D01);
            }

            .intro-content p {
                font-size: 1.15em;
                line-height: 1.8;
                color: #444;
                margin-bottom: 18px;
            }

            .highlight {
                color: #018BD3;
                font-weight: 600;
            }

            /* Soft Animation */
            @keyframes imageFloat {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-12px);
                }
            }

            @keyframes bubbleFloat {
                0% {
                    transform: translateY(0) scale(1);
                    opacity: 0.7;
                }

                50% {
                    transform: translateY(-25px) scale(1.1);
                    opacity: 1;
                }

                100% {
                    transform: translateY(0) scale(1);
                    opacity: 0.7;
                }
            }

            .fade-up {
                opacity: 0;
                transform: translateY(35px);
                animation: fadeUp 1s ease forwards;
            }

            @keyframes fadeUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Responsive */
            @media(max-width: 768px) {
                .intro-text-wrapper {
                    padding-left: 0;
                    margin-top: 40px;
                }

                .intro-title {
                    font-size: 2em !important;
                    text-align: center;
                }

                .intro-title::after {
                    left: 50%;
                    transform: translateX(-50%);
                }

                .intro-content p {
                    text-align: center;
                }

                .mob_img_about {
                    height: 300px !important;
                }
            }
        </style>

        <div style="background: linear-gradient(135deg, #f8f9ff 0%, #e8f5ff 100%);">

            <div class="about-intro modern-intro">
                <div class="container">
                    <div class="row intro-row align-items-center">

                        <div class="col-lg-6 intro-image-wrapper">
                            <div class="intro-image-container">
                                <img src="img/about_page_img.png" class="intro-img mob_img_about" alt="">
                            </div>
                        </div>

                        <div class="col-lg-6 intro-text-wrapper">
                            <div class="intro-content fade-up">
                                <h2 class="intro-title" style="font-family: 'Bree Serif', serif !important; letter-spacing: 2px;">Welcome to Shivaay Children Hospital</h2>
                                <p>At Shivaay Children Hospital, we understand that your child's health is your top priority. That’s why we've created a <span class="highlight">state-of-the-art pediatric facility</span> where medical excellence meets genuine care and compassion.</p>

                                <p>Our hospital is designed specifically for children, creating a <span class="highlight">warm, friendly environment</span> that helps young patients feel comfortable and safe.</p>

                                <p>We combine <span class="highlight">advanced medical technology</span> with a team of experienced pediatric specialists dedicated to your child’s well-being.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="services">
                <div class="container">
                    <h2 class="section-title" style="font-weight: bold; letter-spacing: 2px; font-family: 'Bree Serif', serif !important;">Our Specialized Services</h2>
                    <div class="services-grid">
                        <div class="service-card">
                            <div class="service-icon">👶</div>
                            <h3>Neonatal Care</h3>
                            <p>Advanced NICU facilities with 24/7 monitoring for premature babies and newborns requiring special attention.</p>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">🩺</div>
                            <h3>General Pediatrics</h3>
                            <p>Comprehensive healthcare for children from infancy through adolescence, including preventive care and vaccinations.</p>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">🔬</div>
                            <h3>Pediatric Surgery</h3>
                            <p>Minimally invasive surgical procedures performed by expert pediatric surgeons with advanced equipment.</p>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">🌬️</div>
                            <h3>Respiratory Care</h3>
                            <p>Specialized treatment for asthma, allergies, and respiratory conditions affecting children.</p>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">🧠</div>
                            <h3>Child Development</h3>
                            <p>Comprehensive developmental assessments and therapies for children with special needs.</p>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">🚑</div>
                            <h3>Emergency Care</h3>
                            <p>Round-the-clock pediatric emergency services with a rapid response team and advanced life support.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="facilities">
                <div class="container">
                    <h2 class="section-title" style="font-weight: bold; letter-spacing: 2px; font-family: 'Bree Serif', serif !important;">World-Class Facilities</h2>
                    <div class="facilities-grid">
                        <div class="facility-item">
                            <div class="facility-header">
                                <span class="facility-icon">🏥</span>
                                <h3>Modern Infrastructure</h3>
                            </div>
                            <p>Child-friendly hospital design with spacious rooms, play areas, and comfortable facilities that reduce stress and anxiety for young patients.</p>
                        </div>
                        <div class="facility-item">
                            <div class="facility-header">
                                <span class="facility-icon">🔬</span>
                                <h3>Advanced Diagnostics</h3>
                            </div>
                            <p>State-of-the-art diagnostic equipment including digital X-ray, ultrasound, and a fully equipped laboratory for quick and accurate results.</p>
                        </div>
                        <div class="facility-item">
                            <div class="facility-header">
                                <span class="facility-icon">🛏️</span>
                                <h3>Comfortable Rooms</h3>
                            </div>
                            <p>Well-appointed private and shared rooms with facilities for parents to stay with their children during treatment and recovery.</p>
                        </div>
                        <div class="facility-item">
                            <div class="facility-header">
                                <span class="facility-icon">💊</span>
                                <h3>24/7 Pharmacy</h3>
                            </div>
                            <p>In-house pharmacy with round-the-clock availability of pediatric medications and specialized formulations.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="why-choose">
                <div class="container">
                    <h2 class="section-title" style="font-weight: bold; letter-spacing: 2px; font-family: 'Bree Serif', serif !important;">Why Choose Shivaay?</h2>
                    <div class="why-grid">
                        <div class="why-card">
                            <div class="icon">👨‍⚕️</div>
                            <h4>Expert Doctors</h4>
                            <p>Highly qualified and experienced pediatricians dedicated to your child's health.</p>
                        </div>
                        <div class="why-card">
                            <div class="icon">❤️</div>
                            <h4>Compassionate Care</h4>
                            <p>Every child is treated with love, patience, and individual attention.</p>
                        </div>
                        <div class="why-card">
                            <div class="icon">⚡</div>
                            <h4>Quick Response</h4>
                            <p>Emergency services and consultations available 24 hours a day.</p>
                        </div>
                        <div class="why-card">
                            <div class="icon">🛡️</div>
                            <h4>Safe Environment</h4>
                            <p>Strict hygiene protocols and child safety measures at all times.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>



        <script>
            // Smooth entrance animations
            const observerOptions = {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px'
            };

            const animateOnScroll = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 80);
                        animateOnScroll.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Animate all cards and sections
            document.querySelectorAll('.service-card, .facility-item, .why-card').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(40px)';
                el.style.transition = 'all 0.6s ease';
                animateOnScroll.observe(el);
            });

            // Dynamic floating shapes
            const hero = document.querySelector('.hero');
            const shapesContainer = document.querySelector('.floating-shapes');

            setInterval(() => {
                const shapes = ['star', 'circle', 'heart'];
                const randomShape = shapes[Math.floor(Math.random() * shapes.length)];
                const shape = document.createElement('div');
                shape.className = `shape ${randomShape}`;
                shape.style.top = Math.random() * 85 + '%';
                shape.style.left = Math.random() * 90 + '%';
                shape.style.opacity = '0';
                shapesContainer.appendChild(shape);

                setTimeout(() => {
                    shape.style.transition = 'opacity 0.6s';
                    shape.style.opacity = '0.7';
                }, 100);

                setTimeout(() => {
                    shape.style.opacity = '0';
                    setTimeout(() => shape.remove(), 600);
                }, 4500);
            }, 2500);

            // Parallax effect for hero
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const heroContent = document.querySelector('.hero-content');
                if (heroContent && scrolled < 500) {
                    heroContent.style.transform = `translateY(${scrolled * 0.5}px)`;
                    heroContent.style.opacity = 1 - (scrolled / 500);
                }
            });

            // Smooth scroll for buttons
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add hover sound effect simulation (visual feedback)
            document.querySelectorAll('.service-card, .why-card, .btn').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
                });
            });
        </script>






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