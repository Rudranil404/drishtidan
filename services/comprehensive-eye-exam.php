<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Eye Exam | DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="../images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/comp-exam-composite.css">
    <style>
        body {
            background-color: #ffeef5 !important;
        }
    </style>
</head>
<body>

    <!-- Header (Same as index) -->
   <header class="container-fluid px-2 py-2 header-top">
        <div class="row align-items-center g-0 w-100">
            <div class="col-4 col-md-3 text-start ps-1 ps-md-3">
                <img src="../images/logo.png" alt="DRISHTIDAN" class="img-fluid main-logo">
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
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../index.php">HOME</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="#">ABOUT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="services.php" style="color: #7dd0da !important;">SERVICES</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../investigation/investigative-equipment.php">INVESTIGATIVE EQUIPMENT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../faq/faq.php">KNOWLEDGE/FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content with Transition -->
    <main class="container detail-page-content page-transition">
        
        <div class="text-center">
            <a href="services.php" class="breadcrumb-link">Know More &rarr;</a>
            <h1 class="main-article-title"  style="color: red;">Comprehensive Eye<br>Exam</h1>
            <p class="intro-text" style="color: #318bff;">
                A comprehensive eye exam involves visual acuity testing, pupil response test, eye muscle & eye movement(motility) tests, visual field test, colour vision test, intraocular pressure test, slit lamp examination, dilated eye examination.
            </p>
        </div>

        <div class="row align-items-center mb-5">
            <!-- Image Composition Left Side -->
            <div class="col-12 col-lg-5 mb-4 mb-lg-0">
                <div class="image-composition">
                    <!-- Replace 'composite-image.png' with the actual exported image from your designer -->
                    <!-- If you don't have the composite image yet, this acts as a placeholder -->
                    <img src="../images/services/comp-exam-composite.png" alt="Comprehensive Eye Exam Procedures" class="img-fluid" onerror="this.src='https://placehold.co/600x600/e8f8fa/3bb2c1?text=Insert+Composite+Image+Here'">
                </div>
            </div>

            <!-- Text Content Right Side -->    
            <div class="col-12 col-lg-7 ps-lg-5">
                <p class="article-text">
                    <strong style="color: steelblue;">Visual acuity (VA)</strong> <span style="color: #64bb00;">is a measure of the eye's ability to distinguish shapes and the details of objects at a given distance. Normal distance VA is 20/20. A pinhole test can distinguish if the reduced vision is due to refractive errors or other causes. Best corrected VA after identification of refractive error is important to evaluate and diagnose eye health condition.
                </p>
                <p class="article-text">
                    <strong style="color: steelblue;">Visual field</strong> <span style="color: #64bb00;">can be tested using a simple procedure known as confrontation test. A confrontation test checks the peripheral and central visual fields and is the most used visual field test done during comprehensive eye examination.
                </p>
                <p class="article-text">
                    <strong style="color: steelblue;">Colour vision</strong> <span style="color: #64bb00;">deficiency is the inability to distinguish between certain shades of colour. Many patients are unaware of their deficiency unless tested. We recommend and use colour vision charts for screening and detecting specific types of colour blindness.
                </p>
            </div>
        </div>

        <!-- Bottom Full Width Text -->
        <div class="row">
            <div class="col-12">
                <p class="article-text">
                    <strong style="color: steelblue;">Refraction</strong> <span style="color: #64bb00;">is a test that determines the type (myopia, hypermetropia, and astigmatism) and the amount of refractive error. During comprehensive eye examination we detect the required lens power needed to compensate for it. We recommend cycloplegic refraction followed by a post mydriatic test for adequate assessment of refractive error in young children.
                </p>
                <p class="article-text">
                    <span style="color: #64bb00;">A <strong style="color: steelblue;">slit lamp examination</strong><span style="color: #64bb00;"> helps to visualize and assess the anterior and posterior segment of the eye, which includes conjunctiva, cornea, anterior chamber, pupil, lens and retrolental space.
                </p>
                <p class="article-text">
                    <strong style="color: steelblue;">Tonometry</strong><span style="color: #64bb00;"> is used to measure intraocular pressures and to evaluate patients with or at risk of glaucoma. Different types of tonometers that we use are non contact tonometer, applanation tonometer, I care tonometer.
                </p>
                <p class="article-text">
                    <span style="color: #64bb00;">A <strong style="color: steelblue;">dilated fundus examination</strong> <span style="color: #64bb00;">helps to rule out diseases like diabetic retinopathy, hypertensive retinopathy and any other retina disease associated with systemic illness. Non mydriatic fundus cameras are also available at our centre.
                </p>

                <div class="bengali-text" style="color: #64bb00;">
                    <p>"comprehensive eye examination" - "ব্যাপক চক্ষুপরীক্ষা" - এটিকেবল দৃষ্টিশক্তিপরীক্ষা নয়, বরং চোখেরস্বাস্থ্য পরীক্ষাকরার জন্যপ্রয়োজনীয় বিভিন্নপরীক্ষা-নিরীক্ষারএকটি ক্রম, যার মধ্যেচোখের রোগনির্ণয় এবংচিকিৎসার জন্যঅন্যান্য পরীক্ষাওঅন্তর্ভুক্ত থাকে</p>
                    <p>এই পরীক্ষার মধ্যে যা যা অন্তর্ভুক্ত থাকতে পারে:</p>
                    <p>চোখের দৃষ্টিশক্তি পরিমাপ, চোখের বিভিন্ন অংশগুলি পরীক্ষা এবং অন্যান্য রোগ নির্ণয়ের জন্য প্রয়োজনীয় পরীক্ষা, চোখের চাপ নির্ণয় (গ্লুকোমা নির্ণয়ে সাহায্য করে), ছানি (cataract) পরীক্ষা, চোখের রেটিনা পরীক্ষা, ম্যাকুলার অবক্ষয়ের মতো চোখের রোগের প্রাথমিক পর্যায়ে সনাক্তকরণ রেটিনার কিছু সাধারণ রোগ হলো রেটিনাল বিচ্ছিন্নতা (Retinal detachment), ম্যাকুলার হোল (Macular hole), ডায়াবেটিক রেটিনোপ্যাথি (Diabetic retinopathy) এবং রেটিনা স্তর পাতলা হওয়া (Retinal thinning), হাইপারটেনসিভ রেটিনোপ্যাথি (উচ্চ রক্তচাপের কারণে চোখের রেটিনা এবং রেটিনার রক্তনালীগুলির ক্ষতি) এই রোগগুলো দৃষ্টিশক্তি হ্রাস বা অন্ধত্বের কারণ হতে পারে, তাই দ্রুত চিকিৎসা গুরুত্বপূর্ণ</p>
                </div>
            </div>
        </div>

    </main>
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
<script>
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
</script>
    <!-- Footer -->
    <div class="copyright-footer py-3 mt-auto">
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

</body>
</html>