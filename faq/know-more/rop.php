<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retinopathy of Prematurity | DrishtiDan Eyecare</title>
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
            background-color: #e7fff196 !important; /* Dark gray instead of black */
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

    <main class="container my-5 flex-grow-1">
        <h1 class="text-center faq-title mb-4">Retinopathy of Prematurity (ROP)</h1>
        
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <img src="../../images/services/ROP.jpg" alt="Retinopathy of Prematurity" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 350px; object-fit: cover; width: 100%;">
                
                <p class="lead text-muted text-center" style="font-size: 1.1rem; line-height: 1.8;">
                    Retinopathy of prematurity (ROP) is an eye disease in premature babies where abnormal blood vessels grow in the retina, leading to scarring, bleeding, and potential retinal detachment and blindness. Blood vessels in the eyes normally finish developing a few weeks before birth. An infant who is born early is exposed to many different things. Medicine, oxygen, bright lights, or temperature changes might affect how an eye’s blood vessels develop.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion faq-accordion" id="faqAccordion">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                রেটিনোপ্যাথি অফ প্রি ম্যাচিউরিটি (RETINOPATHY OF PREMATURITY) কাকে বলে?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                এটি এক ধরনের PROLIFERATIVE RETINOPATHY বা রেটিনার অসুখ যা সাধারণত সময়ের পূর্বে জন্মগ্রহণ করা শিশুদের হয়, যেখানে নতুন এবং অতিরিক্ত রক্তনালীর জালি তৈরি হয় রেটিনাতে।
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                কোন শিশুদের এটি নির্ধারণের পরীক্ষা করা আবশ্যক এবং কাদের ঝুঁকি বেশি?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>যাদের জন্মের সময় ওজন ১৫০০ গ্রামের কম।</li>
                                    <li>যাদের মাতৃগর্ভে থাকার ৩২ সপ্তাহ বা তার আগে জন্মগ্রহণ হয়।</li>
                                    <li>জন্মের সময় ওজন ১৫০০ থেকে ২০০০ গ্রাম কিন্তু জন্মের পরে অক্সিজেন দেওয়া হয়েছে।</li>
                                    <li>যেসব শিশুরা ফটো থেরাপি (PHOTO THERAPY) চিকিৎসা পায়।</li>
                                    <li>যেসব শিশুদের নবজাতক নিবিড় পরিচর্যা ইউনিট এ (NICU) ভর্তি রেখে পরিচর্যা করা হয়।</li>
                                    <li>গর্ভাবস্থায় মাতৃ স্বাস্থ্য সমস্যা যেমন ডায়াবেটিস, ঊর্ধ্ব রক্তচাপ এবং সংক্রমণ, ভূনের বিকাশকে প্রভাবিত করতে পারে এবং ROP ঝুঁকি বাড়াতে পারে।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                রেটিনার কি কি পরিবর্তন হয় এই রেটিনোপ্যাথিতে?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>STAGE 1 :</strong> এই পর্যায়ে একটি সাদা লাইন, ডিমারকেশন লাইন (Demarcation Line) তৈরি হয় সুস্থ এবং অসুস্থ রেটিনার সংযোগস্থলে অর্থাৎ রক্তনালীর সামান্য অস্বাভাবিক বৃদ্ধি ঘটে, যা সাধারণত চিকিৎসা ছাড়াই ঠিক হয়ে যায়।এতে দীর্ঘমেয়াদি দৃষ্টি সমস্যার ন্যূনতম ঝুঁকি থাকে।</li>
                                    <li><strong>STAGE 2 :</strong> এই পর্যায়ে লাইনটি উঁচু হয়ে সাদা বা গোলাপী ঢিপির মত (RIDGE formation) তৈরি হয় এবং তার উপর নতুন অতিরিক্ত রক্তনালী তৈরি হয়। অর্থাৎ রক্তনালীর অস্বাভাবিক বৃদ্ধি আরও বেশি। এই পর্যায়েও চিকিৎসা ছাড়া সেরে যাওয়ার সম্ভাবনা থাকে। রোগ সংক্রান্ত কোনো অগ্রগতি না হওয়া নিশ্চিত করার জন্য নিবিড় পর্যবেক্ষণ প্রয়োজন।</li>
                                    <li><strong>STAGE 3 :</strong> যখন ঢিপি থেকে আরো নতুন টিস্যু বেরিয়ে ভিট্রিয়াস (VITREOUS) এ চলে আসে। এই পর্যায়ে অগ্রগতি রোধ করার জন্য বেশিরভাগ ক্ষেত্রে চিকিৎসা প্রয়োজন হতে পারে। সঠিক সময়ে চিকিৎসা না করা হলে রেটিনা বিচ্ছিন্নতার ঝুঁকি থাকতে পারে।</li>
                                    <li><strong>STAGE 4 :</strong> রেটিনা যখন তার বাইরের আস্তরণ থেকে আংশিক আলাদা হতে শুরু করে বা খুলতে শুরু করে(RETINAL DETACHMENT)। দৃষ্টিশক্তি রক্ষা করার জন্য তাৎক্ষণিক চিকিৎসা প্রয়োজন।</li>
                                    <li><strong>STAGE 5 :</strong> সম্পূর্ণ রেটিনা যখন খুলে যায় (TOTAL RETINALDETACHMENT)। এই পর্যায়ে চিকিৎসা না হলে অন্ধত্ব দেখা যায়। এই পর্যায়ে অস্ত্রোপচারের বিশেষ প্রয়োজনীয়তা আছে।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                ROP এর তীব্রতা, এর অবস্থানের উপর কিভাবে নির্ভর করে?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                ROP কে রেটিনার অবস্থানের উপর ভিত্তি করে শ্রেণীবদ্ধ করা যায় যাকে ROP ZONE বলা হয়।
                                <ul>
                                    <li><strong>ZONE I:</strong> রেটিনার একদম কেন্দ্রস্থল যা অপটিক নার্ভের চারপাশে বেষ্টন করে রাখে। এই অবস্থান ROP দ্বারা আক্রান্ত হলে তীব্র দৃষ্টিশক্তি হ্রাসের ঝুঁকি সবথেকে বেশি থাকে।</li>
                                    <li><strong>ZONE II:</strong> রেটিনার মধ্যবর্তী অঞ্চল যা ZONEI এর চারপাশে এবং বাইরের দিকে থাকে, সাধারণত ROP বিকাশের জন্য এটি একটি সাধারণ স্থান।</li>
                                    <li><strong>ZONE III:</strong> রেটিনার পেরিফেরাল এলাকা যা ZONE II এর বাইরের দিকে থাকে, যেখানে ROP কম তীব্র এবং অনেক ক্ষেত্রে চিকিৎসা ছাড়া সেরে যাওয়ার সম্ভাবনা বেশি।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                কিভাবে এই রোগ নির্ধারণ সম্ভব?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                রেটিনার ছবি তুলে (RetCam) অথবা সঠিক পদ্ধতিতে রেটিনা পর্যবেক্ষণ (INDIRECT OPHTHALMOSCOPY) করে। প্রথম পর্যবেক্ষণ শিশুর তিন থেকে চার সপ্তাহ বয়সের মধ্যে করা বাঞ্ছনীয়। প্রাথমিক পরীক্ষা স্বাভাবিক থাকলেও দেরিতে শুরু হওয়া ROP সনাক্ত করার জন্য অথবা ROP অগ্রগতি সঠিক বিচারের জন্য ক্রমাগত ফলোআপের প্রয়োজন।
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                এই রোগের কি কি চিকিৎসা সম্ভব?
                            </button>
                        </h2>
                        <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>রেটিনার লেসার চিকিৎসা (RETINAL LASER)</li>
                                    <li>CRYOTHERAPY</li>
                                    <li>ANTI VEGF INJECTION</li>
                                    <li>রেটিনার সার্জারি (RETINA SURGERY)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                Risk Factors
                            </button>
                        </h2>
                        <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>Low birthweight (<1500 grams*)</li>
                                    <li>Gestational age of <32 weeks*</li>
                                    <li>High, unregulated oxygen at birth and/or fluctuations in oxygenation</li>
                                    <li>Poor postnatal growth</li>
                                    <li>Patients receiving PHOTOTHERAPY</li>
                                    <li>Respiratory distress syndrome, duration of mechanical ventilation considered risk factors for the development of ROP</li>
                                    <li>Hyperglycemia[13]</li>
                                    <li>Sepsis, White race, blood transfusion, and multiple birth.</li>
                                    <li>Proteinuria due to shared embryogenesis between retinal vascularity and renal function[</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                STAGES OF RETINOPATHY OF PREMATURITY
                            </button>
                        </h2>
                        <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Prior to the development of ROP in the premature infant, vascularization of the retina is "incomplete."
                                <br><br>
                                <strong>Stage 1: Demarcation Line:</strong> This line is thin and flat (in the retina plane) and separates the avascular retina anteriorly from the vascularized retina posteriorly.<br><br>
                                <strong>Stage 2: Ridge:</strong> The ridge arises from the demarcation line and has height and width, which extends above the plane of the retina. The ridge may change from white to pink and vessels may leave the plane of the retina posterior to the ridge to enter it. Small, isolated tufts of neovascular tissue lying on the surface of the retina, commonly called "popcorn," may be seen posterior to this ridge structure.<br><br>
                                <strong>Stage 3: Extraretinal Fibrovascular Proliferation:</strong> Intravitreal neovascularization, or that which extends from the ridge into the vitreous. This extraretinal proliferating tissue is continuous with the posterior aspect of the ridge, causing a ragged appearance as the proliferation becomes more extensive.<br><br>
                                <strong>Stage 4: Partial Retinal Detachment:</strong> Stage 4 retinal detachments are generally concave and most are circumferentially oriented. Retinal detachments usually begin at the point of fibrovascular attachment to the vascularized retina, and the extent of detachment depends on the amount of neovascularization present.They can be exudative or tractional.<br><br>
                                <strong>Stage 5: Total Retinal Detachment:</strong> Retinal detachments are generally tractional and usually funnel-shaped. The configuration of the funnel itself is used for subdivision of this stage, depending on if the anterior and posterior portions are open or narrowed closed-funnel detachment.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading9">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                Location
                            </button>
                        </h2>
                        <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                To define the location, 3 concentric zones were established based on the most posterior zone, as the retina may be vascularized to different extents in different regions of the retina (i.e., nasal vs temporal vs superior vs inferior). Since retinal vascular development proceeds from the optic nerve to the ora serrata, the zones are centered on the optic disc.
                                <br><br>
                                <strong>Zone I:</strong> The area defined by a circle centered on the optic nerve, the radius of which extends from the center of the optic disc to twice the distance from the center of the optic disc to the center of the macula.<br><br>
                                <strong>Zone II:</strong> The area extending centrifugally from the edge of zone I to a circle with a radius equal to the distance from the center of the optic disc to the nasal ora serrata.<br><br>
                                <strong>Zone III:</strong> The residual temporal crescent of retina anterior to zone II. By convention, zones II and III are considered to be mutually exclusive.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading10">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                Management & Follow-Up Intervals
                            </button>
                        </h2>
                        <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Preterm infants meeting screening criteria should have retinal exams performed by ophthalmologists with adequate training in ROP management. There is increasing use of obtaining retinal images by trained personnel or ophthalmologists.
                                <br><br>
                                Termination of acute retinal screening examinations is based on age and retinal findings. Examinations can be stopped in these cases:
                                <ul>
                                    <li>Retina is fully vascularized</li>
                                    <li>Zone III retinal vascularization without previous ROP in zones I or II (may need a confirmatory exam if PMA <35 weeks)</li>
                                    <li>PMA = 45 weeks and no type 1 ROP</li>
                                    <li>If previously treated with anti-VEGF injections, follow until at least PMA =65 weeks to avoid the risk of disease reactivation. Reactivation may occur after incomplete or complete regression of the original ROP and is seen more frequently after anti-VEGF treatment than after spontaneous regression.</li>
                                    <li>ROP has fully regressed (ensure there is no abnormal vascular tissue present that can reactivate and progress)</li>
                                </ul>
                                After acute retinal screening examinations are terminated, preterm infants should be seen within 4–6 months after discharge from the neonatal intensive care unit for vision development. Preterm infants are at increased risk for developing strabismus, amblyopia, high refractive error, cataract, and glaucoma.
                                <br><br>
                                <strong>Laser Photocoagulation</strong><br>
                                Laser photocoagulation treatment is currently recommended for the following (defined as "type 1" ROP):
                                <ul>
                                    <li>Zone I: any-stage ROP with plus disease or stage 3 ROP without plus disease</li>
                                    <li>Zone I: stage 3 ROP without plus disease</li>
                                    <li>Zone II: stage 2 or 3 ROP with plus disease</li>
                                </ul>
                                Eyes meeting these criteria should be treated as soon as possible, ideally within 72 hours.
                                <br><br>
                                <strong>Anti-VEGF Agents</strong><br>
                                Anti-VEGF treatment has shown promise for the treatment of stage 3 ROP with plus disease in zone I
                                <br><br>
                                <strong>Post-treatment Monitoring</strong><br>
                                Follow-up is recommended in 3–7 days following either laser photocoagulation or anti-VEGF injections to monitor for reductions in retinal dilation, tortuosity, and/or stage 3 ROP. Despite treatment, some eyes will progress. Stage 4 and 5 ROP may require vitreous surgery by a pediatric retina-trained surgeon.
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