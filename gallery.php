<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.themehealer.com/careon/services.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 05:58:08 GMT -->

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
                    <h3>Gallery</h3>

                </div>
            </div>
        </section>
        <!--Page Header End-->

        <br>
        <br>
        <br>
        <br>

        <style>
            .gallery-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 30px;
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 24px;
            }

            .gallery-item {
                position: relative;
                overflow: hidden;
                border-radius: 12px;
                cursor: pointer;
                background: white;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 2px 8px rgba(46, 52, 76, 0.08);
            }

            .gallery-item:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 24px rgba(46, 52, 76, 0.15);
            }

            .gallery-item img {
                width: 100%;
                height: 450px;
                object-fit: fill;
                display: block;
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .gallery-item:hover img {
                transform: scale(1.08);
            }

            .gallery-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(180deg, rgba(46, 52, 76, 0) 0%, rgba(46, 52, 76, 0.7) 100%);
                opacity: 0;
                transition: opacity 0.4s ease;
                display: flex;
                align-items: flex-end;
                padding: 20px;
            }

            .gallery-item:hover .gallery-overlay {
                opacity: 1;
            }

            .view-icon {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) scale(0);
                width: 60px;
                height: 60px;
                background: #F18D01;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 8px 16px rgba(241, 141, 1, 0.3);
            }

            .gallery-item:hover .view-icon {
                transform: translate(-50%, -50%) scale(1);
            }

            .view-icon svg {
                width: 28px;
                height: 28px;
                stroke: white;
                stroke-width: 2;
                fill: none;
            }

            /* Lightbox */
            .lightbox {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(46, 52, 76, 0.97);
                z-index: 10000000;
                backdrop-filter: blur(8px);
            }

            .lightbox.active {
                display: block;
                animation: fadeIn 0.3s ease;
            }

            .lightbox-inner {
                position: relative;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .lightbox-content {
                position: relative;
                max-width: 90%;
                max-height: 85vh;
                animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .lightbox-content img {
                max-width: 100%;
                max-height: 85vh;
                object-fit: contain;
                border-radius: 8px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            }

            .lightbox-close {
                position: absolute;
                top: 30px;
                right: 30px;
                width: 48px;
                height: 48px;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                z-index: 1001;
            }

            .lightbox-close:hover {
                background: #F18D01;
                border-color: #F18D01;
                transform: rotate(90deg);
            }

            .lightbox-close::before,
            .lightbox-close::after {
                content: '';
                position: absolute;
                width: 20px;
                height: 2px;
                background: white;
            }

            .lightbox-close::before {
                transform: rotate(45deg);
            }

            .lightbox-close::after {
                transform: rotate(-45deg);
            }

            .lightbox-nav {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                width: 48px;
                height: 48px;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                z-index: 1001;
            }

            .lightbox-nav:hover {
                background: #F18D01;
                border-color: #F18D01;
                transform: translateY(-50%) scale(1.1);
            }

            .lightbox-nav svg {
                width: 24px;
                height: 24px;
                stroke: white;
                stroke-width: 2;
                fill: none;
            }

            .lightbox-prev {
                left: 30px;
            }

            .lightbox-next {
                right: 30px;
            }

            .image-counter {
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 12px 24px;
                border-radius: 50px;
                color: white;
                font-size: 0.95em;
                font-weight: 500;
                letter-spacing: 0.5px;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @keyframes scaleIn {
                from {
                    opacity: 0;
                    transform: scale(0.9);
                }

                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @media (max-width: 768px) {




                .gallery-container {
                    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                    gap: 16px;
                    padding: 0 20px;
                }

                .gallery-item img {
                    height: 400px;
                }

                .lightbox-close,
                .lightbox-nav {
                    width: 40px;
                    height: 40px;
                }

                .lightbox-close {
                    top: 20px;
                    right: 20px;
                }

                .lightbox-prev {
                    left: 20px;
                }

                .lightbox-next {
                    right: 20px;
                }

                .image-counter {
                    bottom: 20px;
                    padding: 10px 20px;
                    font-size: 0.85em;
                }
            }

            @media (max-width: 480px) {
                .gallery-container {
                    grid-template-columns: 1fr;
                }
            }
        </style>


        <div class="gallery-container">
            <div class="gallery-item" data-index="0">
                <img src="gallery_new/event_1_1080.png" alt="Event 1">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-index="1">
                <img src="gallery_new/event_3_1080.png" alt="Event 3">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="2">
                <img src="gallery/event_4.webp" alt="Event 4">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="3">
                <img src="gallery_new/event_5_1080.png" alt="Event 5">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="4">
                <img src="gallery_new/event_6_1080.png" alt="Event 6">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="5">
                <img src="gallery_new/event_7_1080.png" alt="Event 7">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="6">
                <img src="gallery_new/event_8_1080.png" alt="Event 8">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-index="7">
                <img src="gallery_new/event_10_1080.png" alt="Event 10">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="8">
                <img src="gallery_new/event_11_1080.png" alt="Event 11">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="9">
                <img src="gallery_new/event_12_1080.png" alt="Event 12">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="10">
                <img src="gallery/event_13.webp" alt="Event 13">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="11">
                <img src="gallery_new/event_14_1080.png" alt="Event 14">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="12">
                <img src="gallery_new/event_15_1080.png" alt="Event 15">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="13">
                <img src="gallery_new/event_16_1080.png" alt="Event 16">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="14">
                <img src="gallery_new/event_17_1080.png" alt="Event 17">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="15">
                <img src="gallery_new/event_18_1080.png" alt="Event 18">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="16">
                <img src="gallery_new/event_19_1080.png" alt="Event 19">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="17">
                <img src="gallery_new/event_20_1080.png" alt="Event 20">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="18">
                <img src="gallery_new/event_21_1080.png" alt="Event 21">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="19">
                <img src="gallery_new/event_22_1080.png" alt="Event 22">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="20">
                <img src="gallery_new/event_23_1080.png" alt="Event 23">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-index="21">
                <img src="gallery_new/event_25_1080.png" alt="Event 25">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="22">
                <img src="gallery_new/event_26_1080.png" alt="Event 26">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="23">
                <img src="gallery_new/event_27_1080.png" alt="Event 27">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="24">
                <img src="gallery_new/gallery_1.jpeg" style="object-fit: cover;" alt="Event 28">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="25">
                <img src="gallery_new/gallery_2.jpeg" style="object-fit: cover;" alt="Event 29">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="26">
                <img src="gallery_new/gallery_3.jpeg" style="object-fit: cover;" alt="Event 30">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="27">
                <img src="gallery_new/gallery_4.jpeg" style="object-fit: cover;" alt="Event 31">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="28">
                <img src="gallery_new/gallery_5.jpeg" style="object-fit: cover;" alt="Event 31">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="gallery-item" data-index="29">
                <img src="gallery_new/gallery_6.jpeg" style="object-fit: cover;" alt="Event 32">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-index="30">
                <img src="gallery_new/gallery_7.jpeg" style="object-fit: cover;" alt="Event 33">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="gallery-item" data-index="31">
                <img src="gallery_new/gallery_8.png" style="object-fit: cover;" alt="Event 34">
                <div class="gallery-overlay">
                    <div class="view-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- Lightbox -->
        <div class="lightbox" id="lightbox">
            <div class="lightbox-inner">
                <div class="lightbox-close" id="close"></div>
                <div class="lightbox-nav lightbox-prev" id="prev">
                    <svg viewBox="0 0 24 24">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </div>
                <div class="lightbox-nav lightbox-next" id="next">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </div>
                <div class="lightbox-content">
                    <img id="lightbox-img" src="" alt="">
                </div>
                <div class="image-counter" id="counter">1 / 24</div>
            </div>
        </div>

        <script>
            const galleryItems = document.querySelectorAll('.gallery-item');
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const closeBtn = document.getElementById('close');
            const prevBtn = document.getElementById('prev');
            const nextBtn = document.getElementById('next');
            const counter = document.getElementById('counter');

            let currentIndex = 0;
            const totalImages = galleryItems.length;

            galleryItems.forEach(item => {
                item.addEventListener('click', () => {
                    currentIndex = parseInt(item.dataset.index);
                    openLightbox();
                });
            });

            function openLightbox() {
                const imgSrc = galleryItems[currentIndex].querySelector('img').src;
                lightboxImg.src = imgSrc;
                lightbox.classList.add('active');
                updateCounter();
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            function showNext() {
                currentIndex = (currentIndex + 1) % totalImages;
                openLightbox();
            }

            function showPrev() {
                currentIndex = (currentIndex - 1 + totalImages) % totalImages;
                openLightbox();
            }

            function updateCounter() {
                counter.textContent = `${currentIndex + 1} / ${totalImages}`;
            }

            closeBtn.addEventListener('click', closeLightbox);
            nextBtn.addEventListener('click', showNext);
            prevBtn.addEventListener('click', showPrev);

            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target.classList.contains('lightbox-inner')) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (!lightbox.classList.contains('active')) return;

                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowRight') showNext();
                if (e.key === 'ArrowLeft') showPrev();
            });
        </script>






        <br>
        <br>
        <br>
        <br>








        <!--Site Footer Start-->
        <?php include 'footer.php'; ?>
        <!--Site Footer End-->




    </div><!-- /.page-wrapper -->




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


<!-- Mirrored from html.themehealer.com/careon/services.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 05:58:08 GMT -->

</html>