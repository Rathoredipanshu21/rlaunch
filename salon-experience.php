<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Rlaunch Experience | Luxury Salon Jaipur</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* All styles are strictly scoped to this container to protect other pages */
        .salon-experience-container {
            background-color: #FFEBE8; /* --soft-peach */
            overflow-x: hidden;
            color: #5C3749; /* --primary-plum */
            position: relative; /* This keeps absolute children inside this container only */
            width: 100%;
        }

        /* --- FALLING LEAVES ANIMATION --- */
        .leaf-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            z-index: 3; /* Sits above background assets but below interactive text if needed */
        }

        .falling-leaf {
            position: absolute;
            top: -50px;
            color: #4CAF50; /* Green color */
            font-size: 20px;
            user-select: none;
            pointer-events: none;
            animation: leafFall linear infinite;
        }

        @keyframes leafFall {
            0% {
                transform: translateY(0) rotate(0deg) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateY(100vh) rotate(720deg) translateX(100px);
                opacity: 0;
            }
        }

        /* --- STYLISH DECORATIVE IMAGES (Scoped to this container only) --- */
        .salon-experience-container .exp-decorative-assets {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1; 
        }

        .salon-experience-container .exp-decorative-assets img {
            position: absolute;
            opacity: 0.9;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.08));
            user-select: none;
        }

        /* Top-Left: Large Brush */
        .salon-experience-container .exp-asset-brush {
            top: 2%;
            left: -5%;
            width: 18vw;
            transform: rotate(25deg);
        }

        /* Top-Right: Brush 2 */
        .salon-experience-container .exp-asset-brush2 {
            top: -2%;
            right: -6%;
            width: 22vw;
            transform: rotate(-15deg);
        }

        /* Mid-Right: Leaf */
        .salon-experience-container .exp-asset-leaf-right {
            top: 25%;
            right: -5%;
            width: 15vw;
            transform: rotate(-10deg);
        }

        /* Bottom Row Flowers */
        .salon-experience-container .exp-asset-flower-bot1 {
            bottom: 15%;
            left: -2%;
            width: 10vw;
            transform: rotate(15deg);
        }

        .salon-experience-container .exp-asset-flower-bot2 {
            bottom: 5%;
            right: -3%;
            width: 11vw;
            transform: rotate(-10deg);
        }

        /* --- SECTION GENERIC STYLING --- */
        .salon-experience-container .exp-section {
            padding: 100px 8%;
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2; /* Content sits above assets */
        }

        .salon-experience-container .exp-sec-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .salon-experience-container .exp-sec-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #5C3749;
            text-transform: uppercase;
        }

        .salon-experience-container .exp-sec-title span {
            color: #E32619;
            font-size: 1rem;
            letter-spacing: 5px;
            font-weight: 700;
            display: block;
            margin-bottom: 10px;
        }

        /* --- SECTION 1: BRIDAL & PRE-BRIDAL --- */
        .salon-experience-container .exp-bridal-collage {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 300px);
            gap: 15px;
        }

        .salon-experience-container .exp-collage-item {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .salon-experience-container .exp-collage-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.6s;
        }

        .salon-experience-container .exp-collage-item:hover img { transform: scale(1.1); }

        .salon-experience-container .exp-bridal-text-box {
            grid-column: span 2;
            background: #ffffff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 15px;
        }

        /* --- SECTION 2: HAIR & COLOR --- */
        .salon-experience-container .exp-hair-grid {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .salon-experience-container .exp-hair-content { flex: 1; }
        .salon-experience-container .exp-hair-visual { flex: 1; position: relative; }

        .salon-experience-container .exp-hair-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: 0.3s;
            border-left: 5px solid transparent;
        }

        .salon-experience-container .exp-hair-card:hover {
            border-left-color: #E32619;
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .salon-experience-container .exp-hair-card i {
            font-size: 2.5rem;
            color: #E32619;
        }

        /* --- SECTION 3: MANICURE & PEDICURE --- */
        .salon-experience-container .exp-spa-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .salon-experience-container .exp-spa-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            padding: 50px 30px;
            border-radius: 30px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .salon-experience-container .exp-spa-card i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #5C3749;
        }

        /* --- BUTTONS --- */
        .salon-experience-container .exp-cta-btn {
            padding: 15px 40px;
            background: #E32619;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            display: inline-block;
            margin-top: 20px;
            transition: 0.4s;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .salon-experience-container .exp-cta-btn:hover { background: #5C3749; transform: scale(1.05); }

        /* SEO Hidden Section */
        .salon-experience-container .exp-seo-hidden {
            display: none;
            visibility: hidden;
            height: 0;
            width: 0;
            overflow: hidden;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 992px) {
            .salon-experience-container .exp-bridal-collage { grid-template-columns: 1fr 1fr; grid-template-rows: auto; }
            .salon-experience-container .exp-sec-title h2 { font-size: 2.5rem; }
            .salon-experience-container .exp-hair-grid { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="salon-experience-container" id="salon-container">
    
    <div class="leaf-container" id="leaf-zone"></div>

    <div class="exp-seo-hidden">
        <h1>Best Unisex Salon in Jaipur</h1>
        <h2>Top Bridal Makeup Artist in Rajasthan</h2>
        <p>Expert hair coloring, keratin treatment, bridal makeover, professional hair cutting, luxury facial, manicure pedicure, and unisex grooming services in Jaipur.</p>
    </div>
    
    <div class="exp-decorative-assets">
        <img src="Assets/tool.png" alt="" class="exp-asset-brush">
        <img src="Assets/flower5.webp" alt="" class="exp-asset-brush2">
        <img src="Assets/flower5.webp" alt="" class="exp-asset-leaf-right">
        <img src="Assets/flower.webp" alt="" class="exp-asset-flower-bot1">
        <img src="Assets/flower.png" alt="" class="exp-asset-flower-bot2">
    </div>

    <div class="exp-section" id="salon-exp-bridal">
        <div class="exp-sec-title" data-aos="fade-up">
            <span>ROYAL MAKEovers</span>
            <h2>Bridal & Pre-Bridal</h2>
        </div>

        <div class="exp-bridal-collage">
            <div class="exp-bridal-text-box" data-aos="fade-right">
                <h3 style="font-size: 2rem; margin-bottom: 15px;">Your Dream Wedding Look</h3>
                <p>We specialize in creating timeless <strong>bridal elegance</strong>. From intricate henna to <strong>professional airbrush makeup</strong>, our Jaipur makeup experts ensure you look radiant.</p>
                <a href="#" class="exp-cta-btn">View Bridal Album</a>
            </div>
            <div class="exp-collage-item" data-aos="zoom-in" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1594465919760-441fe5908ab0?auto=format&fit=crop&q=80&w=600" alt="Best Bridal Makeup Jaipur">
            </div>
            <div class="exp-collage-item" data-aos="zoom-in" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=600" alt="Pre-Bridal Packages Jaipur">
            </div>
            <div class="exp-collage-item" data-aos="zoom-in" data-aos-delay="300" style="grid-column: span 2;">
                <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&q=80&w=1200" alt="Professional Makeup Artist Jaipur">
            </div>
            <div class="exp-collage-item" data-aos="zoom-in" data-aos-delay="400" style="grid-column: span 2;">
                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&q=80&w=1200" alt="Wedding Style Salon Jaipur">
            </div>
        </div>
    </div>

    <div class="exp-section" id="salon-exp-hair" style="background: rgba(255,255,255,0.2);">
        <div class="exp-sec-title" data-aos="fade-up">
            <span>EXPERT STYLING</span>
            <h2>Hair Color & Cuts</h2>
        </div>

        <div class="exp-hair-grid">
            <div class="exp-hair-visual" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=800" style="width:100%; border-radius:30px; box-shadow: 20px 20px 0 #E32619;" alt="Top Hair Stylist Jaipur">
            </div>
            <div class="exp-hair-content">
                <div class="exp-hair-card" data-aos="fade-left" data-aos-delay="100">
                    <i class="fas fa-cut"></i>
                    <div>
                        <h3>Personalized Haircuts</h3>
                        <p>Our <strong>expert hair stylists in Jaipur</strong> create tailored styles that complement your face shape and unique personality.</p>
                    </div>
                </div>
                <div class="exp-hair-card" data-aos="fade-left" data-aos-delay="200">
                    <i class="fas fa-paint-brush"></i>
                    <div>
                        <h3>Luxury Hair Color</h3>
                        <p>The <strong>best hair color salon in Rajasthan</strong>. From subtle highlights to global transformations using ammonia-free dyes.</p>
                    </div>
                </div>
                <div class="exp-hair-card" data-aos="fade-left" data-aos-delay="300">
                    <i class="fas fa-magic"></i>
                    <div>
                        <h3>Style Makeover</h3>
                        <p>Complete image consultation for a brand-new confident version of you at our <strong>premium unisex salon</strong>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="exp-section" id="salon-exp-spa">
        <div class="exp-sec-title" data-aos="fade-up">
            <span>RELAX & REJUVENATE</span>
            <h2>Manicure & Pedicure</h2>
        </div>

        <div class="exp-spa-grid">
            <div class="exp-spa-card" data-aos="flip-left" data-aos-delay="100">
                <i class="fas fa-hand-sparkles"></i>
                <h3>Elite Manicure</h3>
                <p>Includes exfoliation, massage, and premium gel finishes to keep your hands glowing at the <strong>best salon in Jaipur</strong>.</p>
            </div>
            <div class="exp-spa-card" data-aos="flip-left" data-aos-delay="200">
                <i class="fas fa-shoe-prints"></i>
                <h3>Spa Pedicure</h3>
                <p>Relax your feet in our herbal soak followed by expert grooming and hydration.</p>
            </div>
            <div class="exp-spa-card" data-aos="flip-left" data-aos-delay="300">
                <i class="fas fa-heart"></i>
                <h3>Paraffin Wax</h3>
                <p>Deep moisturizing treatment for soft, supple, and younger-looking skin at our <strong>luxury Jaipur spa</strong>.</p>
            </div>
        </div>
    </div>

</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1200, once: false });

    // Function to generate falling leaves
    function createLeaves() {
        const container = document.getElementById('leaf-zone');
        const leafIcons = ['fa-leaf', 'fa-seedling'];
        const numberOfLeaves = 15;

        for (let i = 0; i < numberOfLeaves; i++) {
            const leaf = document.createElement('i');
            const randomIcon = leafIcons[Math.floor(Math.random() * leafIcons.length)];
            
            leaf.classList.add('fas', randomIcon, 'falling-leaf');
            
            // Randomize leaf properties
            const startPos = Math.random() * 100; // Left position
            const delay = Math.random() * 10;      // Animation delay
            const duration = 5 + Math.random() * 10; // Fall speed
            const size = 10 + Math.random() * 20;   // Leaf size

            leaf.style.left = startPos + '%';
            leaf.style.animationDelay = delay + 's';
            leaf.style.animationDuration = duration + 's';
            leaf.style.fontSize = size + 'px';
            leaf.style.opacity = Math.random();

            container.appendChild(leaf);
        }
    }

    // Initialize leaves on load
    window.addEventListener('DOMContentLoaded', createLeaves);
</script>
</body>
</html>