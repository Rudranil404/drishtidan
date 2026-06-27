<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intraocular Pressure Measurement | DrishtiDan Eyecare</title>
    <link rel="icon" type="image/png" href="../../images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="../css/faq-know-more.css">
    
    <style>
        /* Ensuring NO pure black color is used for text */
        body {
            color: #0062d1 !important; 
            background-color: #e7fff196 !important;/* Dark gray instead of black */
        }
        p, li, div, span {
            color: #245aee !important; /* Soft dark gray */
        }
        .text-muted {
            color: #00640d !important;
        }
        .faq-accordion .accordion-button {
            background-color: #f8f9fa;
            color: #5f6fff !important; /* Theme blue */
            font-weight: 600;
            border: none;
        }
        .faq-accordion .accordion-button:not(.collapsed) {
            background-color: #e3f2fd;
            color: #001aff !important;
            box-shadow: none;
        }
        .faq-accordion .accordion-item {
            border: 1px solid #dee2e6;
            border-radius: 8px !important;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        .faq-accordion .accordion-body {
            background-color: #ffffff;
            color: #e24646 !important;
            line-height: 1.6;
        }
        .faq-title {
            color: #ee7f00 !important;
            font-weight: 700;
        }
        .faq-accordion ul {
            padding-left: 1.5rem;
            margin-top: 0.5rem;
        }
        .faq-accordion li {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body class="faq-info-page d-flex flex-column min-vh-100">

    <header class="container-fluid px-2 py-2 header-top">
        <div class="row align-items-center g-0 w-100">
            <div class="col-4 col-md-3 text-start ps-1 ps-md-3">
                <a href="../../index.php">
                    <img src="../../images/logo.png" alt="DRISHTIDAN" class="img-fluid main-logo">
                </a>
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
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../../index.php">HOME</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="#">ABOUT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../../services/services.php">SERVICES</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../../investigation/investigative-equipment.php">INVESTIGATIVE EQUIPMENT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../faq.php" style="color: #7dd0da !important;">KNOWLEDGE/FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main FAQ Content Starts Here -->
    <main class="container my-5 flex-grow-1">
        <h1 class="text-center faq-title mb-4">Intraocular Pressure Measurement</h1>
        
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <!-- Added Image as requested -->
                <img src="../../images/services/comp-exam-composite.png" alt="Intraocular Pressure Measurement" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 350px; object-fit: cover; width: 100%;">
                
                <p class="lead text-muted text-center" style="font-size: 1.1rem; line-height: 1.8;">
                    A non-contact tonometer (NCT), or "air-puff" tonometer, is a non-invasive device used to measure intraocular pressure (IOP) for glaucoma screening. It uses a rapid, gentle puff of air to momentarily flatten the cornea, allowing eye care professionals to assess pressure without touching the eye, requiring no anesthesia.<br><br>
                    Our centre is equipped with The CT-800, non-contact computerized tonometer makes intraocular pressure (IOP) measurement easier than ever before. The bright 8.5 inch touchscreen ensures control of all functions just by a touch of a fingertip. The smooth base movement due to a 23% reduction in weight from the previous models and an improved joystick operation makes the CT-800 easy to use. Results can be printed through the drop-in printer at the front.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion faq-accordion" id="faqAccordion">
                    
                    <!-- Question 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                What are the Key Aspects of Non-Contact Tonometers?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>Ideal for high-volume screening in clinics.</li>
                                    <li>Highly favored by patients as it is painless and quick.</li>
                                    <li>Because it does not touch the eye, it reduces the risk of infection and corneal abrasion, making it ideal for pediatric or elderly patients.</li>
                                    <li>Primarily used to screen for high eye pressure (often >21 mmHg), crucial for early glaucoma diagnosis.</li>
                                    <li>Roughly 85% to 90% accurate in detecting high eye pressure. it is considered as a screening tool rather than a replacement for, or as reliable as, Goldmann applanation tonometry.</li>
                                    <li>Accuracy can be affected by corneal abnormalities, poor fixation, or very high, irregular pressures.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                How to Perform Non-Contact Tonometry?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>The patient sits at the machine and rests their chin on the padded chin support and forehead against the bar.</li>
                                    <li>The patient is instructed to look directly into the device at a target light, keeping both eyes open.</li>
                                    <li>The doctor aligns the device with the patient’s eye using an automated system to center the camera on the pupil.</li>
                                    <li>The device releases a brief puff of air that shapes the cornea.</li>
                                    <li>a sensor measure how much the cornea flattens, calculating the intraocular pressure (IOP) in milliseconds.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                চোখের জন্যএনসিটি পরীক্ষাকি?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                নন-কন্টাক্ট টোনোমিটার (NCT) হলো চোখের চাপ পরীক্ষার একটি উদ্ভাবনী যন্ত্র, যা প্রধানত গ্লুকোমা শনাক্তকরণ এবং পর্যবেক্ষণের জন্য ব্যবহৃত হয় । এটি হলো ইন্ট্রাওকুলার প্রেসার (IOP) পরিমাপের একটি বহুল ব্যবহৃত পদ্ধতি , এবং এটি টপিক্যাল অ্যানেস্থেটিকের প্রয়োজন ছাড়াই গ্যাস্ট্রেক্টমি টোনোমিটার (GAT)-এর অনুরূপ নীতিতে কাজ করে।
                            </div>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                নন-কন্টাক্ট টোনোমিটার সুবিধা কি কি?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>ননকন্টাক্টটোনোমেট্রি:ননকন্টাক্ট (বাএয়ার-পাফ) টোনোমেট্রিতে রোগীর চোখ স্পর্শ করা হয় না।</li>
                                    <li>এক ঝলক বাতাস ব্যবহার করে আপনার কর্নিয়াকে সমতল করা হয় এবং এর মাধ্যমে ইন্ট্রাওকুলার প্রেশার (চোখের অভ্যন্তরীণ চাপ) পরিমাপ করা হয় ।</li>
                                    <li>এতেকোনোব্যথাবাঅস্বস্তিহয়না।</li>
                                    <li>শিশুদেরবাসংবেদনশীলরোগীদেরজন্যএটিখুবউপযোগী।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                পরীক্ষার প্রস্তুতি কিভাবে করা হয় ?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>এইপরীক্ষারজন্যচোখেরড্রপদিয়েচোখঅসাড় (numb) করারপ্রয়োজনহয়না,কারণএতেসরাসরিচোখেরসাথেকোনোকিছুরস্পর্শলাগেনা।</li>
                                    <li>আপনিটোনোমেট্রিমেশিনেরসামনেএকটিচেয়ারেবসবেন।আপনারথুতনিএবংকপালমেশিনেরসামনেরসাপোর্টেস্থিরভাবেরাখতেহবে।</li>
                                    <li>মেশিনথেকেআপনারচোখেরকর্নিয়ারদিকেএকঝাপটাবাতাসবা "এয়ারপাফ"পাঠানোহবে।</li>
                                    <li>এইবাতাসেরঝাপটাচোখেরকর্নিয়াকেসামান্যসমতল (flatten) করে,যামেশিনটিপরিমাপকরেচোখেরভেতরেরচাপনির্ধারণকরে।এই প্রক্রিয়াটি অত্যন্ত দ্রুত এবং ব্যথাহীন পদ্ধতি।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <div class="copyright-footer py-3 mt-auto w-100 position-relative z-3" style="background: #1C225C;"> 
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-12 text-center">
                    <span class="text-white small fw-bold">
                        © 2026 <a href="#" class="footer-link text-white text-decoration-none">DrishtiDan Eyecare Centre</a> <span class="mx-2">|</span> Designed by <a href="https://quesystems.in/" class="footer-link text-white text-decoration-none">Que Systems</a>
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>