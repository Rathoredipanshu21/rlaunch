<?php 
// 1. Database and Navbar includes
include('config/db.php'); 
include('navbar.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Rlaunch Unisex Salon Jaipur</title>
    
    <meta name="description" content="Explore premium hair, skin, and makeup services at Rlaunch. The best unisex salon in Jaipur offering Hair Botox, Hydra Facials, and Bridal Makeup at Sirsi Road.">
    <meta name="keywords" content="salon near me, best salon near me, best salon in Jaipur, unisex salon in jaipur, salon for girl in jaipur, salooon jaipur, salllon jaipur, seloon jaipur, unisex seloon, hair botox jaipur, rlaunch salon academy, sirsy road salon, best hair dresser jaipur, bridal makeup jaipur, grooming for men jaipur, keratin treatment price, hydra facial jaipur, skin whitening treatment, hair color artist jaipur, global hair highlights, party makeup jaipur, engagement makeup, bridal studio jaipur, hair academy jaipur, professional beauty services, affordable luxury salon, unisex hair artist, top 10 salons jaipur, salon for boys jaipur, hair spa jaipur">

    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --rl-red: #E32619;
            --rl-plum: #5C3749;
            --rl-peach: #FFEBE8;
            --rl-beige: #F8F3F1;
            --rl-white: #ffffff;
            --rl-text: #2c2c2c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--rl-beige); overflow-x: hidden; color: var(--rl-text); }

        /* --- STYLISH HERO (80vh) --- */
        .rl-hero-services {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=1920') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .rl-hero-services h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 7vw, 4.5rem); letter-spacing: 5px; text-transform: uppercase; }
        .rl-hero-services span { color: var(--rl-red); }

        /* --- INTRO SECTION --- */
        .rl-services-intro { padding: 80px 10%; text-align: center; background: white; }
        .rl-services-intro h2 { font-family: 'Marcellus', serif; font-size: 2.5rem; margin-bottom: 20px; color: var(--rl-plum); }
        .rl-services-intro p { max-width: 850px; margin: 0 auto; color: #666; line-height: 1.8; font-size: 1.1rem; }

        /* --- HOME-SERVICES CONTAINER --- */
        .rl-include-wrapper {
            padding: 60px 0;
            background: var(--rl-beige);
            min-height: 200px; /* Ensures space shows even if empty */
        }

        /* --- MORE DETAILS SECTION --- */
        .rl-more-details { padding: 100px 10%; background: var(--rl-plum); color: white; }
        .rl-details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .rl-detail-card { padding: 40px 30px; border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; transition: 0.4s; }
        .rl-detail-card:hover { border-color: var(--rl-red); background: rgba(255,255,255,0.05); transform: translateY(-10px); }
        .rl-detail-card i { font-size: 2.5rem; color: var(--rl-red); margin-bottom: 20px; }
        .rl-detail-card h4 { font-family: 'Marcellus', serif; font-size: 1.5rem; margin-bottom: 15px; color: var(--rl-peach); }
        .rl-detail-card p { opacity: 0.8; font-size: 0.9rem; line-height: 1.7; }

        /* --- LEAF ANIMATION --- */
        #rl-leaf-wrap { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 999; }
        .rl-leaf-item { position: absolute; background: var(--rl-red); opacity: 0.4; border-radius: 0 100% 0 100%; }

        /* SEO Hidden Section */
        .rl-seo-crypt { display: none; visibility: hidden; }

        @media (max-width: 768px) {
            .rl-services-intro { padding: 50px 5%; }
            .rl-services-intro h2 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <div class="rl-seo-crypt">
        salooon jaipur, salllon jaipur, seloon jaipur, unisex seloon sirsi road, 
        r-launch salon services, best hair dresser jaipur, makeup akademy jaipur,
        unisex hair cut boys, salon for girl jaipur, hair botox price jaipur.
    </div>

    <div id="rl-leaf-wrap"></div>

    <header class="rl-hero-services">
        <div data-aos="zoom-out" data-aos-duration="1500">
            <h1>Our <span>Signature</span> Services</h1>
            <p style="letter-spacing: 3px; font-weight: 300;">ARTISTRY | PRECISION | HYGIENE</p>
        </div>
    </header>

    <section class="rl-services-intro" data-aos="fade-up">
        <h2>Unrivaled Beauty Excellence</h2>
        <p>
            Welcome to the <strong>best unisex salon in Jaipur</strong>. At Rlaunch, we redefine the standard <strong>salooon jaipur</strong> experience. Our services are a blend of clinical hair and skin science with the soul of high-fashion artistry. Explore our curated menu of hair botox, bridal studio secrets, and professional skincare.
        </p>
    </section>

    <section class="rl-include-wrapper">
        <div class="rl-container">
            <?php 
                $file = 'home-services.php';
                if(file_exists($file)){
                    include($file); 
                } else {
                    echo "<p style='text-align:center; color:red;'>Note: home-services.php file not found in the root directory.</p>";
                }
            ?>
        </div>
    </section>

    <section class="rl-more-details">
        <div class="rl-details-grid">
            <div class="rl-detail-card" data-aos="fade-up" data-aos-delay="100">
                <i class="fas fa-hand-holding-heart"></i>
                <h4>Client-First Philosophy</h4>
                <p>Every service begins with a professional consultation. We analyze your hair texture and skin type to provide the <strong>best salon near me</strong> experience tailored specifically for you.</p>
            </div>
            <div class="rl-detail-card" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-certificate"></i>
                <h4>Premium Guarantee</h4>
                <p>We exclusively use 100% authentic global brands. From L'Oreal Professionnel to luxury skincare, we never compromise on the quality of our <strong>unisex salon</strong> products.</p>
            </div>
            <div class="rl-detail-card" data-aos="fade-up" data-aos-delay="500">
                <i class="fas fa-shield-virus"></i>
                <h4>Safety & Hygiene</h4>
                <p>As the top <strong>salllon in jaipur</strong>, we maintain a hospital-grade sanitization protocol. All tools are UV-sterilized and single-use disposables are used wherever possible.</p>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.css"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Leaf Animation
        function spawnLeaf() {
            const wrap = document.getElementById('rl-leaf-wrap');
            const leaf = document.createElement('div');
            leaf.classList.add('rl-leaf-item');
            
            const size = Math.random() * 12 + 8;
            leaf.style.width = size + 'px';
            leaf.style.height = size + 'px';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.top = '-20px';
            
            const duration = Math.random() * 4000 + 5000;
            const animation = leaf.animate([
                { transform: 'translateY(0) rotate(0deg) translateX(0)', opacity: 0.4 },
                { transform: `translateY(110vh) rotate(${Math.random() * 360}deg) translateX(${Math.random() * 40 - 20}px)`, opacity: 0 }
            ], { duration: duration, easing: 'linear' });

            wrap.appendChild(leaf);
            animation.onfinish = () => leaf.remove();
        }
        setInterval(spawnLeaf, 800);
    </script>

</body>
</html>

<?php 
// 5. Footer Include
include('footer.php'); 
?>