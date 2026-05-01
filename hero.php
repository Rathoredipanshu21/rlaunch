<?php
include 'config/db.php';
$banners = $conn->query("SELECT * FROM hero_banners ORDER BY id DESC");
?>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>

<style>
    :root {
        --brand-red: #E32619;
        --primary-plum: #5C3749;
        --soft-peach: #FFEBE8;
    }

    .hero-container { 
        width: 100%; 
        height: 80vh; 
        overflow: hidden; 
        position: relative; 
        background: #000; 
    }
    
    .hero-slider, .hero-item { height: 80vh; width: 100%; }
    
    .hero-item img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        display: block;
        filter: brightness(0.6); 
    }

    .hero-content-wrapper {
        position: absolute;
        top: 50%;
        left: 8%;
        transform: translateY(-50%);
        z-index: 100;
        max-width: 600px;
        color: #fff;
    }

    .hero-content-wrapper h4 {
        color: var(--brand-red);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .hero-content-wrapper h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .hero-content-wrapper p {
        font-size: 1rem;
        margin-bottom: 35px;
        color: rgba(255,255,255,0.8);
        line-height: 1.6;
    }

    .hero-btns {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-main {
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        transition: 0.4s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-book {
        background: var(--brand-red);
        color: #fff;
        box-shadow: 0 10px 20px rgba(227, 38, 25, 0.3);
    }

    .btn-reach {
        background: transparent;
        color: #fff;
        border: 2px solid #fff;
    }

    .btn-book:hover { background: var(--primary-plum); transform: translateY(-3px); }
    .btn-reach:hover { background: #fff; color: var(--primary-plum); transform: translateY(-3px); }

    .slick-dots { bottom: 30px; text-align: left; left: 8%; width: auto; }
    .slick-dots li button:before { color: white; font-size: 10px; }
    .slick-dots li.slick-active button:before { color: var(--brand-red); }

    @media (max-width: 768px) {
        .hero-content-wrapper { 
            left: 5%; 
            width: 90%; 
            text-align: center; 
            top: 55%; /* Adjusted top positioning to prevent text from going under header */
            padding-top: 50px; /* Added padding to top side for mobile */
        }
        .hero-content-wrapper h1 { font-size: 2.2rem; }
        
        .hero-btns { 
            flex-direction: column-reverse; /* Shows Reach Us button first on mobile screens */
            align-items: center;
            gap: 12px;
        }
        
        .btn-main {
            width: 100%;
            max-width: 280px;
        }

        .slick-dots { left: 0; width: 100%; text-align: center; }
    }
</style>

<section class="hero-container" data-aos="zoom-out" data-aos-duration="1500">
    <div class="hero-slider">
        <?php if ($banners->num_rows > 0): ?>
            <?php while($row = $banners->fetch_assoc()): ?>
                <div class="hero-item">
                    <img src="uploads/hero-banner/<?= $row['image_path'] ?>" alt="Rlaunch Salon Banner">
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="hero-item">
                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=1920" alt="Default">
            </div>
        <?php endif; ?>
    </div>

    <div class="hero-content-wrapper">
        <h4 data-aos="fade-right" data-aos-delay="200">Welcome to Rlaunch Salon</h4>
        <h1 data-aos="fade-right" data-aos-delay="400">Define Your <br> <span style="color:var(--brand-red)">True Style</span></h1>
        <p data-aos="fade-right" data-aos-delay="600">Experience premium hair and beauty services in Jaipur. Our experts are dedicated to crafting a look that complements your unique personality.</p>
        
        <div class="hero-btns" data-aos="fade-up" data-aos-delay="800">
            <a href="#booking" class="btn-main btn-book">
                Book Appointment <i class="fas fa-calendar-alt"></i>
            </a>
            <a href="#contact" class="btn-main btn-reach">
                Reach Us <i class="fas fa-map-marker-alt"></i>
            </a>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
    $(document).ready(function(){
        $('.hero-slider').slick({
            dots: true,
            infinite: true,
            speed: 1200,
            fade: true,
            autoplay: true,
            autoplaySpeed: 4000,
            arrows: false,
            pauseOnHover: false
        });
    });
</script>