<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diabetic Retinopathy | DrishtiDan Eyecare</title>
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
<body class="faq-info-page d-flex flex-column min-vh-100" style="">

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
        <h1 class="text-center faq-title mb-4">Diabetic Retinopathy</h1>
        
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <img src="../../images/services/bg.jpeg" alt="Hypertensive Retinopathy" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 350px; object-fit: cover; width: 100%;">
                <p class="lead text-muted text-center" style="font-size: 1.1rem; line-height: 1.8;">
                    বাংলায় "Diabetic Retinopathy" বলতে বোঝায় ডায়াবেটিক রেটিনোপ্যাথি। এটি ডায়াবেটিসের একটি জটিলতা, যেখানে উচ্চ রক্তে শর্করার কারণে চোখের পিছনের আলো-সংবেদনশীল অংশ রেটিনার রক্তনালীগুলি ক্ষতিগ্রস্ত হয়, যা শেষ পর্যন্ত গুরুতর দৃষ্টি সমস্যা বা অন্ধত্বের কারণ হতে পারে। এই রক্তনালীগুলি ফুলে যেতে পারে এবং লিক হতে পারে। অথবা বন্ধ হয়ে যেতে পারে, যার ফলে রক্ত ​​চলাচল বন্ধ হয়ে যায়। কখনও কখনও অস্বাভাবিক, নতুন রক্তনালীগুলি রেটিনার উপর গজায়। এই সমস্ত পরিবর্তন আপনার দৃষ্টিশক্তি কেড়ে নিতে পারে।
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion faq-accordion" id="faqAccordion">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                ডায়াবেটিক রেটিনোপ্যাথি হলে কী কী উপসর্গ হয়?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                আপনার ডায়াবেটিক রেটিনোপ্যাথি হতে পারে এবং আপনি তা জানেন না। কারণ প্রাথমিক পর্যায়ে প্রায়শই এর কোনও লক্ষণ থাকে না। কিন্তু অবস্থা আরও খারাপ হলে দৃষ্টি বিকৃত হতে পারে এবং চূড়ান্ত পর্যায়ে অন্ধত্বও হতে পারে।
                                <ul class="mt-2">
                                    <li>দৃষ্টি ঝাপসা হওয়া (Blurred vision)</li>
                                    <li>দৃষ্টিশক্তি থাকা যা কখনও কখনও ঝাপসা থেকে স্পষ্ট হয়ে যায়</li>
                                    <li>দৃষ্টিতে কালো দাগ বা ফ্লোটারস (Floaters), ভাসমানদের সংখ্যা বৃদ্ধি পাচ্ছে</li>
                                    <li>দৃষ্টিশক্তির কিছু অংশে আলো বা বস্তু দেখতে না পাওয়ার মতো ফাঁকা স্থান দেখা দিতে পারে।</li>
                                    <li>দৃষ্টির স্বাভাবিকতা কমে যেতে পারে যেমন কোনও বস্তু বাঁকা বা বিকৃত দেখা।</li>
                                    <li>রাতের দৃষ্টিশক্তি কম থাকা</li>
                                    <li>রঙগুলি বিবর্ণ বা ধুয়ে ফেলা হচ্ছে তা লক্ষ্য করা</li>
                                </ul>
                                ডায়াবেটিক রেটিনোপ্যাথির লক্ষণগুলি সাধারণত উভয় চোখকেই প্রভাবিত করে।
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                ডায়াবেটিক চোখের রোগের কী কী দুটি পর্যায়?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <strong>এনপিডিআর (নন-প্রোলিফারেটিভ ডায়াবেটিক রেটিনোপ্যাথি):</strong><br>
                                এটি ডায়াবেটিক চোখের রোগের প্রাথমিক পর্যায়। ডায়াবেটিসে আক্রান্ত অনেকেরই এটি থাকে। NPDR-এর মাধ্যমে, ক্ষুদ্র রক্তনালীগুলি লিক হয়ে যায়, যার ফলে রেটিনা ফুলে যায়। যখন ম্যাকুলা ফুলে যায়, তখন একে ম্যাকুলার এডিমা বলা হয়। ডায়াবেটিসে আক্রান্ত ব্যক্তিদের দৃষ্টিশক্তি হারানোর এটিই সবচেয়ে সাধারণ কারণ। কখনও কখনও এক্সুডেটস নামক ক্ষুদ্র কণা রেটিনায় তৈরি হতে পারে। এগুলি আপনার দৃষ্টিশক্তিকেও প্রভাবিত করতে পারে। যদি আপনার NPDR থাকে, তাহলে আপনার দৃষ্টি ঝাপসা হবে।
                                <br><br>
                                <strong>পিডিআর (প্রোলিফারেটিভ ডায়াবেটিক রেটিনোপ্যাথি):</strong><br>
                                পিডিআর হলো ডায়াবেটিক চোখের রোগের আরওউন্নত পর্যায়। এটি তখন ঘটে যখন রেটিনা নতুন রক্তনালী তৈরি করতে শুরু করে। একে নিউভাস্কুলারাইজেশন বলা হয়। এই ভঙ্গুর নতুন রক্তনালীগুলি প্রায়শই ভিট্রিয়াসে রক্তপাত করে। এই নতুন রক্তনালীগুলি দাগের টিস্যু তৈরি করতে পারে। দাগের টিস্যু ম্যাকুলার সমস্যা সৃষ্টি করতে পারে বা রেটিনা বিচ্ছিন্ন হতে পারে। পিডিআর খুবই গুরুতর, এবং আপনার কেন্দ্রীয় এবং পেরিফেরাল (পার্শ্বিক) দৃষ্টি উভয়ই কেড়ে নিতে পারে।
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                ডায়াবেটিক রেটিনোপ্যাথি রোগ নির্ণয় কিভাবে সম্ভব?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                আপনার চোখের মণিকে প্রসারিত (প্রশস্ত) করার জন্য আপনার চোখে ড্রপ দেওয়া হবে। এটি আমাদের একটি বিশেষ লেন্সের মাধ্যমে আপনার চোখের ভেতরের অংশ দেখতে সাহায্য করবে।<br><br>
                                রেটিনা ঘনিষ্ঠভাবে দেখার জন্য অপটিক্যাল কোহেরেন্স টোমোগ্রাফি (OCT) করা হতে পারে। একটি মেশিন রেটিনা স্ক্যান করে এবং এর পুরুত্বের বিস্তারিত ছবি প্রদান করে। এটি আমাদের আপনার ম্যাকুলার ফোলাভাব খুঁজে পেতে এবং পরিমাপ করতে সাহায্য করে।<br><br>
                                ফ্লুরোসিন অ্যাঞ্জিওগ্রাফি বা OCT অ্যাঞ্জিওগ্রাফি আপনার ডাক্তারকে আপনার রেটিনার রক্তনালীতে কী ঘটছে তা দেখতে সাহায্য করে।<br><br>
                                আল্ট্রা ওয়াইড ফিল্ড (Ultra Wide Field)-এটি একটি বিশেষ প্রযুক্তি যা চোখের রেটিনার একটি বিশাল অংশকে একসঙ্গে ছবি হিসেবে ধারণ করতে পারে। রেটিনার একটি বড় অংশ (একসাথে প্রায় ১৮০ ডিগ্রি বা তার বেশি) ধারণ করে এমন ছবি নেওয়া হয়, যা চোখের রোগ নির্ণয়ে ব্যবহৃত হয়।
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                ডায়াবেটিক রেটিনোপ্যাথি কি দূর হতে পারে?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                আপনার চক্ষু বিশেষজ্ঞ আপনার চোখে কী দেখেন তার উপর ভিত্তি করে আপনার চিকিৎসা করা হবে। চিকিৎসার বিকল্পগুলির মধ্যে অন্তর্ভুক্ত থাকতে পারে:
                                <ul class="mt-2" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3"><strong>চিকিৎসা নিয়ন্ত্রণ:</strong><br> আপনার রক্তে শর্করা এবং রক্তচাপ নিয়ন্ত্রণ করলে দৃষ্টিশক্তি হ্রাস পাওয়া বন্ধ করা যায়। আপনার ডায়াবেটিস ডাক্তারের পরামর্শ অনুযায়ী ওষুধ খান। কখনও কখনও, ভালোভাবে শর্করা নিয়ন্ত্রণ করলে আপনার দৃষ্টিশক্তি কিছুটা ফিরিয়ে আনা সম্ভব।</li>
                                    <li class="mb-3"><strong>লেজার সার্জারি:</strong><br> রক্তনালী লিক হওয়া বন্ধ করতে লেজার সার্জারি ব্যবহার করা যেতে পারে। লেজার সার্জারি রক্তনালীগুলিকে সঙ্কুচিত করতে এবং তাদের পুনরায় বৃদ্ধি রোধ করতেও সাহায্য করতে পারে।</li>
                                    <li class="mb-3"><strong>অ্যান্টি-ভিইজিএফ ইনজেকশন:</strong><br> এই ওষুধটি চোখে ইনজেকশন (শট) দিয়ে দেওয়া হয়। ম্যাকুলার ফোলাভাব কমাতে স্টেরয়েড ওষুধ আরেকটি বিকল্প। এটি চোখে ইনজেকশন হিসাবেও দেওয়া হয়। অ্যান্টি-ভিইজিএফ ওষুধ ম্যাকুলার ফোলাভাব কমাতে, দৃষ্টিশক্তি হ্রাস করতে এবং সম্ভবত দৃষ্টিশক্তি উন্নত করতে সাহায্য করে।</li>
                                    <li><strong>ভিট্রেকটমি:</strong><br> যদি আপনার পিডিআর (PDR) উন্নত হয়, তাহলে আপনার চক্ষু বিশেষজ্ঞ ভিট্রেকটমি নামক অস্ত্রোপচারের পরামর্শ দিতে পারেন।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                ডায়াবেটিক রেটিনোপ্যাথি থেকে দৃষ্টিশক্তি হ্রাস রোধ করার উপায় কী কী?
                            </button>
                        </h2>
                        <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>যদি আপনার ডায়াবেটিস থাকে, তাহলে আপনার রক্তে শর্করার মাত্রা নিয়ন্ত্রণ করার বিষয়ে আপনার প্রাথমিক চিকিৎসা প্রদানকারী ডাক্তারের সাথে কথা বলুন। উচ্চ রক্তে শর্করার মাত্রা রেটিনার রক্তনালীগুলিকে ক্ষতিগ্রস্ত করে।</li>
                                    <li>আপনার উচ্চ রক্তচাপ বা কিডনির সমস্যা থাকলে এই সমস্যাগুলি পরিচালনা এবং চিকিৎসার উপায় সম্পর্কে আপনার ডাক্তারের সাথে পরামর্শ করুন।</li>
                                    <li>চোখের প্রসারিত পরীক্ষা করার জন্য নিয়মিত আপনার চক্ষু বিশেষজ্ঞের সাথে দেখা করুন। দৃষ্টিশক্তির কোনও সমস্যা লক্ষ্য করার আগেই ডায়াবেটিক রেটিনোপ্যাথি ধরা পড়তে পারে।</li>
                                    <li>যদি আপনি এক বা উভয় চোখে দৃষ্টি পরিবর্তন লক্ষ্য করেন, তাহলে অবিলম্বে আপনার চক্ষু বিশেষজ্ঞের সাথে যোগাযোগ করুন।</li>
                                    <li>ডায়াবেটিক রেটিনোপ্যাথির চিকিৎসা যত তাড়াতাড়ি সম্ভব করুন। দৃষ্টিশক্তি হ্রাস রোধ করার এটিই সর্বোত্তম উপায়।</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                                What is diabetic retinopathy?
                            </button>
                        </h2>
                        <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Diabetic retinopathy is an eye condition that can cause vision loss and blindness in people who have diabetes. It affects blood vessels in the retina (the light-sensitive layer of tissue in the back of your eye).
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                What are the symptoms?
                            </button>
                        </h2>
                        <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Early stages may have no symptoms. As the condition progresses, you may experience:
                                <ul class="mt-2">
                                    <li>Blurry or fluctuating vision</li>
                                    <li>Seeing dark spots or "floaters" in your vision</li>
                                    <li>Poor night vision</li>
                                    <li>Blank areas in your field of vision</li>
                                    <li>Seeing flashing lights</li>
                                    <li>Difficulty seeing colors</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                How it affects Retina?
                            </button>
                        </h2>
                        <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="heading8" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Over time, too much sugar in your blood causes damage to the tiny blood vessels that nourish the retina, cutting off its blood supply. In advanced stages of diabetic retinopathy, the eye tries to grow new blood vessels. These new blood vessels don't develop correctly and can leak or bleed easily.
                                <br><br>
                                <strong>Nonproliferative diabetic retinopathy:</strong> In this more common form of the condition, also called NPDR, new blood vessels aren't growing. Tiny bulges stick out from the walls of the smaller vessels, sometimes leaking fluid and blood into the retina. Larger retinal vessels can begin to swell and become irregular in width. Retinal blood vessel damage leads to a buildup of fluid, called edema. This happens in the center portion of the retina, called the macula. If macular edema affects vision, treatment may be needed to reduce swelling and prevent lasting vision loss.
                                <br><br>
                                <strong>Proliferative diabetic retinopathy:</strong> Diabetic retinopathy can get worse in this more severe type, also called PDR. Damaged blood vessels close off, causing the growth of new, irregular blood vessels in the retina. These new blood vessels can leak into the clear, jellylike matter that fills the center of your eye, called the vitreous.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading9">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                Key risk factors for diabetic retinopathy include-
                            </button>
                        </h2>
                        <div id="collapse9" class="accordion-collapse collapse" aria-labelledby="heading9" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>having diabetes for a long time</li>
                                    <li>poorly controlled blood sugar</li>
                                    <li>high blood pressure</li>
                                    <li>high cholesterol</li>
                                    <li>Pregnancy</li>
                                    <li>ethnicity (African American, Hispanic, or Native American)</li>
                                    <li>a family history of the condition,</li>
                                    <li>and certain genetic factors also increase risk.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading10">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                Diabetic Retinopathy Diagnosis?
                            </button>
                        </h2>
                        <div id="collapse10" class="accordion-collapse collapse" aria-labelledby="heading10" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Drops will be put in your eye to dilate (widen) your pupil. This allows your ophthalmologist to look through a special lens to see the inside of your eye.<br><br>
                                Your doctor may do optical coherence tomography (OCT) to look closely at the retina. A machine scans the retina and provides detailed images of its thickness. This helps your doctor find and measure swelling of your macula.<br><br>
                                Fluorescein angiography or OCT angiography helps your doctor see what is happening with the blood vessels in your retina. This shows if any blood vessels are blocked or leaking fluid. It also shows if any abnormal blood vessels are growing.<br><br>
                                Ultra-widefield imaging - Unlike traditional cameras that only capture a small central part of the retina, the Daytona captures over 80% of the retinal surface in a single image, including the periphery.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading11">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                Diabetic Retinopathy treatment?
                            </button>
                        </h2>
                        <div id="collapse11" class="accordion-collapse collapse" aria-labelledby="heading11" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Your treatment is based on what your ophthalmologist sees in your eyes. Treatment options may include:
                                <ul class="mt-2" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3"><strong>Medical control:</strong><br> Controlling your blood sugar and blood pressure can stop vision loss. Carefully follow the diet your nutritionist has recommended. Take the medicine your diabetes doctor prescribed for you. Sometimes, good sugar control can even bring some of your vision back.</li>
                                    <li class="mb-3"><strong>Medicine:</strong><br> One type of medication is called anti-VEGF medication. These include Avastin, Eylea, and Lucentis. Anti-VEGF medication helps to reduce swelling of the macula, slowing vision loss and perhaps improving vision. This drug is given by injections (shots) in the eye. Steroid medicine is another option to reduce macular swelling. This is also given as injections in the eye.</li>
                                    <li class="mb-3"><strong>Laser surgery:</strong><br> Laser surgery might be used to help seal off leaking blood vessels. This can reduce swelling of the retina. For severe proliferative retinopathy, Pan retinal Photocoagulation is applied over a larger area of the retina to limit the growth of new blood vessels.</li>
                                    <li><strong>Vitrectomy:</strong><br> A surgical procedure to remove blood and scar tissue from the vitreous gel in advanced cases where there's significant bleeding or retinal detachment.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading12">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                Prevention Tips for Diabetic Retinopathy?
                            </button>
                        </h2>
                        <div id="collapse12" class="accordion-collapse collapse" aria-labelledby="heading12" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>Diabetes can cause retinopathy, or damaged blood vessels in the backs of your eyes. You may have no symptoms at first. If it worsens, you can lose your eyesight. Once a year, get a dilated eye exam from an ophthalmologist.</li>
                                    <li>You’re more likely to get diabetic retinopathy if your blood sugar isn’t well-controlled. Try to keep your blood sugar levels in healthy target ranges.</li>
                                    <li>Get a comprehensive dilated eye examination from your ophthalmologist at least once a year. If you notice sudden vision changes like spots, haze, blurring, eye pain or redness, floaters, or loss of eyesight, contact your eye doctor right away. Don’t wait until your yearly eye exam to bring up these symptoms.</li>
                                    <li>High blood pressure and high cholesterol can put you at greater risk for eye disease and vision loss. Keeping both under control will not only help your eyes but your overall health.</li>
                                    <li>It’s also good for your diabetes. Regular exercise can help your eyes stay as healthy as possible while helping to control your diabetes.</li>
                                    <li>If you smoke, your risk for diabetic retinopathy and other diabetes-related eye diseases is higher. Giving up tobacco will help reduce that risk.</li>
                                    <li>Exercise is also good for your diabetes. Regular exercise can help your eyes stay as healthy as possible while helping to control your diabetes.</li>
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