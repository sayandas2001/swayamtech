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
        /* ABOUT SECTION */
        .about-banner {
            height: 55vh;
            overflow: hidden;
        }

        .about-banner-img {
            height: 100%;
            object-fit: cover;
        }

        .about-banner-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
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
            left: 0;
        }

        .arrow-right {
            right: 0;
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
            width: 270px;        /* 🔥 FIXED WIDTH */
            height: 200px;       /* 🔥 FIXED HEIGHT */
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

        .service-text {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 6px 8px;
        background: #fff3e0;
        text-align: center;
        z-index: 3;
    }

    .service-title {
        font-size: 14px;
        font-weight: 600;
        color: #c97b3d;
        line-height: 1.2;
    }

    .service-name {
        font-size: 14px;
        color: black;
        line-height: 1.2;
    }

    /* Hover effects */
    .service-card:hover .service-bg {
        transform: scale(1.03);
    }

    .service-card:hover .service-overlay {
        opacity: 1;
    }
    
    .navbar-nav .nav-link.active {
            color: #FAB972 !important;   /* Bootstrap primary */
            font-weight: 600;
            border-bottom: 2px solid #fff;
        }
  

    </style>

</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url(); ?>"><img src="<?= base_url("assets/images/imgs.jpeg");?>" alt="swyam tech Logo" style="height: 55px; width: 200px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!--<li class="nav-item">-->
                    <!--    <a class="nav-link" href="<?= base_url(); ?>">Home</a>-->
                    <!--</li>-->
                    <!--<li class="nav-item">-->
                    <!--    <a class="nav-link" href="<?= base_url('about'); ?>">About Us</a>-->
                    <!--</li>-->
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
                </ul>
                
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end bg-dark text-white" tabindex="-1" id="offcanvasNavbar">
        <div class="offcanvas-header border-bottom">
            <a class="navbar-brand" href="<?= base_url(); ?>">
                <img src="<?= base_url("assets/images/imgs.jpeg"); ?>" style="height:50px;">
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url(); ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('about'); ?>">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url(); ?>#services">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url(); ?>#contact">Contact</a>
                </li>

            </ul>
        </div>
    </div>


    <!-- ABOUT US SECTION -->
    <section id="" class="about-section">

        <!-- ABOUT BANNER -->
        <div class="about-banner position-relative text-center text-white">
            <img src="<?= base_url('uploads/about/' . $about->about_banner_image); ?>" alt="About SwayamTechImage" class="w-100 about-banner-img">
            <div class="about-banner-overlay d-flex align-items-center justify-content-center">
                <div>
                    <h1 class="fw-bold" style="color: white;"><?= $about->about_banner_title; ?></h1>
                    <p class="lead mb-0"><?= $about->about_banner_text; ?></p>
                </div>
            </div>
        </div>

        <!-- ABOUT CONTENT -->
        <section id="about-services" class="section-padding section-frame" style="background: #f4f8fb;">
            <div class="container py-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <h2 class="fw-bold mb-3">Who We Are</h2>
                        <p>
                        <?= $about->about_details; ?>
                        </p> 
                    </div>
                    <div class="col-lg-6 text-center">
                        <img src="<?= base_url('uploads/about/' . $about->about_details_image); ?>" class="img-fluid rounded shadow"
                            alt="Our Work">
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="section-padding section-frame" style="background: #f4f8fb;">
            <!-- CLIENTS / PROJECTS -->
            <div class="text-center mb-4">
                <h2 class="fw-bold">Our Clients & Projects</h2>
                <p class="">Trusted by businesses we have proudly served</p>
            </div>
            
            <div class="clients-section position-relative">

                <!-- LEFT ARROW -->
                <button class="arrow-btn arrow-left" onclick="scrollClients(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <!-- RIGHT ARROW -->
                <button class="arrow-btn arrow-right" onclick="scrollClients(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div class="clients-wrapper" id="clientsWrapper">
                <div class="clients-track">
                    
                <?php if (!empty($allachievement)) : ?>
                    <?php foreach ($allachievement as $achievement) : ?>
                    
                <div class="service-card"
                    role="button"
                    data-bs-toggle="modal"
                    data-bs-target="#achievementModal<?= $achievement->id ?>">

                <img src="<?= base_url('uploads/achievement/' . $achievement->image); ?>"
                    class="service-bg"
                    alt="<?= $achievement->title ?>">

                <div class="service-overlay">
                    <span class="service-hover-text">Click for details</span>
                </div>

                <div class="service-text">
                    <div class="service-title"><?= $achievement->title ?></div>
                    <div class="service-name"><?= $achievement->name ?></div>
                </div>

                </div>

                    <?php endforeach; ?>
                <?php endif; ?>

                </div>

                </div>                
            </div>
        </section>
    </div>

    </section>
        
        <?php if (!empty($allachievement)) : ?>
            <?php foreach ($allachievement as $achievement) : ?>

                <div class="modal fade"
                    id="achievementModal<?= $achievement->id ?>"
                    tabindex="-1"
                    aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content bg-dark text-light">

                            <div class="modal-header border-bottom-0">
                                <h5 class="modal-title"><?= $achievement->title ?></h5>
                                <button type="button"
                                        class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="<?= base_url('uploads/achievement/' . $achievement->image2); ?>"
                                    class="img-fluid mb-3 rounded"
                                    alt="<?= $achievement->title ?>">

                                <!-- <h6 class="mb-2"><?= $achievement->name ?></h6> -->

                                <p>
                                    <?= $achievement->description ?? 'No description available.' ?>
                                </p>
                             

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

<!-- Contact, Follow, and Feedback Section -->
<section id="contact" class="section-padding section-frame" style="background: #f4f8fb;">
    <div class="row">
        <div class="col-md-4" id="contactCard" style="background: #fff6ec; border: 1px solid #f1d6b8; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
            <h2 class="text-center mb-4">Contact Us</h2>
            <div class="text-center">
                <p><?= $contactInfo->title; ?></p>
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
<footer class="bg-dark text-white text-center p-3 mt-4">
    <p style="color:black">&copy; 2025 SwayamTech. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url("assets/user/js/script.js"); ?>"></script>
<script src="<?= base_url("assets/user/js/theme.js");?>"></script>

<script>
let autoScrollInterval;
const wrapper = document.getElementById('clientsWrapper');
const scrollAmount = 280; // same as your manual scroll
const scrollDelay = 2500; // time between scrolls (ms)

function scrollClients(direction) {
    wrapper.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}

// AUTO SCROLL FUNCTION
function startAutoScroll() {
    autoScrollInterval = setInterval(() => {
        // If reached end → go back to start
        if (wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth - 5) {
            wrapper.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            scrollClients(1);
        }
    }, scrollDelay);
}

// STOP auto scroll on hover (UX friendly)
wrapper.addEventListener('mouseenter', () => clearInterval(autoScrollInterval));
wrapper.addEventListener('mouseleave', startAutoScroll);

// START auto scroll on load
startAutoScroll();
// function scrollClients(direction) {
//     const wrapper = document.getElementById('clientsWrapper');
//     const scrollAmount = 280; // card width + gap

//     wrapper.scrollBy({
//         left: direction * scrollAmount,
//         behavior: 'smooth'
//     });
// }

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

</body>
</html>

