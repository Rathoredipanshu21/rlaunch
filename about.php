<?php include('navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Rlaunch | Best Unisex Salon & Academy Jaipur</title>
    
    <link rel="icon" type="image/png" href="Assets/icon.png">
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
        body { background-color: var(--rl-beige); overflow-x: hidden; color: var(--rl-text); position: relative; }

        /* --- FALLING LEAF ANIMATION --- */
        #rl-leaf-canvas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 9999; }
        .rl-leaf-item { position: absolute; background: var(--rl-red); opacity: 0.3; border-radius: 0 100% 0 100%; }

        /* --- HERO SECTION --- */
        .rl-about-hero {
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&q=80&w=1920') no-repeat center center/cover;
            color: var(--rl-white);
            position: relative;
        }

        .rl-hero-box h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 6vw, 4.5rem); text-transform: uppercase; letter-spacing: 5px; line-height: 1.2; }
        .rl-hero-box p { font-size: 1.1rem; letter-spacing: 3px; color: var(--rl-peach); margin-top: 15px; }

        /* --- STATIC DECORATIVE ELEMENTS --- */
        .rl-decor-item {
            position: absolute;
            pointer-events: none;
            z-index: 5;
            opacity: 0.8;
        }

        /* Large Leaf after hero */
        .rl-big-leaf {
            top: 75vh;
            right: -80px;
            width: 450px;
            transform: rotate(-10deg);
        }

        /* Brush decorations */
        .rl-brush-left {
            top: 150vh;
            left: -100px;
            width: 350px;
            transform: rotate(20deg);
            opacity: 0.5;
        }

        /* Flower decorations around sanctuary */
        .rl-flower-sanctuary {
            width: 180px;
            z-index: 6;
        }

        .flower-pos-tl { top: -40px; left: -40px; transform: rotate(-15deg); }
        .flower-pos-br { bottom: -40px; right: -40px; transform: scaleX(-1) rotate(10deg); }

        /* --- CONTENT SECTIONS --- */
        .rl-wrap { padding: 100px 10%; position: relative; }
        .rl-flex { display: flex; gap: 60px; align-items: center; flex-wrap: wrap; position: relative; z-index: 2; }
        .rl-flex > div { flex: 1; min-width: 300px; }

        .rl-section-title { font-family: 'Marcellus', serif; font-size: 3rem; margin-bottom: 25px; color: var(--rl-plum); }
        .rl-section-title span { color: var(--rl-red); }

        /* --- MASONRY --- */
        .rl-sanctuary-wrapper { 
            position: relative; 
            background: #fff; 
            padding: 80px 40px; 
            border-radius: 40px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.05);
        }
        
        .rl-masonry { display: flex; gap: 20px; margin-top: 30px; }
        .rl-masonry img { width: 100%; height: 400px; object-fit: cover; border-radius: 20px; flex: 1; transition: 0.5s; }
        .rl-masonry img:hover { flex: 1.5; }

        @media (max-width: 768px) {
            .rl-wrap { padding: 60px 5%; }
            .rl-big-leaf { width: 200px; right: -30px; }
            .rl-brush-left { width: 180px; left: -40px; }
            .rl-masonry { flex-direction: column; }
        }
    </style>
</head>
<body>

    <div id="rl-leaf-canvas"></div>

    <section class="rl-about-hero">
        <div class="rl-hero-box" data-aos="fade-up">
            <h1>The Rlaunch <br> <span>Philosophy</span></h1>
            <p>PRECISION | ARTISTRY | LUXURY</p>
        </div>
    </section>

    <img src="Assets/leaf.webp" class="rl-decor-item rl-big-leaf" data-aos="fade-left" data-aos-duration="1500">

    <section class="rl-wrap">
        <div class="rl-flex">
            <div data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=800" style="width:100%; border-radius:30px; box-shadow: 20px 20px 0 var(--rl-peach);" alt="Styling">
            </div>
            <div data-aos="fade-left">
                <h2 class="rl-section-title">A Legacy Of <span>Style</span></h2>
                <p style="font-size: 1.1rem; line-height: 1.9; color: #555; margin-bottom: 20px;">Founded in 2026, Rlaunch has quickly emerged as the <strong>best unisex salon in Jaipur</strong>. Our commitment lies in providing world-class artistry with the highest standards of hygiene.</p>
                <p style="font-size: 1.1rem; line-height: 1.9; color: #555;">Whether for bridal makeup or clinical hair treatments, we serve as the ultimate destination for luxury beauty.</p>
            </div>
        </div>
    </section>


    <section class="rl-wrap" style="background: var(--rl-peach); margin: 50px 0;">
        
    <h2 class="rl-section-title" style="text-align:center;" data-aos="zoom-in">Our Core <span>Pillars</span></h2>
     
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 50px;">
            <div style="background: white; padding: 40px 30px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03);" data-aos="fade-up">
                <i class="fas fa-award" style="font-size: 3rem; color: var(--rl-red); margin-bottom: 20px;"></i>
                <h3 style="font-family: 'Marcellus', serif; font-size: 1.6rem; margin-bottom: 10px;">Excellence</h3>
                <p>Every stylist at Rlaunch is a certified master of their craft.</p>
            </div>
            <div style="background: white; padding: 40px 30px; border-radius: 15px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.03);" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--rl-red); margin-bottom: 20px;"></i>
                <h3 style="font-family: 'Marcellus', serif; font-size: 1.6rem; margin-bottom: 10px;">Integrity</h3>
                <p>We use 100% genuine global brands for your hair and skin health.</p>
            </div>
        </div>
    </section>

    <section class="rl-wrap">
        <div class="rl-sanctuary-wrapper">
            <img src="Assets/flower.webp" class="rl-decor-item rl-flower-sanctuary flower-pos-tl" data-aos="zoom-in">
            <img src="Assets/flower5.webp" class="rl-decor-item rl-flower-sanctuary flower-pos-br" data-aos="zoom-in" data-aos-delay="300">

            <h2 class="rl-section-title" data-aos="fade-right">Inside Our <span>Sanctuary</span></h2>
            <div class="rl-masonry" data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1633681926022-84c23e8cb2d6?auto=format&fit=crop&q=80&w=600" alt="Detail 1">
                <img src="https://images.unsplash.com/photo-1633681926035-ec1ac984418a?w=500&auto=format&fit=crop&q=60" alt="Detail 2">
                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=600" alt="Detail 3">
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        function createLeaf() {
            const container = document.getElementById('rl-leaf-canvas');
            const leaf = document.createElement('div');
            leaf.classList.add('rl-leaf-item');
            const size = Math.random() * 15 + 10;
            leaf.style.width = leaf.style.height = size + 'px';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.top = '-20px';
            
            leaf.animate([
                { transform: 'translateY(0) rotate(0deg) translateX(0)', opacity: 0.4 },
                { transform: `translateY(110vh) rotate(${Math.random() * 360}deg) translateX(${Math.random() * 60 - 30}px)`, opacity: 0 }
            ], { duration: Math.random() * 5000 + 5000, easing: 'linear' }).onfinish = () => leaf.remove();
        }
        setInterval(createLeaf, 800);
    </script>

</body>
</html>

<?php include('footer.php'); ?>