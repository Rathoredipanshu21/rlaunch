<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rlaunch Salon | Premium Navigation</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --brand-red: #E32619; 
            --primary-plum: #5C3749;
            --soft-peach: #FFEBE8;
            --slate-gray: #6C757D;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Removed global body background to prevent issues */
        body {
            background-color: transparent; 
            overflow-x: hidden;
        }

        /* --- TOP HEADER --- */
        .top-bar {
            background-color: var(--soft-peach);
            padding: 8px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            color: var(--slate-gray);
            position: relative;
            z-index: 1002;
            transition: transform 0.3s ease;
        }

        .top-bar-info { display: flex; gap: 20px; flex-wrap: wrap; }
        .top-bar i { color: var(--brand-red); margin-right: 5px; }
        .top-bar-socials a { color: var(--slate-gray); transition: 0.3s; }
        .top-bar-socials a:hover { color: var(--brand-red); }

        /* --- NAVBAR CONTAINER --- */
        .navbar-wrapper {
            position: absolute;
            top: 35px; /* Sits exactly under top-bar */
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            z-index: 1001;
            transition: var(--transition);
        }

        .navbar {
            width: 100%;
            padding: 12px 5%;
            background: rgba(255, 255, 255, 0.05); /* Transparent to allow Hero under it */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        /* Sticky State Logic */
        .navbar-wrapper.sticky {
            position: fixed;
            top: 15px;
        }

        .navbar-wrapper.sticky .navbar {
            width: 85%; 
            max-width: 1300px;
            border-radius: 100px;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 35px;
        }

        /* Logo Styling */
        .logo img {
            height: 65px;
            width: auto;
            transition: var(--transition);
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .navbar-wrapper.sticky .logo img { height: 48px; }

        /* Navigation Links */
        .nav-menu { display: flex; list-style: none; gap: 40px; }
        .nav-menu a {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
        }
        .nav-menu a:hover { color: var(--brand-red); }

        /* Action Buttons */
        .nav-actions { display: flex; gap: 15px; align-items: center; }
        .btn {
            padding: 10px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.8rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            border: none;
            text-transform: uppercase;
        }

        .btn-catalog { background-color: var(--white); color: var(--primary-plum); }
        .btn-book { background-color: var(--brand-red); color: var(--white); }
        .btn-book:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(227, 38, 25, 0.3); }

        /* Mobile Icon */
        .mobile-toggle {
            display: none;
            color: var(--white);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* --- MOBILE SIDEBAR --- */
        .side-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            height: 100vh;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            z-index: 2000;
            padding: 50px 30px;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .side-menu.active { right: 0; }
        .side-menu a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            text-transform: uppercase;
            font-weight: 500;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 10px;
            transition: 0.3s;
        }
        .side-menu a:hover { color: var(--brand-red); padding-left: 10px; }

        .close-menu {
            align-self: flex-end;
            font-size: 2.2rem;
            color: white;
            cursor: pointer;
            line-height: 1;
        }

        /* --- RESPONSIVENESS --- */
        @media (max-width: 1024px) {
            .nav-menu { gap: 20px; }
            .nav-menu a { font-size: 0.75rem; }
        }

        @media (max-width: 992px) {
            .top-bar { display: none; }
            .navbar-wrapper { top: 0; }
            .nav-menu, .nav-actions { display: none; }
            .mobile-toggle { display: block; }
            .logo img { height: 55px; }
            .navbar-wrapper.sticky .navbar { width: 92%; }
        }
    </style>
</head>
<body>

    <div class="top-bar" id="topBar">
        <div class="top-bar-info">
            <span><i class="fas fa-phone-alt"></i> +91 7070 704 281</span>
            <span><i class="fas fa-envelope"></i> info@rlaunchsalon.com</span>
            <span><i class="fas fa-map-marker-alt"></i> Capital Galleria Mall, Jaipur</span>
        </div>
        <div class="top-bar-socials">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#" style="margin-left: 15px;"><i class="fab fa-facebook-f"></i></a>
        </div>
    </div>

    <div class="navbar-wrapper" id="navWrapper">
        <header class="navbar" data-aos="fade-down" data-aos-duration="800">
            <a href="index" class="logo">
                <img src="Assets/logo3.png" alt="Rlaunch Salon">
            </a>

            <ul class="nav-menu">
                <li><a href="index">Home</a></li>
                <li><a href="about">About Us</a></li>
                <li><a href="services">Services</a></li>
                <li><a href="gallery">Gallery</a></li>
                <li><a href="contact">Contact Us</a></li>
            </ul>

            <div class="nav-actions">
                <a href="Assets/catalog.pdf" download class="btn btn-catalog">
                    <i class="fas fa-file-download"></i>Download Catalog
                </a>
                <a href="booking" class="btn btn-book">
                    Book Appointment
                </a>
            </div>

            <div class="mobile-toggle" id="menuOpen">
                <i class="fas fa-bars"></i>
            </div>
        </header>
    </div>

    <div class="side-menu" id="sideMenu">
        <div class="close-menu" id="menuClose">&times;</div>
        <a href="index">Home</a>
        <a href="about">About Us</a>
        <a href="services">Services</a>
        <a href="gallery">Gallery</a>
        <a href="contact">Contact Us</a>
        <br>
        <a href="#" class="btn btn-book" style="justify-content: center; width: 100%;">Book Now</a>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 0 });

        const navWrapper = document.getElementById('navWrapper');
        const topBar = document.getElementById('topBar');
        const sideMenu = document.getElementById('sideMenu');
        const menuOpen = document.getElementById('menuOpen');
        const menuClose = document.getElementById('menuClose');

        // Sticky & Visibility Transition on Scroll
        window.addEventListener('scroll', function() {
            if (window.scrollY > 45) {
                navWrapper.classList.add('sticky');
                topBar.style.transform = "translateY(-100%)";
            } else {
                navWrapper.classList.remove('sticky');
                topBar.style.transform = "translateY(0)";
            }
        });

        // Toggle Sidebar
        menuOpen.onclick = () => sideMenu.classList.add('active');
        menuClose.onclick = () => sideMenu.classList.remove('active');
        
        // Auto-close menu on link click
        document.querySelectorAll('.side-menu a').forEach(link => {
            link.onclick = () => sideMenu.classList.remove('active');
        });
    </script>

</body>
</html>