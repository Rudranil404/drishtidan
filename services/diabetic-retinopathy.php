<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabetic Retinopathy | DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="../images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/comp-exam-composite.css">
    <style>
        body {
            background-color: #fff6fa !important;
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
            <h1 class="main-article-title" style="color: #ff5100;">Diabetic<br>Retinopathy Evaluation</h1><br>
            <p class="intro-text">
                <strong style="color: #4c00ff;">What is diabetic retinopathy?</strong> <span style="color: #990078;">
                <br>
                Diabetic retinopathy is an eye condition that can cause vision loss and blindness in people who have diabetes. It affects blood vessels in the retina (the light-sensitive layer of tissue in the back of your eye).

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
                    <strong style="color: #00771a;">What are the symptoms?</strong><span style="color: #9900ff;"> <br >Early stages may have no symptoms. As the condition progresses, you may experience: 
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Blurry or fluctuating vision
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Seeing dark spots or "floaters" in your vision
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Poor night vision
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Blank areas in your field of vision
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Seeing flashing lights
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    • Difficulty seeing colors
                </p>
            </div>
        </div>

        <!-- Bottom Full Width Text -->
        <div class="row">
            <div class="col-12">
                <p class="article-text" style="color: #9900ff;">
                    <strong style="color: #00771a;">ডায়াবেটিক রেটিনোপ্যাথি হলে কী কী  উপসর্গ হয়?</strong><br>
                    আপনার ডায়াবেটিক রেটিনোপ্যাথি হতে পারে এবং আপনি তা জানেন না। কারণ প্রাথমিক পর্যায়ে প্রায়শই এর কোনও লক্ষণ থাকে না। কিন্তু अবस्था आरও खाराप हले दृष्टि बिकृत हते पारे एवं चूड़ान्त पर्याये अन्धत्वও हते पारे।  
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;" >
                    •	দৃষ্টি ঝাপসা হওয়া (Blurred vision)
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                   •	দৃষ্টিশক্তি থাকা যা কখনও কখনও ঝাপসা থেকে স্পষ্ট হয়ে যায় 
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    •	দৃষ্টিতে কালো দাগ বা ফ্লোটারস (Floaters), ভাসমানদের সংখ্যা বৃদ্ধি পাচ্ছে
                </p>

                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    •	দৃষ্টিশক্তির কিছু অংশে আলো বা বস্তু দেখতে না পাওয়ার মতো ফাঁকা স্থান দেখা দিতে পারে।
                </p>

                <p class="article-text" style="margin-left: 1rem;   color: #9900ff;">
                    •	দৃষ্টির স্বাভাবিকতা কমে যেতে পারে যেমন কোনও বস্তু বাঁকা বা বিকৃত দেখা। 
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    •	রাতের দৃষ্টিশক্তি কম থাকা
                </p>
                <p class="article-text" style="margin-left: 1rem; color: #9900ff;">
                    •	রঙগুলি বিবর্ণ বা ধুয়ে ফেলা হচ্ছে তা লক্ষ্য করা 
                    
                </p>
                <p class="article-text" style="color: #9900ff;">
                    ডায়াবেটিক রেটিনোপ্যাথির লক্ষণগুলি সাধারণত উভয় চোখকেই প্রভাবিত করে।       
                </p>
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