<?php
session_start();
?>
<?php
$message_status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    if(!empty($name) && !empty($phone)) {
        $message_status = "<div class='alert alert-success m-2 small'>Thank you, $name! We will contact you soon.</div>";
    } else {
        $message_status = "<div class='alert alert-danger m-2 small'>Please fill in all required fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<canvas id="siteInteractiveBg"></canvas>
<div class="canvas-translucent-film"></div>

    <header class="container-fluid px-2 py-2 header-top">
        <div class="row align-items-center g-0 w-100">
            
            <div class="col-4 col-md-3 text-start ps-1 ps-md-3">
                <img src="images/logo.png" alt="DRISHTIDAN" class="img-fluid main-logo">
            </div>
            
            <div class="col-8 col-md-9 text-end d-flex flex-column align-items-end pe-1 pe-md-3">
                <a href="#" class="btn btn-contact-pill rounded-pill mb-1">CONTACT US</a>
                
                <div class="contact-text mb-1 d-flex align-items-center justify-content-end w-100">
                    <i class="fa-solid fa-phone contact-icon me-1"></i>
                    <span class="text-truncate">+91-9733473421</span>
                </div>
                
                <div class="contact-text d-flex align-items-center justify-content-end w-100">
                    <i class="fa-solid fa-envelope contact-icon me-1"></i>
                    <span style="font-size: inherit;">drishtidaneyecarecentre@gmail.com</span>
                </div>
            </div>

        </div>
    </header>

    <nav class="navbar navbar-expand custom-navbar" id="mainNavbar">
        <div class="container-fluid px-2 px-md-4 w-100">
            <div class="w-100" id="navbarNav">
                <ul class="navbar-nav d-flex flex-row justify-content-md-center align-items-center mobile-scroll-nav mb-0 w-100">
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="#">HOME</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="#">ABOUT</a></li>
                    <a class="nav-link text-white text-nowrap" href="services/services.php">SERVICES</a>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="investigation/investigative-equipment.php">INVESTIGATIVE EQUIPMENT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="faq/faq.php">KNOWLEDGE/FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="heroCarousel" class="carousel slide hero-section" data-bs-ride="carousel">
        <div class="carousel-inner h-100">
            
            <div class="carousel-item active h-100 position-relative">
                <img src="images/carousel/img1.jpg" class="w-100 h-100 object-fit-cover hero-img" alt="Eye Examination Care 1">
                <div class="hero-overlay"></div>
                
                <div class="container-fluid position-absolute top-50 start-50 translate-middle hero-content-wrapper">
                    <div class="row">
                        <div class="col-12 col-md-8 text-start ps-4 ps-md-5 ps-lg-5 text-container-shift">
                            <p class="mb-1 hero-subtitle">DRISHTIDAN EYE CARE CENTRE</p>
                            <h1 class="fw-bold hero-title">Eye Care Since XXXX</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="carousel-item h-100 position-relative">
                <img src="images/carousel/img2.jpg" class="w-100 h-100 object-fit-cover hero-img" alt="Eye Examination Care 2">
                <div class="hero-overlay"></div>
                
                <div class="container-fluid position-absolute top-50 start-50 translate-middle hero-content-wrapper">
                    <div class="row">
                        <div class="col-12 col-md-8 text-start ps-4 ps-md-5 ps-lg-5 text-container-shift">
                            <p class="mb-1 hero-subtitle">ADVANCED DIAGNOSTIC EQUIPMENT</p>
                            <h1 class="fw-bold hero-title">Precision Visual Testing</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item h-100 position-relative">
                <img src="images/carousel/img3.jpg" class="w-100 h-100 object-fit-cover hero-img" alt="Eye Examination Care 3">
                <div class="hero-overlay"></div>
                
                <div class="container-fluid position-absolute top-50 start-50 translate-middle hero-content-wrapper">
                    <div class="row">
                        <div class="col-12 col-md-8 text-start ps-4 ps-md-5 ps-lg-5 text-container-shift">
                            <p class="mb-1 hero-subtitle">EXPERIENCED OPHTHALMOLOGISTS</p>
                            <h1 class="fw-bold hero-title">Your Vision Is Our Priority</h1>
                        </div>
                    </div>
                </div>
            </div> -->

        </div>

        <!-- <button class="carousel-control-prev text-white" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next text-white" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button> -->
    </section>

   <div class="container floating-cards-container">
        <div class="row g-0 border-details shadow-sm">
            <div class="col-6">
                <a href="#" class="card text-center floating-card-item h-100 border-end">
                    <div class="card-icon-wrapper">
                        <div class="icon-circle">
                            <img src="images/icons/22.png" alt="about us" class="icon">
                        </div>
                    </div>
                    <h6 class="card-text-label">About Us</h6>
                </a>
            </div>
            <div class="col-6">
                <a href="#" class="card text-center floating-card-item h-100">
                    <div class="card-icon-wrapper">
                        <div class="icon-circle">
                             <img src="images/icons/ere.png" alt="reviews" class="icon">
                        </div>
                    </div>
                    <h6 class="card-text-label">Reviews</h6>
                </a>
            </div>
        </div>
    </div>

    <section class="services-section container text-center my-5">
        <h2 class="fw-bold mb-4 section-title animated-heading">SERVICES</h2>
        <div class="row g-4">
            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <img src="images/services/img1.jpg" class="card-img-top" alt="Exam">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold text-dark-blue">Comprehensive Eye Examination</h6>
                            <p class="small text-muted">Every patient coming to our centre is examined in depth for assessment of visual acuity, eye muscle movement, peripheral vision, and intra ocular pressure using the latest screening methods for vision assessment , slit lamp microscope and non-contact tonometer . Beyond vision correction, screening for eye diseases like glaucoma and cataracts and warning signs of systemic diseases like diabetes and high blood pressure also done as part of our consultation.</div>
                        <a href="services/comprehensive-eye-exam.php" class="text-info text-decoration-none fw-bold small mt-2 d-inline-block">KNOW MORE</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <img src="images/services/img2.jpg" class="card-img-top" alt="Vision Test">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold text-dark-blue">Diabetic Retinopathy Evalution</h6>
                            <p class="small text-muted">We advise a yearly check up of all diabetics as a preventive measure to rule out any diabetic retinopathy. Regular monitoring is done at our day care centre. A diabetic retinopathy check-up involves a dilated eye exam to check the back of your eye(retina) for signs of damage. The exam may include a vision test, measurement of intraocular pressure, and possibly more advanced tests like Optical Coherence Tomography (OCT) and retinal imaging using fundus camera.</p>
                        </div>
                        <a href="services/diabetic-retinopathy.php" class="text-info text-decoration-none fw-bold small mt-2 d-inline-block">KNOW MORE</a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-4 mx-md-auto">
                <div class="card shadow-sm border-0 h-100">
                    <img src="images/services/img3.jpg" class="card-img-top" alt="Surgery">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-bold text-dark-blue">Glaucoma Treatment</h6>
                            <p class="small text-muted">Every patient attending OPD at our centre ,is screened for glaucoma as a part of the routine examination. We use a non-contact tonometer ,I care tonometer to check eye pressure ,and the Goldman’s Applanation tonometer, which is the gold standard, to follow up and monitor intra ocular pressures.</div>
                        <a href="services/glaucoma-treatment.php" class="text-info text-decoration-none fw-bold small mt-2 d-inline-block">KNOW MORE</a>
                    </div>
                </div>
            </div>
        </div>
        <a class="btn btn-outline-info rounded-pill px-4 mt-4" href="services/services.php">VIEW ALL</a>

    </section>

    <section class="why-choose-us py-5 bg-white">
        <div class="container">
            <h3 class="text-center text-primary fw-bold mb-5 section-title">Why Choose Us</h3>
            <div class="row g-4 justify-content-center mx-auto" style="max-width: 900px;">
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group24.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">ADVANCED EQUIPMENT</span>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group23.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">TRANSPARENT SOLUTION</span>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group25.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">ETHICAL PRACTICE</span>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group22.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">COMFORTABLE WAITING ROOM</span>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group26.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">CONSULTATION WITH PERSONAL CARE</span>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div class="why-icon-wrapper me-3 flex-shrink-0">
                        <img src="images/icons/Group21.png" alt="reviews" class="icon">
                    </div>
                    <span class="fw-bold small text-dark-blue text-uppercase">SPECIAL ROOM FOR FAST FEEDING MOTHER</span>
                </div>
            </div>
        </div>
    </section>

    <div id="galleryTrack" class="gallery-scroll-track">
        
        <section id="dual-scrollable-gallery" class="gallery-section py-5 overflow-hidden sticky-container d-flex align-items-center">
            <div class="container w-100">
                <div class="row g-4 justify-content-center w-100">
                    
                    <div class="col-12 col-md-6 col-lg-5">
                        <div class="vertical-coverflow" id="gallery-left">
                            <div class="vc-item"><img src="images/gallery/img1.jpg" alt="Gallery 1"></div>
                            <div class="vc-item"><img src="images/gallery/img2.jpg" alt="Gallery 2"></div>
                            <div class="vc-item"><img src="images/gallery/img3.jpg" alt="Gallery 3"></div>
                            <div class="vc-item"><img src="images/gallery/img4.jpg" alt="Gallery 4"></div>
                            <div class="vc-item"><img src="images/gallery/img1.jpg" alt="Gallery 5"></div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-md-6 col-lg-5 d-none d-md-block">
                        <div class="vertical-coverflow" id="gallery-right">
                            <div class="vc-item"><img src="images/gallery/img1.jpg" alt="Gallery 1"></div>
                            <div class="vc-item"><img src="images/gallery/img2.jpg" alt="Gallery 2"></div>
                            <div class="vc-item"><img src="images/gallery/img3.jpg" alt="Gallery 3"></div>
                            <div class="vc-item"><img src="images/gallery/img4.jpg" alt="Gallery 4"></div>
                            <div class="vc-item"><img src="images/gallery/img1.jpg" alt="Gallery 5"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
    </div>

    <section class="contact-footer-section position-relative py-5 ">
        <div class="contact-bg-overlay"></div>
        
        <div class="container position-relative z-1">
            <div class="row align-items-center">
                
               <div class="col-12 col-md-5 mb-5 mb-md-0 text-center text-md-start d-flex flex-column align-items-center align-items-md-start">
    
                    <h4 class="fw-bold text-primary mb-4" style="font-size: 1.4rem;">Get In Touch</h4>
                    
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start mb-4">
                        <i class="fa-solid fa-location-dot mb-2 mb-md-0 me-md-3 fs-5 text-dark"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-1 small">DRISHTIDAN EYE CARE<br>CENTRE</h6>
                            <p class="text-dark small mb-0 lh-sm">Bipin Ghosh Rd,<br>Sahapara, Mokdumpur,<br>Malda, West Bengal<br>732103</p>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start mb-4">
                        <i class="fa-solid fa-phone mb-1 mb-md-0 me-md-3 fs-5 text-dark"></i>
                        <span class="small fw-bold text-dark">+91-9733473421</span>
                    </div>
                    
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start mb-5">
                        <i class="fa-solid fa-envelope mb-1 mb-md-0 me-md-3 fs-5 text-dark"></i>
                        <span class="small fw-bold text-dark">drishtidaneyecarecentre@gmail.com</span>
                    </div>
                    
                    <h6 class="fw-bold text-dark mb-3">Get Social</h6>
                    <div class="social-icons fs-4 d-flex justify-content-center justify-content-md-start gap-3">
                        <a href="#" class="text-dark"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="text-dark"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-dark"><i class="fa-brands fa-youtube"></i></a>
                    </div>

                </div>

                <div class="col-12 col-md-7">
                    <div class="text-center mb-2 pe-1">
                        <span class="text-primary  fw-bold" style="font-size: 19px;">Any Query, Write To Us</span>
                    </div>
                    
                    <div class="contact-form-box bg-white shadow-sm p-2 rounded border">
                        <div class="row g-0 h-100">
                            <div class="col-5 pe-2">
                                <img src="images/c1.png" class="img-fluid w-100 h-100 object-fit-cover rounded" alt="Contact Lens">
                            </div>
                            <div class="col-7 p-3 ps-4 d-flex flex-column justify-content-center">
                                <?= $message_status; ?>
                                <form action="" method="POST" class="d-flex flex-column gap-3 m-0">
                                    <input type="text" name="name" class="form-control form-control-sm custom-input" placeholder="Name" required>
                                    <input type="tel" name="phone" class="form-control form-control-sm custom-input" placeholder="Phone No." required>
                                    <input type="email" name="email" class="form-control form-control-sm custom-input" placeholder="Email Address">
                                    <textarea name="message" rows="3" class="form-control form-control-sm custom-input" placeholder="Write to us" required></textarea>
                                    <button type="submit" class="btn text-white w-100 rounded-pill fw-bold mt-2 submit-btn shadow-sm">SUBMIT</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3 pe-1">
                        <span class="text-primary fw-bold text-uppercase tracking-tight" style="font-size: 25px;">YOUR QUERY, OUR PRIORITY. WE WILL CONTACT YOU</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="info-bar position-relative">
        <svg class="info-bar-svg" preserveAspectRatio="none" viewBox="0 0 1440 160" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="left-vanishing-stroke" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#2b3384" />
                    <stop offset="4%" stop-color="#2b3384" />
                    <stop offset="20%" stop-color="#2b3384" />
                    <stop offset="50%" stop-color="#3bb2c1" />
                    <stop offset="100%" stop-color="#3bb2c1" />
                </linearGradient>
            </defs>
            <path d="M 0 100 C 200 170, 450 120, 800 50 C 1100 0, 1350 40, 1440 50 L 1440 160 L 0 160 Z" fill="#2b3384"/>
            <path d="M 0 100 C 200 170, 450 120, 800 50 C 1100 0, 1350 40, 1440 50" stroke="url(#left-vanishing-stroke)" stroke-width="6" fill="none"/>
        </svg>

        <div class="container-fluid px-2  px-sm-3 px-md-5 position-relative z-1 h-100 infobar-content-layer">
            <div class="row align-items-center h-100 infobar-master-row">
                
                <div class="col-6 text-start infobar-split-left" >
                    <strong class="d-block text-primary infobar-title-text">Please Come with Appointment</strong>
                    <span class="d-block fw-medium infobar-body-text text-dark">For Appointment Call - <span style="color: red;">97334 73421</span></span>
                </div>
                
                <div class="col-6 text-end infobar-split-right">
                    <div class="d-inline-block text-start text-md-end text-white infobar-hours-wrapper">
                        <strong class="d-block infobar-title-text text-white text-uppercase align-left">Visiting Hours :</strong>
                        <span class="d-block infobar-body-text">MORNING – 8:00 AM TO 2:00 PM</span>
                        <span class="d-block infobar-body-text">EVENING – 4:30 PM TO 6:30 PM <strong class="text-red-500" style="color: red;">(SUNDAY CLOSED)</strong></span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="map-section w-100">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3616.180430014256!2d88.14413490000001!3d24.993984299999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fafd14110570b7%3A0x87eca5aaf9aa80fd!2sDRISHTIDAN%20EYE%20CARE%20CENTRE!5e0!3m2!1sen!2sin!4v1779190084637!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <div class="copyright-footer py-3">
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-12 text-center">
                    <span class="text-white small fw-bold">
                        © 2026 <a href="#" class="footer-link">DrishtiDan Eyecare Centre</a> <span class="mx-2">|</span> Designed by <a href="https://quesystems.in/" class="footer-link">Que Systems</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 120) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    <script>
       document.addEventListener("DOMContentLoaded", function() {
        const track = document.getElementById('galleryTrack');
        const gallerySection = document.getElementById('dual-scrollable-gallery');
        const leftItems = document.querySelectorAll('#gallery-left .vc-item');
        const rightItems = document.querySelectorAll('#gallery-right .vc-item');

        if (!track || leftItems.length === 0) return;

        const itemCount = leftItems.length;
        const maxProgress = itemCount - 1; // Stop at the last image
        
        let touchProgress = 0; // Track progress from touch
        
        function updateGallery(progress) {
            // Responsive spacing
            const spacing = window.innerWidth > 768 ? 160 : 130; 

            function transformItems(items) {
                items.forEach((item, index) => {
                    let rel = index - progress; 

                    const absRel = Math.abs(rel);
                    const translateY = rel * spacing;
                    const scale = Math.max(0.75, 1 - (absRel * 0.2));
                    const opacity = Math.max(0, 1 - (absRel * 0.6));
                    const zIndex = 100 - Math.round(absRel * 10);

                    item.style.transform = `translateY(${translateY}px) scale(${scale})`;
                    item.style.opacity = opacity;
                    item.style.zIndex = zIndex;
                });
            }

            transformItems(leftItems);
            if (rightItems.length > 0) {
                transformItems(rightItems);
            }
        }

        // TOUCH SUPPORT FOR MOBILE
        let touchStartY = 0;
        let touchStartX = 0;
        let isGalleryTouching = false;

        gallerySection.addEventListener('touchstart', (e) => {
            touchStartY = e.touches[0].clientY;
            touchStartX = e.touches[0].clientX;
            isGalleryTouching = true;
        }, { passive: true });

        gallerySection.addEventListener('touchmove', (e) => {
            if (!isGalleryTouching || window.innerWidth > 768) return; // Only on mobile

            const touchCurrentY = e.touches[0].clientY;
            const deltaY = touchStartY - touchCurrentY; // Swipe up = positive
            
            // Sensitivity factor: adjust how much swipe movement = gallery scroll
            const swipeSensitivity = 2; // Lower = more sensitive
            const newProgress = Math.max(0, Math.min(maxProgress, touchProgress + (deltaY / (100 * swipeSensitivity))));
            
            updateGallery(newProgress);
        }, { passive: true });

        gallerySection.addEventListener('touchend', (e) => {
            if (!isGalleryTouching || window.innerWidth > 768) return;
            
            const touchEndY = e.changedTouches[0].clientY;
            const deltaY = touchStartY - touchEndY;
            
            // Momentum/velocity-based continuation
            const swipeSensitivity = 2;
            touchProgress = Math.max(0, Math.min(maxProgress, touchProgress + (deltaY / (100 * swipeSensitivity))));
            
            isGalleryTouching = false;
        }, { passive: true });

        // Tie animation entirely to the native browser scroll (DESKTOP)
        window.addEventListener('scroll', () => {
            // Only apply scroll-based animation on desktop
            if (window.innerWidth > 768) {
                const trackRect = track.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                let scrollPercentage = 0;
                const scrollableDistance = trackRect.height - windowHeight;

                // Calculate if we are inside the track
                if (trackRect.top <= 0 && trackRect.bottom >= windowHeight) {
                    scrollPercentage = Math.abs(trackRect.top) / scrollableDistance;
                } else if (trackRect.top > 0) {
                    scrollPercentage = 0; // Above the track
                } else if (trackRect.bottom < windowHeight) {
                    scrollPercentage = 1; // Below the track
                }

                // Map the scroll percentage to the image progress
                let progress = scrollPercentage * maxProgress;
                updateGallery(progress);
            } else {
                // On mobile, use touch-based progress if available, otherwise scroll
                const trackRect = track.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                let scrollPercentage = 0;
                const scrollableDistance = trackRect.height - windowHeight;

                if (trackRect.top <= 0 && trackRect.bottom >= windowHeight) {
                    scrollPercentage = Math.abs(trackRect.top) / scrollableDistance;
                } else if (trackRect.top > 0) {
                    scrollPercentage = 0;
                } else if (trackRect.bottom < windowHeight) {
                    scrollPercentage = 1;
                }

                // Map the scroll percentage to the image progress
                let scrollProgress = scrollPercentage * maxProgress;
                
                // Use whichever is greater: touch progress or scroll progress
                const finalProgress = Math.max(touchProgress, scrollProgress);
                updateGallery(finalProgress);
            }
            
        }, { passive: true }); // passive: true ensures the scroll is butter smooth

        // Initial setup
        updateGallery(0);
    });
        function togglePopup(side, action) {
            const mainBox = document.getElementById(side + 'Popup');
            const minBox = document.getElementById(side + 'PopupMinimized');
            
            if (action === 'minimize') {
                mainBox.style.display = 'none';
                minBox.style.display = 'flex';
            } else {
                minBox.style.display = 'none';
                mainBox.style.display = 'block';
            }
        }
        document.addEventListener("DOMContentLoaded", function () {
            const canvas = document.getElementById("siteInteractiveBg");
            if (!canvas) return;
            const ctx = canvas.getContext("2d");

            let points = [];
            const maxPoints = 110; // Increased count for high visibility structural density
            const mouse = { x: null, y: null, radius: 240 }; // Larger radius of cursor interaction influence

            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
                initPoints();
            }

            // Populate array elements with exact 80/20 color metric distributions
            function initPoints() {
                points = [];
                for (let i = 0; i < maxPoints; i++) {
                    const isNavy = Math.random() < 0.80; // Exactly 80% Navy Blue, 20% Sky Blue ratio split
                    points.push({
                        x: Math.random() * canvas.width,
                        y: Math.random() * canvas.height,
                        vx: (Math.random() - 0.5) * 1.2, // Faster base drift vectors
                        vy: (Math.random() - 0.5) * 1.2,
                        radius: Math.random() * 4 + 3, // Larger, prominent vector node points
                        // Higher alpha opacity variables to make elements pop clearly
                        color: isNavy ? "rgba(43, 50, 132, 0.8)" : "rgba(59, 177, 193, 0.8)"
                    });
                }
            }

            window.addEventListener("mousemove", function (e) {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            });

            window.addEventListener("mouseout", function () {
                mouse.x = null;
                mouse.y = null;
            });

            // Main Engine Render Logic Processing Loop
            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                for (let i = 0; i < points.length; i++) {
                    let p = points[i];

                    p.x += p.vx;
                    p.y += p.vy;

                    // Handle browser edge collisions
                    if (p.x < 0) p.x = canvas.width;
                    if (p.x > canvas.width) p.x = 0;
                    if (p.y < 0) p.y = canvas.height;
                    if (p.y > canvas.height) p.y = 0;

                    // Strong interactive magnetic repulsion mechanics
                    if (mouse.x !== null && mouse.y !== null) {
                        let dx = p.x - mouse.x;
                        let dy = p.y - mouse.y;
                        let distance = Math.sqrt(dx * dx + dy * dy);

                        if (distance < mouse.radius) {
                            let force = (mouse.radius - distance) / mouse.radius;
                            let forceX = (dx / distance) * force * 5; // Snappier cursor tracking updates
                            let forceY = (dy / distance) * force * 5;

                            p.x += forceX;
                            p.y += forceY;
                        }
                    }

                    // Render Node Dots
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fillStyle = p.color;
                    ctx.fill();

                    // Interconnecting link line arrays
                    for (let j = i + 1; j < points.length; j++) {
                        let p2 = points[j];
                        let distCheckX = p.x - p2.x;
                        let distCheckY = p.y - p2.y;
                        let distanceBetween = Math.sqrt(distCheckX * distCheckX + distCheckY * distCheckY);

                        if (distanceBetween < 160) { // Extended structural grouping limits
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(p2.x, p2.y);
                            
                            // Creates prominent visible lines that scale dynamically with opacity rules
                            let lineAlpha = (160 - distanceBetween) / 160 * 0.22;
                            ctx.strokeStyle = p.color.replace(/[\d\.]+\)$/, lineAlpha + ")");
                            ctx.lineWidth = 1.4; // Multiplied line weight for enhanced clarity
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }

            window.addEventListener("resize", resizeCanvas);
            resizeCanvas();
            animate();
        });                    
    
    </script>
    <div id="leftPopupWrapper" class="popup-wrapper left-popup-side">
    <div id="leftPopup" class="floating-popup shadow-lg">
        <button class="close-popup" onclick="togglePopup('left', 'minimize')">
            <i class="fa-solid fa-minus"></i>
        </button>
        <div class="popup-content text-center">
            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2 lh-sm" style="font-size: 15px;">PLEASE COME<br>WITH APPOINTMENT ONLY</h6>
            
            <a href="tel:9733473421" class="d-flex align-items-center justify-content-center text-dark text-decoration-none mb-3 popup-link">
                <div class="popup-icon-box bg-light rounded-circle me-2 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-phone fs-5 text-info"></i>
                </div>
                <span class="fw-bold" style="font-size: 14px;">CALL- 9733473421</span>
            </a>
            
            <!-- Added mb-3 here to space out the new location link -->
            <a href="https://wa.me/919733473421" target="_blank" class="d-flex align-items-center justify-content-center text-dark text-decoration-none mb-3 popup-link">
                <div class="popup-icon-box bg-light rounded-circle me-2 d-flex align-items-center justify-content-center">
                    <i class="fa-brands fa-whatsapp fs-4" style="color: #25D366;"></i>
                </div>
                <span class="fw-bold" style="font-size: 14px;">WhatsApp-9733473421</span>
            </a>

            <!-- NEW LOCATION LINK -->
            <a href="https://maps.app.goo.gl/khcGzBfmcWEFAfMx8" target="_blank" class="d-flex align-items-center justify-content-center text-dark text-decoration-none popup-link">
                <div class="popup-icon-box bg-light rounded-circle me-2 d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-location-dot fs-5 text-danger"></i>
                </div>
                <span class="fw-bold" style="font-size: 14px;">LOCATION</span>
            </a>
            
        </div>
    </div>
    <div id="leftPopupMinimized" class="minimized-trigger shadow-lg" onclick="togglePopup('left', 'expand')" style="display: none;">
        <i class="fa-solid fa-calendar-check"></i>&nbsp;
        <span class="trigger-text">Appointment Info</span>
    </div>
