<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investigative Equipment | DrishtiDan Eyecare Centre</title>
    <link rel="icon" type="image/png" href="../images/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/equipment-style.css">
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
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../services/services.php">SERVICES</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="investigative-equipment.php" style="color: #7dd0da !important;">INVESTIGATIVE EQUIPMENT</a></li>
                    <li class="nav-item"><a class="nav-link text-white text-nowrap" href="../faq/faq.php">KNOWLEDGE/FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="equipment-interactive-section" id="equipmentSection">
        <div class="blur-overlay"></div>
        
        <div class="container text-center equipment-header position-relative z-3">
            <h5 class="fw-bold text-dark text-uppercase mb-2" style="letter-spacing: 1px;">Our Investigative Equipment</h5>
            <h1 class="fw-bold text-dark display-4 equipment-main-title">Precision Technology <br>for Clear Vision</h1>
        </div>

        <div class="pathway-container">
            <!-- Precise SVG drawing path -->
            <svg class="pathway-svg" viewBox="0 0 1400 2800" preserveAspectRatio="none">
                <path class="animated-path" 
                      d="M 200 200 Q -400 1400 1200 2600" 
                      fill="none" 
                      stroke="#4ea8de" 
                      stroke-width="5" 
                      stroke-dasharray="12, 18" 
                      stroke-linecap="round"/>
            </svg>

            <!-- Node 1 -->
            <div class="equipment-node" id="node-eq1">
                <h4 class="equipment-title title-right">DAYTONA OR ULTRA WIDEFIELD RETINAL IMAGING</h4>
                <div class="node-circle"><img src="../images/investigation/invimg1.jpg" alt="Equipment 1"></div>
                <div class="hover-btns btns-below">
                    <a href="know-more/daytona-info.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/daytona-info-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
            </div>

            <!-- Node 2 -->
            <div class="equipment-node" id="node-eq2">
                <div class="hover-btns btns-above">
                    <a href="know-more/icare-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/icare-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
                <div class="node-circle"><img src="../images/investigation/invimg2.jpg" alt="Equipment 2"></div>
                <h4 class="equipment-title title-right">ICARE TONOMETERY</h4>
            </div>

            <!-- Node 3 -->
            <div class="equipment-node" id="node-eq3">
                <h4 class="equipment-title title-right">ND: YAG LASER</h4>
                <div class="node-circle"><img src="../images/investigation/invimg1.jpg" alt="Equipment 3"></div>
                <div class="hover-btns btns-below">
                    <a href="know-more/nd-yag-laser.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/nd-yag-laser-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
            </div>

            <!-- Node 4 -->
            <div class="equipment-node" id="node-eq4">
                <div class="hover-btns btns-above">
                    <a href="know-more/nct-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/nct-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
                <div class="node-circle"><img src="../images/investigation/invimg2.jpg" alt="Equipment 4"></div>
                <h4 class="equipment-title title-right">NON CONTACT TONOMETERY</h4>
            </div>

            <!-- Node 5 -->
            <div class="equipment-node" id="node-eq5">
                <h4 class="equipment-title title-right">OPTICAL COHERENCE TOMOGRAPHY (OCT)</h4>
                <div class="node-circle"><img src="../images/investigation/invimg1.jpg" alt="Equipment 5"></div>
                <div class="hover-btns btns-below">
                    <a href="know-more/oct-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/oct-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
            </div>

            <!-- Node 6 -->
            <div class="equipment-node" id="node-eq6">
                <div class="hover-btns btns-above">
                    <a href="know-more/perimetry-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/perimetry-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
                <div class="node-circle"><img src="../images/investigation/invimg2.jpg" alt="Equipment 6"></div>
                
                <h4 class="equipment-title title-below">PERIMETRY</h4>
            </div>

            <!-- Node 7 -->
            <div class="equipment-node" id="node-eq7">
                <h4 class="equipment-title title-above">RETINA CAMERA FOR PRETERM BABY (3 NETRA NEO)</h4>
                <div class="node-circle"><img src="../images/investigation/invimg1.jpg" alt="Equipment 7"></div>
                <div class="hover-btns btns-below">
                    <a href="know-more/3netra-neo-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/3netra-neo-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
            </div>

            <!-- Node 8 -->
            <div class="equipment-node" id="node-eq8">
                <div class="hover-btns btns-above">
                    <a href="know-more/retina-laser-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/retina-laser-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
                <div class="node-circle"><img src="../images/investigation/invimg2.jpg" alt="Equipment 8"></div>
                <h4 class="equipment-title title-below">RETINA LASER</h4>
            </div>

            <!-- Node 9 -->
            <div class="equipment-node" id="node-eq9">
                <h4 class="equipment-title title-above">ULTRASOUND OR B SCAN</h4>
                <div class="node-circle"><img src="../images/investigation/invimg1.jpg" alt="Equipment 9"></div>
                <div class="hover-btns btns-below">
                    <a href="know-more/bscan-equipment.php" class="eq-pill-btn"><i class="fa-solid fa-info-circle"></i> <span>Know more</span></a>
                    <a href="media-pages/bscan-equipment-media.php" class="eq-pill-btn"><i class="fa-solid fa-images"></i> <span>Photos & videos</span></a>
                </div>
            </div>

        </div>
    </section>

    <div class="copyright-footer py-3 mt-auto w-100 position-relative z-3">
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

    <!-- Fixed Parallax JS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const section = document.getElementById('equipmentSection');
            const nodes = document.querySelectorAll('.equipment-node');

            nodes.forEach(node => {
                node.addEventListener('mouseenter', () => {
                    section.classList.add('is-focused');
                    node.classList.add('active-node');
                });
                node.addEventListener('mouseleave', () => {
                    section.classList.remove('is-focused');
                    node.classList.remove('active-node');
                });
            });

            if (window.innerWidth > 991) {
                const svgLine = document.querySelector('.pathway-svg');
                let targetX = 0, targetY = 0;
                let currentX = 0, currentY = 0;
                let isAnimating = false;

                section.addEventListener('mousemove', function(e) {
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

                    const x = Number(currentX.toFixed(1));
                    const y = Number(currentY.toFixed(1));

                    svgLine.style.transform = `translate3d(${x * -0.5}px, ${y * -0.5}px, 0)`;

                    nodes.forEach((node, index) => {
                        const modifier = index % 2 === 0 ? 1 : -1;
                        const circle = node.querySelector('.node-circle');
                        const isHovered = node.classList.contains('active-node');
                        
                        // Retain both CSS centering AND hover scaling dynamically
                        const scaleTransform = isHovered ? "scale(1.1)" : "scale(1)";
                        
                        circle.style.transition = "none"; 
                        circle.style.transform = `translate(-50%, -50%) translate3d(${x * modifier * 0.8}px, ${y * modifier * 0.8}px, 0) ${scaleTransform}`;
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
                    
                    nodes.forEach(node => {
                        const circle = node.querySelector('.node-circle');
                        setTimeout(() => {
                            circle.style.transition = "transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease";
                            circle.style.transform = `translate(-50%, -50%) scale(1)`; 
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