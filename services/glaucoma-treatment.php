<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glaucoma Treatment | DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/comp-exam-composite.css">
    <style>
        body {
            background-color: #f0ffef !important;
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

    <!-- Navigation (SERVICES is active) -->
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
            <h1 class="main-article-title" style="color: #8400ff;">Glaucoma<br>Treatment</h1>
            <p class="intro-text" style="color: #51ff00;">
                গ্লুকোমা (Glaucoma) হলো চোখের এক প্রকার রোগ, যা অপটিক স্নায়ুকে ক্ষতিগ্রস্ত করে এবং দৃষ্টিশক্তি হ্রাস বা অন্ধত্বের কারণ হতে পারে, কারণ এই স্নায়ু রেটিনা থেকে মস্তিষ্কে চোখের তথ্য সরবরাহ করে। এই রোগটি চোখের ভিতরে অতিরিক্ত চাপের কারণে ঘটে, যাকে ইন্ট্রাওকুলার প্রেসার (Intraocular Pressure) বলা হয়, তবে সাধারণ চাপেও গ্লুকোমা হতে পারে। প্রাথমিক পর্যায়ে গ্লুকোমার লক্ষণ খুব কম বা কোনো লক্ষণ থাকে না, তাই দৃষ্টিশক্তি ধীরে ধীরে হ্রাস পায়। গ্লুকোমার কারণে দৃষ্টিশক্তি কমে গেলে তা স্থায়ীভাবে কমে।
            </p>
        </div>

        <div class="row align-items-center mb-5" style="color: #ac0072;">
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
                    গ্লুকোমা অনেক প্রকারের হয় যেমন ওপেন অ্যাঙ্গেল গ্লুকোমা, ক্লোজড অ্যাঙ্গেল গ্লুকোমা, নরমাল টেনশন গ্লুকোমা অন্যতম 
                </p>
                <p class="article-text">
                    ওপেন অ্যাঙ্গেল গ্লুকোমা ধীরে ধীরে হয় ফলে চোখে ব্যথা অনুভূত হয় না। চিকিৎসা না করালে প্রথমে পার্শ্বীয় দৃষ্টি, তারপর কেন্দ্রীয় দৃষ্টি নষ্ট হয়ে অন্ধত্ব বরণ করতে হয়।ক্লোজড অ্যাঙ্গেল গ্লুকোমা ধীরে ধীরে বা হঠাৎ করে হতে পারে। এর লক্ষণগুলো হলো চোখে তীব্র ব্যথা, চোখ লাল হয়ে যাওয়া, ঝাপসা দৃষ্টি, চোখের মণি বা তারারন্ধ্র বড়ো হয়ে যাওয়া, বমিভাব।
                </p>
                <p class="article-text">
                    এই রোগের ঝুঁকির মধ্যে রয়েছে চোখের অভ্যন্তরীণ চাপ (intraocular pressure) বেড়ে যাওয়া, পরিবারের অন্য সদস্যের এই রোগ থাকা, উচ্চ রক্তচাপ, অতিস্থুলতা ইত্যাদি।তবে চোখের চাপ স্বাভাবিক থাকলেও গ্লুকোমা হতে পারে যেমন নরমাল-টেনশন গ্লুকোমা।
                </p>
                <p class="article-text">
                    গ্লুকোমা নির্ণয়ের জন্য একটি সম্পূর্ণ চক্ষু পরীক্ষা করা হয়, যার মধ্যে টোনোমেট্রি (চোখের অভ্যন্তরীণ চাপ পরিমাপ), পেরিমেট্রি (দৃষ্টি ক্ষেত্র পরীক্ষা), অপটিক নার্ভ মনিটরিং (অপটিক স্নায়ুর ক্ষতি পর্যবেক্ষণ), প্যাচিমেট্রি (কর্নিয়ার পুরুত্ব পরিমাপ), এবং গনিস্কোপি (চোখের ড্রেনেজ কোণ পরীক্ষা) অন্তর্ভুক্ত। 
                </p>
            </div>
        </div>

        <!-- Bottom Full Width Text -->
        <div class="row" style="color: #ac0072;">
            <div class="col-12">
                <p class="article-text">
                    রোগের প্রাথমিক অবস্থায় চিকিৎসা শুরু করলে দৃষ্টিশক্তি অটুট রাখা সম্ভব।[ওষুধের মাধ্যমে চোখের চাপ স্বাভাবিক রাখা হয়। এছাড়া কিছুক্ষেত্রে লেজারের মাধ্যমে চিকিৎসা দেয়া যায়। ওষুধে ভালো না হলে বিভিন্ন সার্জিক্যাল পদ্ধতি ব্যবহার করা হয়।প্রাথমিক পর্যায়ে সনাক্ত হলে এবং উপযুক্ত চিকিৎসার মাধ্যমে গ্লুকোমার অগ্রগতি রোধ করা সম্ভব।
                </p>
                <p class="article-text">
                    Glaucoma is a group of eye diseases that damage the optic nerve, which carries visual information to the brain, often due to increased intraocular pressure (IOP). This damage can lead to irreversible vision loss and blindness over time.
                </p>
                <p class="article-text">
                    <strong style="color: #001aff;">Who Is at Risk for Glaucoma?</strong> <br>
                    Some people have a higher than normal risk of getting glaucoma. 
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have high intra ocular pressure
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have had an eye injury
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	use long-term steroid medications
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have corneas that are thin in the center
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have thinning of the optic nerve
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have diabetes,  high blood pressure 
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	people over age 40
                </p>
                <p class="article-text" style="margin-left: 1rem;">
                    •	have a family history of glaucoma
                </p>
                <p class="article-text">
                    <strong style="color: #001aff;">What are the Types of glaucoma?</storng>
                    </strong><br><br><strong style="color: #001aff;">Open-angle glaucoma :</strong> This is the most common type of glaucoma. It happens gradually. With open-angle glaucoma, there are no warning signs or obvious symptoms in the early stages. Most people with open-angle glaucoma do not notice any change in their vision until the damage is quite severe. This is why glaucoma is called the “silent thief of sight.” Having regular eye exams can help your ophthalmologist find this disease before you lose vision.
                    <br><br>
                    <strong style="color: #001aff;">Angle-closure glaucoma :</storng> </strong>
                    This type happens when someone’s iris is very close to the drainage angle in their eye. When the drainage angle gets completely blocked, eye pressure rises very quickly. This is called an acute attack. It is a true eye emergency.  Some early symptoms of an attack may include blurred vision, halos, mild headaches or eye pain  An attack of angle-closure glaucoma includes the following:
                    <BR> 
                    <p class="article-text" style="margin-left: 1rem;">
                    •	severe pain in the eye or forehead
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	redness of the eye
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	decreased vision or blurred vision
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                       •	seeing rainbows or halos
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	headache
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	nausea
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	vomiting
                    </p>
                    <p class="article-text">
                        <strong style="color: #001aff;">Normal tension glaucoma:</strong>People with "normal tension glaucoma" have intra ocular pressure that is within normal ranges, but show signs of glaucoma, such as blind spots in their field of vision and optic nerve damage.
                    </p>
                    <p class="article-text">
                        <strong style="color: #001aff;">Congenital glaucoma: </strong>It is a rare and serious condition that affects infants and causes high pressure in the eye due to an improperly developed drainage system, potentially leading to irreversible vision loss and blindness if untreated. Symptoms can include a cloudy cornea, a larger-than-normal eye, excessive tearing, and sensitivity to light.
                    </p>
                    <p class="article-text">
                        <strong style="color: #001aff;">Glaucoma Diagnosis</strong><br>The only sure way to diagnose glaucoma is with a complete eye exam.
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                    •	measure your intra ocular pressure
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	inspect your eye's drainage angle( OCT of anterior chamber angle)
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                       •	examine your optic nerve for damage(OCT RNFL)
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                       •	test your peripheral (side) vision(PERIMETRY)
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	take a picture or computer measurement of your optic nerve
                    </p>
                    <p class="article-text" style="margin-left: 1rem;">
                        •	measure the thickness of your cornea
                    </p>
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