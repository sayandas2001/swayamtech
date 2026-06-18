<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwayamTech- Your Security & Networking Partner</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link href="<?= base_url('assets/user/css/style.css'); ?>" rel="stylesheet">

<style>
    /* ===== PAGE LOADER ===== */
        #page-loader {
            position: fixed;
            width: 100%;
            height: 100vh;
            background: #fff6ec;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        .loader-content {
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }
        
        .loader-logo {
            width: 120px;
            animation: pulse 1.5s infinite;
        }
        
        /*.loader-content p {*/
        /*    margin-top: 10px;*/
        /*    font-size: 16px;*/
        /*    color: #1f2937;*/
        /*    letter-spacing: 1px;*/
        /*}*/
        
        
        .loader-content .loader-brand {
            font-size: 38px;
            font-weight: 700;
            color: #ff8c00;
            letter-spacing: 0px;
            margin-bottom: 6px;
            animation: pulse 1.5s infinite;
        }

        
        .loader-text {
            font-size: 14px;
            color: #1f2937;
            letter-spacing: 2px;
        }

        /* CLIENT CARDS */
        .client-card {
            background: #111;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .client-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .client-logo {
            max-height: 60px;
            object-fit: contain;
        }

        .clients-wrapper {
            overflow-x: auto;          /* ✅ must be auto */
            overflow-y: hidden;
            scroll-behavior: smooth;
        }

        .clients-track {
            display: flex;
            gap: 20px;
            padding-bottom: 10px;
        }


        .client-card {
            min-width: 300px;
            background: #111;
            border-radius: 14px;
            flex-shrink: 0;
        }

        .clients-wrapper::-webkit-scrollbar {
            display: none;
        }
        .client-card:hover {
            transform: translateY(-6px);
        }

        .client-logo {
            max-height: 60px;
        }

        /* ARROW BUTTONS */
        .client-arrows {
            display: flex;
            gap: 10px;
        }

        .arrow-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #111;
            color: #fff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arrow-btn:hover {
            background: #0d6efd;
        }

        .clients-section {
            position: relative;
        }

        .clients-wrapper {
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            padding: 10px 0;
        }

        .clients-track {
            display: flex;
            gap: 20px;
            padding: 0 50px; /* space for arrows */
        }

        .client-card {
            min-width: 300px;
            background: #111;
            border-radius: 14px;
            flex-shrink: 0;
        }

        /* ARROWS */
        .arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #111;
            color: #fff;
            border: none;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arrow-left {
            left: -50px;
        }

        .arrow-right {
            /* right: 0; */
            right: -50px;
        }

        .arrow-btn:hover {
            background: #0d6efd;
        }

        /* Hide scrollbar */
        .clients-wrapper::-webkit-scrollbar {
            display: none;
        }

        /* SERVICE CARD – FINAL FIX */
        .service-card {
            position: relative;
            width: 260px;        /* 🔥 FIXED WIDTH */
            height: 160px;       /* 🔥 FIXED HEIGHT */
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            background: #000;
            flex-shrink: 0;
            border: 1px solid var(--lm-border-color);
        }

        /* Background Image */
        .service-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center; /* 🔥 CRITICAL */
            display: block;
            transition: transform 0.3s ease;
        }

        /* Overlay */
        .service-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(0,0,0,0.25),
                rgba(0,0,0,0.85)
            );
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        /*.navbar-nav .nav-link.active {*/
        /*    color: #FAB972 !important;*/
        /*    font-weight: 600;*/
        /*    border-bottom: 2px solid #fff;*/
        /*}*/
        
         .navbar-nav .nav-link.active {
            color: #FAB972 !important;   /* Bootstrap primary */
            font-weight: 600;
            border-bottom: 2px solid #fff;
        }
        
/* Animations */
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.05); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

#heroCarousel .carousel-item {
    height: 80vh;
    min-height: 350px;
    background: no-repeat center center scroll;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
}

/* #heroCarousel .carousel-item {
    height: 90vh;
    min-height: 600px;
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
    background-color: #000;
} */


</style>
</head>
<body>
    
