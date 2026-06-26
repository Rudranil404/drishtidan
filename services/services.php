<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="../images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/services-style.css">
</head>
<body>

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
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <section class="services-interactive-section">
        <div class="blur-overlay"></div>
        
        <div class="container position-relative z-3">
            <div class="services-header pb-5">
                <h6 class="sub-title" style="text-align: center; font-style: italic;">Our Specialized Services</h6>
                <h2 class="main-title" style="text-align: center; font-style: italic;">Advanced Care for Your Well-being</h2>
            </div>
        </div>
        <br><br><br><br><br><br>
        <div class="pathway-container vertical-pathway" id="pathwayMap">
            <svg class="pathway-svg" preserveAspectRatio="none" viewBox="0 0 600 1400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="animated-path" d="M 300 50 C 450 200, 450 350, 300 500 C 150 650, 150 850, 300 1000 C 450 1150, 450 1300, 300 1400" stroke="url(#line-glow)" stroke-width="3" stroke-dasharray="10 10" />
                <defs>    
                    <linearGradient id="line-glow" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#001aff" />
                        <stop offset="50%" stop-color="#3bb2c1" />
                        <stop offset="100%" stop-color="#002fff" />
                    </linearGradient>
                </defs>
            </svg>

            <div class="service-node" id="node-optometry">
                <div class="node-circle">
                    <img src="../images/services/img1.jpg" alt="Comprehensive eye exams">
                </div>
                <div class="node-label">Comprehensive eye exams</div>
                <div class="service-popup">
                    <div class="hover-bridge"></div>
                    <div class="popup-content-box">
                        <h4 class="popup-title" style="padding-bottom: 10px;">Comprehensive eye exams</h4>
                        <p class="popup-desc" style="text-align: justify; font-style: italic;">Every patient coming to our centre is examined in depth for assessment of visual acuity, eye muscle movement, peripheral vision, and intra ocular pressure using the latest screening methods for vision assessment , slit lamp microscope and non-contact tonometer . Beyond vision correction, screening for eye diseases like glaucoma and cataracts and warning signs of systemic diseases like diabetes and high blood pressure also done as part of our consultation.
                        <br><br>
                        A detailed retina check can help to detect many systemic diseases like diabetes, high blood pressure, high cholesterol, metabolic diseases and occasionally  tumours. We suggest ,individuals with diabetes, a family history of eye disease, or symptoms like headaches or blurred vision should discuss a more frequent schedule for eye check up.
                    </p>
                    </div>
                    <div class="popup-actions-floating">
                        <a href="comprehensive-eye-exam.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-solid fa-info"></i></div>
                            <span class="btn-text">Know More</span>
                        </a>
                        <a href="comprehensive-eye-exam-media.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-regular fa-image"></i></div>
                            <span class="btn-text">Photos & Videos</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="service-node open-left" id="node-diabetic">
                <div class="node-circle">
                    <img src="../images/services/img2.jpg" alt="Diabetic Eye Care">
                </div>
                <div class="node-label">Diabetic Retinopathy Evalution</div>
                <div class="service-popup">
                    <div class="hover-bridge"></div>
                    <div class="popup-content-box">
                        <h4 class="popup-title">Diabetic Retinopathy Evalution</h4>
                        <p class="popup-desc" style="text-align: justify; font-style: italic;" > We advise a yearly check up of all diabetics as a preventive measure to rule out any diabetic retinopathy. Regular monitoring is done at our day care centre. A diabetic retinopathy check-up involves a dilated eye exam to check the back of your eye(retina)  for signs of damage. The exam may include a vision test, measurement of intraocular pressure, and possibly more advanced tests like Optical Coherence Tomography (OCT) and retinal imaging using fundus camera.
                        <br><br>
                        <span style="font-weight: bold; text-decoration: underline; font-style: italic;">KNOWLEDGE</span>
                        <br><br>
                        বাংলায় "Diabetic Retinopathy" বলতে বোঝায় ডায়াবেটিক রেটিনোপ্যাথি। এটি ডায়াবেটিসের একটি জটিলতা, যেখানে উচ্চ রক্তে শর্করার কারণে চোখের পিছনের আলো-সংবেদনশীল অংশ রেটিনার রক্তনালীগুলি ক্ষতিগ্রস্ত হয়, যা শেষ পর্যন্ত গুরুতর দৃষ্টি সমস্যা বা অন্ধত্বের কারণ হতে পারে। এই রক্তনালীগুলি ফুলে যেতে পারে এবং লিক হতে পারে। অথবা বন্ধ হয়ে যেতে পারে, যার ফলে রক্ত চলাচল বন্ধ হয়ে যায়। কখনও কখনও অস্বাভাবিক, নতুন রক্তনালীগুলি রেটিনার উপর গজায়। এই সমস্ত পরিবর্তন আপনার দৃষ্টিশক্তি কেড়ে নিতে পারে।
                    </p>
                    </div>
                    <div class="popup-actions-floating">
                        <a href="diabetic-retinopathy.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-solid fa-info"></i></div>
                            <span class="btn-text">Know More</span>
                        </a>
                        <a href="diabetic-retinopathy-media.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-regular fa-image"></i></div>
                            <span class="btn-text">Photos & Videos</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="service-node" id="node-glaucoma">
                <div class="node-circle">
                    <img src="../images/services/img3.jpg" alt="Glaucoma Treatment">
                </div>
                <div class="node-label">Glaucoma Treatment</div>
                <div class="service-popup">
                    <div class="hover-bridge"></div>
                    <div class="popup-content-box">
                        <h4 class="popup-title">Glaucoma Treatment</h4>
                        <p class="popup-desc" style="text-align: justify; font-style: italic;">Every patient attending OPD at our centre ,is screened for glaucoma as a part of the routine examination. We use a non-contact tonometer ,I care tonometer to check eye pressure ,and the Goldman’s Applanation tonometer, which is the gold standard, to follow up and monitor intra ocular pressures.
                        <br> <br>
                        Our advanced glaucoma diagnostics include Automated perimetry,OCT imaging to visualize the anterior chamber angles, Optical coherence tomography (OCT) of the retinal nerve fibre. These diagnostic procedures help to analise damage by glaucoma which can detect any early sign of damage at the earliest way before it can manifest as a visual defect
                    </p>
                    </div>
                    <div class="popup-actions-floating">
                        <a href="glaucoma-treatment.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-solid fa-info"></i></div>
                            <span class="btn-text">Know More</span>
                        </a>
                        <a href="glaucoma-treatment-media.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-regular fa-image"></i></div>
                            <span class="btn-text">Photos & Videos</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="service-node open-left" id="node-macular">
                <div class="node-circle">
                    <img src="../images/services/ROP.jpg" alt="Macular Degeneration">
                </div>
                <div class="node-label">Retinopathy of Prematurity Screening</div>
                <div class="service-popup">
                    <div class="hover-bridge"></div>
                    <div class="popup-content-box">
                        <h4 class="popup-title">Retinopathy of Prematurity Screening</h4>
                        <p class="popup-desc"style="text-align: justify; font-style: italic;" >On a regular basis, retina screening of premature babies to detect Retinopathy of Prematurity is done at our centre. A detailed eye examination including anterior chamber exam,pupil reactions and fundus visualization with retina camera can detect the disease early and prevent blindness. Diagnosis is made by an ophthalmologist during an eye exam, and while mild cases resolve on their own, severe ROP is treated with injections, laser therapy, or surgery to prevent vision loss.</p>
                    </div>
                    <div class="popup-actions-floating">
                        <a href="retinopathy-of-prematurity.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-solid fa-info"></i></div>
                            <span class="btn-text">Know More</span>
                        </a>
                        <a href="retinopathy-of-prematurity-media.php" class="floating-btn">
                            <div class="icon-wrapper"><i class="fa-regular fa-image"></i></div>
                            <span class="btn-text">Photos & Videos</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nodes = document.querySelectorAll('.service-node');
            const section = document.querySelector('.services-interactive-section');
            const pathwayMap = document.getElementById('pathwayMap');

            nodes.forEach(node => {
                node.addEventListener('mouseenter', () => {
                    // Activate blur mode
                    section.classList.add('is-focused');
                    pathwayMap.classList.add('focus-mode');
                    node.classList.add('active-node');
                });
                node.addEventListener('mouseleave', () => {
                    // Remove blur mode
                    section.classList.remove('is-focused');
                    pathwayMap.classList.remove('focus-mode');
                    node.classList.remove('active-node');
                });
            });
        });
    </script>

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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (window.innerWidth > 991) {
                const section = document.querySelector('.services-interactive-section');
                const svgLine = document.querySelector('.pathway-svg');
                const nodesParallax = document.querySelectorAll('.service-node');

                let targetX = 0, targetY = 0;
                let currentX = 0, currentY = 0;
                let isAnimating = false;

                section.addEventListener('mousemove', function(e) {
                    // Dampen sensitivity
                    targetX = (window.innerWidth / 2 - e.pageX) / 80;
                    targetY = (window.innerHeight / 2 - e.pageY) / 80;
                    
                    if (!isAnimating) {
                        isAnimating = true;
                        requestAnimationFrame(smoothParallax);
                    }
                });

                function smoothParallax() {
                    currentX += (targetX - currentX) * 0.08;
                    currentY += (targetY - currentY) * 0.08;

                    // Round to 1 decimal to stop sub-pixel screen vibration
                    const x = Number(currentX.toFixed(1));
                    const y = Number(currentY.toFixed(1));

                    // Use translate3d to force hardware (GPU) acceleration
                    svgLine.style.transform = `translate3d(${x * -0.5}px, ${y * -0.5}px, 0)`;

                    nodesParallax.forEach((node, index) => {
                        const modifier = index % 2 === 0 ? 1 : -1;
                        const circle = node.querySelector('.node-circle');
                        
                        // Force KILL CSS transitions while moving to stop conflict
                        circle.style.transition = "none"; 
                        circle.style.transform = `translate3d(${x * modifier * 0.8}px, ${y * modifier * 0.8}px, 0)`;
                    });

                    if (Math.abs(targetX - currentX) > 0.05 || Math.abs(targetY - currentY) > 0.05) {
                        requestAnimationFrame(smoothParallax);
                    } else {
                        isAnimating = false;
                    }
                }

                section.addEventListener('mouseleave', function() {
                    targetX = 0;
                    targetY = 0;
                    if (!isAnimating) {
                        isAnimating = true;
                        requestAnimationFrame(smoothParallax);
                    }
                    
                    // Turn CSS transitions back on for the hover effects
                    nodesParallax.forEach(node => {
                        const circle = node.querySelector('.node-circle');
                        setTimeout(() => {
                            circle.style.transition = "border-color 0.3s ease, box-shadow 0.3s ease";
                        }, 50);
                    });
                });
            }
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
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nodes = document.querySelectorAll('.service-node');
        const section = document.querySelector('.services-interactive-section');
        const pathwayMap = document.getElementById('pathwayMap');

        nodes.forEach(node => {
            node.addEventListener('mouseenter', () => {
                // Activate blur mode
                section.classList.add('is-focused');
                pathwayMap.classList.add('focus-mode');
                node.classList.add('active-node');
                
                // NEW: Tell the whole page we are in focus mode
                document.body.classList.add('service-focus-active'); 
            });
            node.addEventListener('mouseleave', () => {
                // Remove blur mode
                section.classList.remove('is-focused');
                pathwayMap.classList.remove('focus-mode');
                node.classList.remove('active-node');
                
                // NEW: Remove page focus mode
                document.body.classList.remove('service-focus-active'); 
            });
        });
    });
</script>
</body>
</html>