</div>
<div id="rightPopupWrapper" class="popup-wrapper right-popup-side">
    <div id="rightPopup" class="floating-popup shadow-lg">
        <button class="close-popup" onclick="togglePopup('right', 'minimize')">
            <i class="fa-solid fa-minus"></i>
        </button>
        <div class="popup-content text-center">
            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">VISITING HOURS</h6>
            <div class="mb-3">
                <span class="d-block fw-bold text-dark-blue" style="font-size: 13px;">MORNING</span>
                <span class="d-block fw-bold text-dark" style="font-size: 14px;">8:00 AM TO 2:00 PM</span>
            </div>
            <div>
                <span class="d-block fw-bold text-dark-blue" style="font-size: 13px;">EVENING</span>
                <span class="d-block fw-bold text-dark" style="font-size: 14px;">4:30 PM TO 6:30 PM</span>
                <span class="d-block fw-bold mt-1 style-closed-label" style="color: #ff3333; font-size: 12px;">(SUNDAY CLOSED)</span>
            </div>
        </div>
    </div>
    <div id="rightPopupMinimized" class="minimized-trigger shadow-lg" onclick="togglePopup('right', 'expand')" style="display: none;">
        <i class="fa-solid fa-clock"></i>&nbsp;
        <span class="trigger-text">Visiting Hours</span>
    </div>
</div>
</body>
</html>