<div id="page-loader">
    <!--<div class="loader-content">-->
    <!--    <img src="<?= base_url("assets/images/imgs.jpeg");?>" alt="SwayamTech Logo" class="loader-logo">-->
    <!--    <p>Loading...</p>-->
    <!--</div>-->
    
    <div class="loader-content">
        <p class="loader-brand">SWAYAMTECH</p>
        <!--<p class="loader-text">LOADING</p>-->
    </div>
</div>


    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url(); ?>"><img src="<?= base_url("assets/images/imgs.jpeg");?>" alt="swyam tech Logo" style="height: 55px; width: 200px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == '') ? 'active' : '' ?>" href="<?= base_url(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (uri_string() == 'about') ? 'active' : '' ?>" href="<?= base_url('about'); ?>">About Us</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="<?= base_url("#services");?>">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#contact'); ?>">Contact Us</a>
                    </li>
                    <!-- <li class="nav-item login-button">-->
                    <!--    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="fas fa-user"></i></a>-->
                    <!--</li> -->
                </ul>
            </div>
        </div>
    </nav>
    

    <!-- <div class="offcanvas offcanvas-end bg-dark" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header">
            <a class="navbar-brand" href="#"><img src="<?= base_url("assets/images/logo.png");?>" alt="swyam tech Logo" style="height: 55px; width: 200px;"></a>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="search-container mb-3">
                <a href="#" id="searchIcon"><i class="fas fa-search"></i></a>
                <form class="d-none" role="search" id="searchForm">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">Search</button>
                </form>
            </div>
            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutUsModal">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#servicesSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="servicesSubmenu">
                        Services <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="collapse" id="servicesSubmenu">
                        <ul class="list-unstyled ps-4">
                            <li><a class="nav-link" href="#services" data-bs-toggle="modal" data-bs-target="#cctvModal">CCTV Systems</a></li>
                            <li><a class="nav-link" href="#services" data-bs-toggle="modal" data-bs-target="#networkingModal">Networking</a></li>
                            <li><a class="nav-link" href="#services" data-bs-toggle="modal" data-bs-target="#fireAlarmModal">Fire Alarm System</a></li>
                            <li><a class="nav-link" href="#services" data-bs-toggle="modal" data-bs-target="#paSystemModal">PA System</a></li>
                            <li><a class="nav-link" href="#services" data-bs-toggle="modal" data-bs-target="#accessControlModal">Access Control</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contactSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="contactSubmenu">
                        Contact Us <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="collapse" id="contactSubmenu">
                        <ul class="list-unstyled ps-4">
                            <li><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#contactUsModal">Contact Us</a></li>
                            <hr class="mobile-hr">
                            <li><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#followUsModal">Follow Us</a></li>
                            <li><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#feedbackModal">Feedback</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item login-button">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="fas fa-user"></i> Login</a>
                </li>
            </ul>
            <div class="mt-auto p-3 text-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="theme-switcher-mobile">
                    <label class="form-check-label" for="theme-switcher-mobile">Light Mode</label>
                </div>
                <a href="https://wa.me/<?= $contactInfo->phone_no; ?>" class="whatsapp-link">
                    <i class="fab fa-whatsapp"></i> Chat with us on WhatsApp
                </a>
            </div>
        </div>
    </div> -->

    <div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="offcanvasNavbar">

        <!-- HEADER -->
        <div class="offcanvas-header border-bottom">
            <a class="navbar-brand" href="#">
                <img src="<?= base_url("assets/images/imgs.jpeg"); ?>" style="height:55px;width:200px;">
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <!-- BODY -->
        <div class="offcanvas-body d-flex flex-column">

            <!-- MENU -->
            <ul class="navbar-nav flex-grow-1">

                <li class="nav-item">
                <a class="nav-link" href="<?= base_url(); ?>">
                    Home
                </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about">
                        About Us
                    </a>
                </li>

                <!-- SERVICES -->
                <li class="nav-item">
                </li>

                <li class="nav-item">
                <a class="nav-link" href="#services">
                    Services
                </a>
                </li>
                
                <!-- CONTACT -->
                <!-- <li class="nav-item">
                    <a class="nav-link text-white" data-bs-toggle="collapse" href="#contactSubmenu">
                        Contact Us <i class="fas fa-chevron-down float-end"></i>
                    </a>

                   <div class="collapse ps-3" id="contactSubmenu">
                        <a class="nav-link" data-bs-toggle="modal" data-bs-target="#contactUsModal">Contact</a>
                        <a class="nav-link" data-bs-toggle="modal" data-bs-target="#followUsModal">Follow Us</a>
                        <a class="nav-link" data-bs-toggle="modal" data-bs-target="#feedbackModal">Feedback</a>
                    </div> 
                </li> -->

                <li class="nav-item">
                    <a class="nav-link" href="#contact">
                        Contact Us
                    </a>
                </li>
            </ul>

            <!-- FOOTER -->
        </div>
    </div>

    <!-- Hero Section Slider -->
    <header>
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
            <?php if (!empty($allbanner)): ?>
                <?php foreach ($allbanner as $key => $banner): ?>
                    <button type="button"
                            data-bs-target="#heroCarousel"
                            data-bs-slide-to="<?= $key; ?>"
                            class="<?= ($key == 0) ? 'active' : ''; ?>"
                            aria-label="Slide <?= $key + 1; ?>">
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>

            <div class="carousel-inner">
            <?php if (!empty($allbanner)): ?>
                <?php $i = 0; foreach ($allbanner as $banner): ?>

                    <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>"
                        style="background-image: url('<?= base_url('uploads/banner/' . $banner->banner_image); ?>');">

                        <div class="carousel-caption">
                            <h1 class="display-4" style="color: white;"><?= $banner->title; ?></h1>
                            <p class="lead"><?=$banner->description; ?></p>
                        </div>

                    </div>

                <?php $i++; endforeach; ?>
            <?php endif; ?>
            </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </header>

    

    <!-- <main class="container"> -->
    <main class="">
        <!-- About Us Section -->
        
        <section id="about" class="section-padding section-frame" style="background: #f4f8fb;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <img src="<?= base_url('uploads/about/' . $about->about_image); ?>" alt="About Us Image" class="img-fluid rounded about-image">
                    </div>
                    <div class="col-lg-6">
                        <div class="about-text">
                            <h2>About Us</h2>
                            <p class="lead"><?= $about->short_description; ?></p>
                            <!-- <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#companyDetailsModal">More Options</button> -->
                             <!-- <button
                                type="button"
                                class="btn btn-primary mt-3"
                                onclick="window.location.href='<?= base_url('about'); ?>'">
                                More Options
                            </button> -->
                            <a class="btn btn-primary mt-3" href="<?= base_url('about'); ?>">
                                More Options
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        

        <!-- Our Works Section -->
        <section id="services" class="section-padding section-frame" style="background: #f4f8fb;">
            <h2 class="text-center mb-4">Services</h2>

            <div class="clients-section position-relative">

                <!-- LEFT ARROW -->
                <button class="arrow-btn arrow-left" onclick="scrollServices(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <!-- RIGHT ARROW -->
                <button class="arrow-btn arrow-right" onclick="scrollServices(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <!-- SCROLL AREA -->
                <div class="clients-wrapper" id="servicesWrapper">
                    <div class="row flex-nowrap">

                        <?php if (!empty($allservice)) : ?>
                            <?php foreach ($allservice as $service) : ?>
                                <div class="col-6 col-md-4 col-lg-3 mb-4">
                                    <div class="card h-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#serviceModal<?= $service->id ?>">

                                        <img src="<?= base_url('uploads/service/' . $service->service_image); ?>"
                                            class="card-img-top"
                                            alt="<?= $service->title ?>">

                                        <div class="card-body">
                                            <h5 class="card-title"><?= $service->title ?></h5>
                                            <div class="card-hover-text">Click for details</div>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </section>


        
        <!-- Contact, Follow, and Feedback Section -->
        <section id="contact" class="section-padding section-frame" style="background: #f4f8fb;">
            <div class="row">
                <div class="col-md-4" id="contactCard" style="background: #fff6ec; border: 1px solid #f1d6b8; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <h2 class="text-center mb-4">Contact Us</h2>
                    <div class="text-center">
                        <p><?= $contactInfo->title; ?></p>
                        <!--<p><strong>Email:</strong> <?= $contactInfo->email; ?></p>-->
                        <!--<p><strong>Phone:</strong> <?= $contactInfo->phone_no; ?></p>-->
                        <!--<p><strong>Address:</strong> <?= $contactInfo->address; ?></p>-->
                        <p>
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            <?= $contactInfo->email; ?>
                        </p>
                        <p>
                            <i class="fas fa-phone-alt me-2 text-primary"></i>
                            <?= $contactInfo->phone_no; ?>
                        </p>
                        <p>
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                            <?= $contactInfo->address; ?>
                        </p>
                        <p class="mt-3">
                            <a href="https://wa.me/<?= $contactInfo->phone_no; ?>" class="whatsapp-link">
                                <i class="fab fa-whatsapp"></i> Chat with us on WhatsApp
                            </a>
                        </p>
                    </div>
                    <!-- Contact Popup -->
                    <!-- /*<div id="contactPopup" class="contact-popup">
                        <p>Email: contact@techsolutions.example.com</p>
                        <p>Phone: +1 (234) 567-890</p>
                        <p>Address: 123 Tech Avenue, Innovation City</p>
                        <a href="https://wa.me/1234567890" class="whatsapp-link">Chat on WhatsApp</a>
                    </div>*/ -->
                </div>

                <div class="col-md-4" style="background: #fff6ec; border: 1px solid #f1d6b8; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <h2 class="text-center mb-4">Follow Us</h2>
                    <div class="text-center">
                        <p><?= $follow->title; ?></p>
                        <a href="<?= $follow->twitter_link; ?>" target="_blank" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-twitter"></i></a>
                        <a href="<?= $follow->fb_link; ?>" target="_blank" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?= $follow->insta_link; ?>" target="_blank" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-instagram"></i></a>
                        <a href="<?= $follow->linkedin_link; ?>" target="_blank" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-md-4" style="background: #fff6ec; border: 1px solid #f1d6b8; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <h2 class="text-center mb-4">Feedback</h2>
                    <form id="feedbackForm" action="<?= base_url('home/send_feedback_mail'); ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control"
                            name="name" id="feedbackName" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control"
                            name="email" id="feedbackEmail" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control"
                                name="message" id="feedbackMessage" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Feedback</button>
                        <!-- <button type="button" class="btn btn-secondary" id="mailButton">Send Mail</button> -->
                    </form>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-4">
        <p style="color:black">&copy; 2025 SwayamTech. All Rights Reserved.</p>
    </footer>

    <?php if (!empty($allservice)) : ?>
        <?php foreach ($allservice as $service) : ?>
            <div class="modal fade"
                    id="serviceModal<?= $service->id ?>"
                    tabindex="-1"
                    aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content bg-dark text-light">

                        <div class="modal-header border-bottom-0">
                            <h5 class="modal-title"><?= $service->title ?></h5>
                            <button type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <img src="<?= base_url('uploads/service/' . $service->service_image); ?>"
                                    class="img-fluid mb-3"
                                    alt="<?= $service->title ?>">

                            <p><?= $service->description; ?></p>
                        </div>

                        <div class="modal-footer border-top-0">
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">Close</button>
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    

    <!-- User Login Modal -->
    <div class="modal fade futuristic-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">User Login</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm">
                        <div class="mb-3" id="emailInputContainer">
                            <label for="loginEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="loginEmail" required>
                        </div>
                        <div class="mb-3 d-none" id="phoneInputContainer">
                            <label for="loginPhone" class="form-label">Mobile Number</label>
                            <input type="tel" class="form-control" id="loginPhone">
                        </div>
                        <div class="mb-3" id="passwordInputContainer">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword">
                        </div>
                        <div class="mb-3 d-none" id="otpInputContainer">
                            <label for="otpInput" class="form-label">Enter OTP</label>
                            <input type="text" class="form-control" id="otpInput">
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-primary" id="loginButton">Login</button>
                            <button type="button" class="btn btn-secondary d-none" id="sendOtpButton">Send OTP</button>
                            <button type="submit" class="btn btn-primary d-none" id="otpLoginButton">Login with OTP</button>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                    </form>
                    <div class="separator my-3">
                        <span>OR</span>
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                                                <button class="btn btn-outline-light social-icon-btn" id="googleLogin"><i class="fab fa-google"></i> Login with Gmail</button>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-center">
                    <div class="mb-2">
                        <p class="mb-0">Don't have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Register here</a></p>
                    </div>
                    <div class="mb-2">
                        <p class="mb-0"><a href="#" id="loginWithOtpLink">Login with OTP</a></p>
                    </div>
                    <div class="mb-2 d-none">
                        <p class="mb-0"><a href="#" id="loginWithPasswordLink">Login with Password</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Registration Modal -->
    <div class="modal fade futuristic-modal" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">User Registration</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm">
                        <div class="mb-3">
                            <label for="registerName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="registerName" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="registerEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="registerPassword" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Register</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <p>Already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div class="modal fade futuristic-modal" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminLoginModalLabel">Admin Login</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="adminLoginForm">
                        <div class="mb-3">
                            <label for="adminLoginEmail" class="form-label">Admin Email</label>
                            <input type="email" class="form-control" id="adminLoginEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="adminLoginPassword" class="form-label">Admin Password</label>
                            <input type="password" class="form-control" id="adminLoginPassword" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-primary">Admin Login</button>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us Modal -->
    <div class="modal fade" id="aboutUsModal" tabindex="-1" aria-labelledby="aboutUsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="aboutUsModalLabel">About Us</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="lead">We are a team of dedicated professionals committed to providing top-tier security and networking solutions. With years of experience in the industry, we deliver reliable and efficient systems tailored to your specific needs. Our mission is1 to ensure your safety and connectivity with the latest technology and exceptional customer service.</p>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Us Modal -->
    <div class="modal fade" id="contactUsModal" tabindex="-1" aria-labelledby="contactUsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="contactUsModalLabel">Contact Us</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Have a project in mind? We'd love to hear from you.</p>
            <p><strong>Email:</strong> contact@techsolutions.example.com</p>
            <p><strong>Phone:</strong> +1 (234) 567-890</p>
            <p><strong>Address:</strong> 123 Tech Avenue, Innovation City</p>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Follow Us Modal -->
    <div class="modal fade" id="followUsModal" tabindex="-1" aria-labelledby="followUsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="followUsModalLabel">Follow Us</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <p>Stay connected with us on social media.</p>
            <a href="#" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-twitter"></i></a>
            <a href="#" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-instagram"></i></a>
            <a href="#" class="btn btn-outline-light btn-lg m-2"><i class="fab fa-linkedin-in"></i></a>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="feedbackModalLabel">Feedback</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="feedbackFormModal">
                <div class="mb-3">
                    <label for="feedbackNameModal" class="form-label">Name</label>
                    <input type="text" class="form-control" id="feedbackNameModal" required>
                </div>
                <div class="mb-3">
                    <label for="feedbackEmailModal" class="form-label">Email</label>
                    <input type="email" class="form-control" id="feedbackEmailModal" required>
                </div>
                <div class="mb-3">
                    <label for="feedbackMessageModal" class="form-label">Message</label>
                    <textarea class="form-control" id="feedbackMessageModal" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
                <button type="button" class="btn btn-secondary" id="mailButtonModal">Send Mail</button>
            </form>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="script.js"></script> -->
    <script src="<?= base_url("assets/user/js/script.js"); ?>"></script>
    <script src="<?= base_url("assets/user/js/theme.js");?>"></script>
    <a href="#" id="scrollToTopBtn" class="btn btn-primary rounded-circle"><i class="fas fa-arrow-up"></i></a>
    <!-- Company Details Modal -->
    <div class="modal fade" id="companyDetailsModal" tabindex="-1" aria-labelledby="companyDetailsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark text-light">
          <div class="modal-header border-bottom-0">
            <h5 class="modal-title" id="companyDetailsModalLabel">Our Projects, Work & Achievements</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            
            <h4>Our Projects</h4>
            <?= $about->long_description; ?>
            <!-- <p>Here you can describe some of your key projects. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            <ul>
                <li><i class="fas fa-project-diagram"></i> Project Alpha: A large-scale security system for a corporate building.</li>
                <li><i class="fas fa-project-diagram"></i> Project Beta: Network infrastructure setup for a new educational institution.</li>
                <li><i class="fas fa-project-diagram"></i> Project Gamma: Advanced fire alarm system installation in a manufacturing plant.</li>
            </ul>

            <h4>Our Work Philosophy</h4>
            <p>We believe in delivering high-quality, reliable, and innovative solutions tailored to our clients' needs. Our team is dedicated to excellence and continuous improvement.</p>

            <h4>Achievements</h4>
            <p>We are proud of our achievements, including:</p>
            <ul>
                <li><i class="fas fa-award"></i> Award for "Best Security Solutions Provider 2024".</li>
                <li><i class="fas fa-check-circle"></i> Successfully completed over 500 projects with 100% client satisfaction.</li>
                <li><i class="fas fa-certificate"></i> Certified partners with leading technology providers.</li>
            </ul>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div> -->
      </div>
      <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
    </div>

</body>
</html>
<script>
    // window.addEventListener("load", function () {
    //     const loader = document.getElementById("page-loader");
    //     loader.style.opacity = "0";
    //     loader.style.transition = "0.5s ease";

    //     setTimeout(() => {
    //         loader.style.display = "none";
    //     }, 500);
    // });

    const servicesWrapper = document.getElementById('servicesWrapper');
    const serviceScrollAmount = 300;
    const serviceScrollDelay = 2500; // 2.5 seconds
    let serviceAutoScroll;

    // existing function (unchanged)
    function scrollServices(direction) {
        servicesWrapper.scrollBy({
            left: direction * serviceScrollAmount,
            behavior: 'smooth'
        });
    }

    // AUTO SCROLL
    function startServiceAutoScroll() {
        serviceAutoScroll = setInterval(() => {
            // if reached end → back to start
            if (
                servicesWrapper.scrollLeft + servicesWrapper.clientWidth >=
                servicesWrapper.scrollWidth - 5
            ) {
                servicesWrapper.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                scrollServices(1);
            }
        }, serviceScrollDelay);
    }

    // pause on hover (important UX)
    servicesWrapper.addEventListener('mouseenter', () => {
        clearInterval(serviceAutoScroll);
    });

    servicesWrapper.addEventListener('mouseleave', () => {
        startServiceAutoScroll();
    });

    // start on load
    startServiceAutoScroll();

    // function scrollServices(direction) {
    //     const wrapper = document.getElementById('servicesWrapper');
    //     const scrollAmount = 300;

    //     wrapper.scrollBy({
    //         left: direction * scrollAmount,
    //         behavior: 'smooth'
    //     });
    // }

    window.addEventListener("load", function () {
        const loader = document.getElementById("page-loader");

        // Keep loader for 5 seconds
        setTimeout(() => {
            loader.style.opacity = "0";
            loader.style.transition = "0.6s ease";

            setTimeout(() => {
                loader.style.display = "none";
            }, 600);

        }, 1000); // 👈 5 seconds
    });

       //Auto Close
    document.querySelectorAll('#offcanvasNavbar a').forEach(link => {
        link.addEventListener('click', () => {
            const offcanvas = bootstrap.Offcanvas.getInstance(
                document.getElementById('offcanvasNavbar')
            );
            if (offcanvas) {
                offcanvas.hide();
            }
        });
    });
    
    document.addEventListener("DOMContentLoaded", function () {

        const navLinks = document.querySelectorAll(".nav-link");
    
        navLinks.forEach(link => {
            link.addEventListener("click", function () {
    
                // Remove active from all
                navLinks.forEach(l => l.classList.remove("active"));
    
                // Add active to clicked
                this.classList.add("active");
            });
        });
    
    });
</script>