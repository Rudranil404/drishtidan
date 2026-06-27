<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hypertensive Retinopathy | DrishtiDan Eyecare</title>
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

    <!-- Main FAQ Content Starts Here -->
    <main class="container my-5 flex-grow-1">
        <h1 class="text-center faq-title mb-4">Hypertensive Retinopathy</h1>
        
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10 text-center">
                <!-- Added Image as requested -->
                <img src="../../images/services/bg.jpeg" alt="Hypertensive Retinopathy" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 350px; object-fit: cover; width: 100%;">
                
                <p class="lead text-muted text-center" style="font-size: 1.1rem; line-height: 1.8;">
                    Hypertensive retinopathy is damage to the tiny blood vessels in the retina caused by chronic or severe high blood pressure. Because it is typically asymptomatic in its early stages, it is usually detected during routine eye exams. If left unmanaged, it can lead to permanent vision loss. Taking pictures of your retina optical coherence tomography and other forms of retinal imaging.<br><br>
                    When your blood pressure is too high, the retina’s blood vessel walls may thicken. This may cause your blood vessels to become narrow, which then restricts blood from reaching the retina. In some cases, the retina becomes swollen. Over time, high blood pressure can cause damage to the retina’s blood vessels, limit the retina’s function, and put pressure on the optic nerve, causing vision problems.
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
                                What is hypertensive retinopathy?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Hypertensive retinopathy is a progressiveTrusted Source medical condition that can lead to vision loss. It happens when high blood pressure damages delicate blood vessels found in the light-sensitive tissue at the back of the eye, or retina.The damage can cause the blood vessels to leak blood and fluid, potentially resulting in vision loss.
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                What are the Grades of Retinopathy?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>Grade 1:</strong> Mild narrowing of the retinal arteries. There are generally no visual symptoms.</li>
                                    <li><strong>Grade 2:</strong> Arterial narrowing with "AV nicking" (where hardened arteries compress the veins they cross). No noticeable symptoms, but signals increasing risk to the heart and brain.</li>
                                    <li><strong>Grade 3:</strong> Retinal swelling, "cotton-wool spots" , and flame-shaped hemorrhages. Symptoms like blurred vision and headaches may begin to appear.</li>
                                    <li><strong>Grade 4:</strong> Severe damage that includes swelling of the optic nerve (papilledema). This is a hypertensive emergency that can cause profound vision loss.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                What are the risk factors of Hypertensive Retinopathy?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                High blood pressure,Pre-existing cardiovascular disease, high cholesterol, diabetes, and chronic kidney disease.<br>
                                Advancing age, obesity, family history of hypertension, and specific genetic predispositions that affect blood vessel structure.<br>
                                Smoking, a diet high in salt and saturated fats, excessive alcohol consumption.<br>
                                Hypertensive retinopathy in pregnancy is primarily caused by elevated blood pressure, notably in preeclampsia or chronic hypertension.
                            </div>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                What are the Symptoms of Retinopathy?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                In the early or moderate stages (Grades 1 and 2), you generally will not feel any pain or have vision problems. As the disease progresses to Grades 3 and 4, you may experience:
                                <ul>
                                    <li>Blurred or reduced vision</li>
                                    <li>Double vision accompanied by headache.</li>
                                    <li>Sudden loss of vision</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                What are the Key Diagnostic Tools?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>Fundoscopy:</strong> After using dilating eye drops, doctor uses a special lens and light to view the retina and optic nerve. Ultra widefield fundus camera (optos Daytona) can be used for better visualization and documentation. Signs to look for-
                                    <br>-Arteriolar narrowing (thickened or stiffened arteries)
                                    <br>-Arteriovenous (AV) nicking, where a hardened artery pinches a vein
                                    <br>-Flame-shaped hemorrhages and cotton-wool spots
                                    <br>-Papilledema, or swelling of the optic disc, which signifies severe or malignant hypertension</li>
                                    <li><strong>Optical Coherence Tomography (OCT):</strong> It rovides high-resolution, cross-sectional imaging of the retina to detect hidden fluid leaks or retinal swelling.</li>
                                    <li><strong>Fluorescein Angiography (FA):</strong> This procedure involves injecting a contrast dye into the bloodstream to highlight and map blood flow blockages or vessel leaks.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                What you can do to prevent Hypertensive Retinopathy?
                            </button>
                        </h2>
                        <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Preventing hypertensive retinopathy centers entirely on controlling systemic blood pressure to protect the delicate blood vessels in your eyes. If you have high blood pressure, schedule an eye exam with an eye care professional at least once a year. Dilated eye exams are the only way to detect early, asymptomatic retinal damage. Because hypertensive retinopathy usually presents without symptoms in its early stages, routine eye exams are essential. If you are experiencing sudden vision changes, severe headaches, or eye pain, seek medical care immediately, as this can indicate a hypertensive emergency.
                            </div>
                        </div>
                    </div>

                    <!-- Question 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                হাইপারটেনসিভ রেটিনোপ্যাথি অর্থ কি?
                            </button>
                        </h2>
                        <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                হাইপারটেনসিভ রেটিনোপ্যাথি হল দীর্ঘস্থায়ী ও অনিয়ন্ত্রিত উচ্চ রক্তচাপের কারণে চোখের ভেতরের পিছনের অংশে থাকা রেটিনা (Retina) ক্ষতিগ্রস্ত হওয়ার একটি অবস্থা।<br><br>
                                হাইপারটেনসিভ রেটিনোপ্যাথিতে, উচ্চ রক্তচাপ আপনার রেটিনায় স্বাভাবিক রক্ত ​​​​প্রবাহকে ব্যাহত করে। আপনার রেটিনার প্রতিদিনের কাজ করার জন্য পর্যাপ্ত রক্তের প্রয়োজন। সঠিক রক্ত ​​​​প্রবাহের অভাব আপনার রেটিনার বিভিন্ন অংশকে ক্ষতিগ্রস্ত করে, যার ফলে দৃষ্টিশক্তি হ্রাস এবং অন্যান্য জটিলতা দেখা দিতে পারে।<br><br>
                                উচ্চ রক্তচাপের কারণে চোখের রক্তনালীগুলো সংকুচিত হয়ে যায় এবং দেয়াল পুরু হয়ে যায়, যা সময়মতো চিকিৎসা না করালে স্থায়ী দৃষ্টিশক্তি হারানোর কারণ হতে পারে।
                            </div>
                        </div>
                    </div>

                    <!-- Question 8 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                হাইপারটেনসিভ রেটিনোপ্যাথির কারণ কী?
                            </button>
                        </h2>
                        <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                দীর্ঘ সময় ধরে উচ্চ রক্তচাপ থাকলে হাইপারটেনসিভ রেটিনোপ্যাথি হয়। আপনার রেটিনার রক্তনালীতে চাপ বেড়ে গেলে, সেই নালীগুলো স্বাভাবিকের চেয়ে বেশি সময় ধরে সংকুচিত হয়ে থাকে।এই অস্বাভাবিক সংকোচনের ফলে রক্তনালীর মুখ সরু হয়ে যায় এবং রেটিনায় রক্তপ্রবাহ সীমিত হয়ে পড়ে। একটি রক্তনালী তার পুরো দৈর্ঘ্য জুড়েই সংকুচিত হতে পারে। অথবা, এটি কেবল একটি নির্দিষ্ট বিন্দুতে সংকুচিত হতে পারে।সময়ের সাথে সাথে আপনার রেটিনার রক্তনালীগুলো শক্ত ও পুরু হয়ে যায়, ফলে রক্ত ​​চলাচল আরও কঠিন হয়ে পড়ে।<br><br>
                                ক্রমাগত উচ্চ রক্তচাপ আপনার রক্তনালীগুলোকে আরও ক্ষতিগ্রস্ত করে, যার ফলে দৃষ্টিশক্তি হ্রাসের মতো জটিলতা দেখা দেয়।হাইপারটেনসিভ রেটিনোপ্যাথি প্রায়শই প্রাথমিক পর্যায়ে লক্ষণহীন থাকে, যার ফলে প্রাথমিকভাবে রোগ নির্ণয়ের জন্য নিয়মিত চোখ পরীক্ষা অপরিহার্য হয়ে পড়ে।
                            </div>
                        </div>
                    </div>

                    <!-- Question 9 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading9">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                হাইপারটেনসিভ রেটিনোপ্যাথির ঝুঁকি কী কী?
                            </button>
                        </h2>
                        <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>অনিয়ন্ত্রিত উচ্চ রক্তচাপ</li>
                                    <li>উচ্চ রক্তচাপের সময়কাল যাদের ৫ থেকে ১০ বছরের বেশি সময় ধরে হাইপারটেনশন বা উচ্চ রক্তচাপের সমস্যা রয়েছে, তাদের রেটিনোপ্যাথি হওয়ার ঝুঁকি অনেক বেশি থাকে।</li>
                                    <li>বয়স বাড়ার সাথে সাথে রক্তনালীগুলো দুর্বল হয়ে পড়ে, বিশেষ করে ৫০ বা তার বেশি বয়সের ব্যক্তিদের ক্ষেত্রে এই ঝুঁকি বৃদ্ধি পায়।</li>
                                    <li>ডায়াবেটিসের রোগীদের হাইপারটেনসিভ রেটিনোপ্যাথি হওয়ার ঝুঁকি সাধারণ মানুষের চেয়ে বেশি থাকে।</li>
                                    <li>ধূমপান রেটিনোপ্যাথির ঝুঁকি বাড়ায়।</li>
                                    <li>অতিরিক্ত ওজন এবং শারীরিক পরিশ্রমহীন জীবনযাত্রা রক্তচাপ বাড়িয়ে দেয় এবং চোখের সমস্যার ঝুঁকি তৈরি করে।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 10 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading10">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                হাইপারটেনসিভ রেটিনোপ্যাথির প্রধান উপসর্গসমূহ কী কী?
                            </button>
                        </h2>
                        <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>দৃষ্টিশক্তি ক্রমশ ঝাপসা হয়ে যাওয়া বা কমে যাওয়া।</li>
                                    <li>হঠাৎ করেই দৃষ্টিশক্তির ব্যাঘাত, যেমন আলোর দাগ বা ঝলকানি দেখা</li>
                                    <li>এক বা উভয় চোখে হঠাৎ দৃষ্টিশক্তি হ্রাস</li>
                                    <li>তীব্র মাথাব্যথার সাথে দৃষ্টি পরিবর্তন</li>
                                </ul>
                                প্রাথমিক পর্যায়ে এই রোগের কোনো উপসর্গ থাকে না। রোগটি বাড়তে থাকলে চোখে কিছু লক্ষণ দেখা যায়।
                            </div>
                        </div>
                    </div>

                    <!-- Question 11 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading11">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                হাইপারটেনসিভ রেটিনোপ্যাথির লক্ষণগুলো কী কী?
                            </button>
                        </h2>
                        <div id="collapse11" class="accordion-collapse collapse" aria-labelledby="heading11" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                হাইপারটেনসিভ রেটিনোপ্যাথির লক্ষণগুলো আপনি নিজে থেকে দেখতে পারেন না, কিন্তু আপনার চক্ষু বিশেষজ্ঞ পরীক্ষা এবং ইমেজিং টেস্টের মাধ্যমে সেগুলো খুঁজে দেখবেন।
                                <ul class="mt-2">
                                    <li>ক্ষুদ্র রক্তনালী সরু হয়ে যাওয়া।</li>
                                    <li>ছোট, হলদে-সাদা বা ধূসর-সাদা দাগ যা দেখতে কিছুটা মেঘের মতো</li>
                                    <li>ধমনিকাগুলোর প্রাচীর পুরু হয়ে যাওয়া।</li>
                                    <li>ক্ষতিগ্রস্ত রক্তনালী থেকে নিঃসৃত চর্বি ও প্রোটিন দ্বারা গঠিত হলুদ দাগ।</li>
                                    <li>চোখের ছোট ছোট রক্তনালী ফেটে রক্তক্ষরণ হওয়া</li>
                                    <li>অপটিক ডিস্কের ফোলাভাব ( প্যাপিলিডিমা )।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 12 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading12">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                হাইপারটেনসিভ রেটিনোপ্যাথির ডায়াগনসটিক পরীক্ষাগুলো কী কী?
                            </button>
                        </h2>
                        <div id="collapse12" class="accordion-collapse collapse" aria-labelledby="heading12" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>ফান্ডোস্কোপি:</strong> এটি একটি গুরুত্বপূর্ণ পরীক্ষা যেখানে একটি চক্ষু সংক্রান্ত যন্ত্র ব্যবহার করে রেটিনা দেখেন এবং ফোলাভাব, রক্তপাত, বা রক্তনালী সংকুচিত হওয়ার মতো পরিবর্তনগুলি মূল্যায়ন কর যায়।</li>
                                    <li><strong>ফ্লুরেসসিন অ্যাঞ্জিওগ্রাফি:</strong> এই ইমেজিং পরীক্ষায় রেটিনায় রক্ত ​​প্রবাহ কল্পনা করতে এবং কোনও অস্বাভাবিকতা সনাক্ত করতে রক্তপ্রবাহে একটি রঞ্জক পদার্থ ইনজেকশন দেওয়া হয়।</li>
                                    <li><strong>অপটিক্যাল কোহেরেন্স টমোগ্রাফি (OCT):</strong> এই নন-ইনভেসিভ ইমেজিং কৌশলটি রেটিনার ক্রস-সেকশনাল ছবি প্রদান করে, যা রেটিনার স্তর এবং যেকোনো ফোলাভাব সম্পর্কে বিস্তারিত মূল্যায়ন করার অনুমতি দেয়।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Question 13 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading13">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                                হাইপারটেনসিভ রেটিনোপ্যাথি প্রতিরোধের কৌশল কী কী?
                            </button>
                        </h2>
                        <div id="collapse13" class="accordion-collapse collapse" aria-labelledby="heading13" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                হাইপারটেনসিভ রেটিনোপ্যাথি একটি গুরুতর অবস্থা যা চিকিৎসা না করা হলে দৃষ্টিশক্তির উল্লেখযোগ্য ক্ষতির কারণ হতে পারে। কার্যকর ব্যবস্থাপনা এবং প্রতিরোধের জন্য এর কারণ, লক্ষণ এবং চিকিৎসার বিকল্পগুলি বোঝা অত্যন্ত গুরুত্বপূর্ণ। প্রাথমিক সনাক্তকরণ এবং হস্তক্ষেপের জন্য নিয়মিত চোখ পরীক্ষা এবং রক্তচাপ পর্যবেক্ষণ অপরিহার্য।<br><br>
                                নিয়মিত রক্তচাপ পর্যবেক্ষণ এবং চোখের পরীক্ষা উচ্চ রক্তচাপ এবং রেটিনার পরিবর্তনগুলি প্রাথমিক পর্যায়ে সনাক্ত করতে সাহায্য করতে পারে।ধূমপান ত্যাগ করা এবং অ্যালকোহল গ্রহণ সীমিত করা উচ্চ রক্তচাপের ঝুঁকি উল্লেখযোগ্যভাবে হ্রাস করতে পারে।<br><br>
                                উচ্চ রক্তচাপ থাকলে প্রতি বছর অন্তত একবার একজন চক্ষু বিশেষজ্ঞের (Ophthalmologist) পরামর্শ নিন এবং চোখের রেটিনা পরীক্ষা করান। চোখের পরীক্ষা শুরুতেই রক্তনালীর পরিবর্তন বা ক্ষতি সনাক্ত করতে সাহায্য করে।চোখের স্বাস্থ্য সম্পর্কে সচেতন এবং সক্রিয় থাকার মাধ্যমে, ব্যক্তিরা উচ্চ রক্তচাপজনিত রেটিনোপ্যাথির ঝুঁকি কমাতে পারে এবং আগামী বছর ধরে তাদের দৃষ্টিশক্তি বজায় রাখতে পারে।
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