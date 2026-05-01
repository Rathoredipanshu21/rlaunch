<style>
    /* MAIN CONTAINER: 
       We use clip-path to create a 'frame'. 
       Anything 'fixed' inside this frame will ONLY be visible here.
    */
    .home-about-container {
        position: relative;
        width: 100%;
        min-height: 70vh;
        display: flex;
        align-items: center;
        padding: 80px 10%;
        overflow: hidden;
        z-index: 1;
        background-color: #fff; /* Fallback */
        clip-path: inset(0 0 0 0); /* CRITICAL: Pins the fixed background to THIS section only */
    }

    /* THE FIXED BACKGROUND:
       Fixed to the viewport but clipped by the parent container.
       No blur, full clarity.
    */
    .home-about-container::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3)), url('Assets/bc.webp');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: -1;
        pointer-events: none;
    }

    /* DECORATIONS: Leaf and Brush */
    .home-about-props {
        position: absolute;
        pointer-events: none;
        z-index: 2;
        transition: transform 0.1s ease-out;
    }

    .leaf-pos {
        top: -30px;
        right: -30px;
        width: 300px;
    }

    .brush-pos {
        bottom: -40px;
        left: -40px;
        width: 350px;
    }

    @keyframes propFloat {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(3deg); }
    }

    .prop-animate {
        animation: propFloat 6s ease-in-out infinite;
    }

    /* CONTENT GRID */
    .home-about-content-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 70px;
        width: 100%;
        align-items: center;
        position: relative;
        z-index: 3;
    }

    /* IMAGE HOVER EFFECTS */
    .home-about-visual {
        position: relative;
        overflow: hidden; /* Keeps the blur and slide inside the radius */
        border-radius: 20px;
    }

    .home-about-visual img {
        width: 100%;
        border-radius: 20px;
        box-shadow: 25px 25px 0px rgba(227, 38, 25, 0.1);
        display: block;
        transition: transform 0.5s ease, filter 0.5s ease;
    }

    /* The Overlay Background */
    .home-about-visual::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(227, 38, 25, 0.4); /* Brand color with transparency */
        opacity: 0;
        transition: opacity 0.5s ease;
        z-index: 1;
    }

    /* The Slide-in Animation Content */
    .hover-overlay-content {
        position: absolute;
        top: 0;
        left: -100%; /* Start off-screen to the left */
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        z-index: 2;
        transition: left 0.5s ease;
        padding: 20px;
        text-align: center;
    }

    .hover-overlay-content i {
        font-size: 3rem;
        margin-bottom: 10px;
    }

    /* Triggering Hover State */
    .home-about-visual:hover img {
        filter: blur(5px);
        transform: scale(1.1);
    }

    .home-about-visual:hover::after {
        opacity: 1;
    }

    .home-about-visual:hover .hover-overlay-content {
        left: 0; /* Slides into view from the left */
    }

    .home-about-experience {
        position: absolute;
        bottom: -20px;
        right: -20px;
        background: #E32619;
        color: #fff;
        padding: 20px 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(227, 38, 25, 0.3);
        z-index: 4; /* Keeps it above the hover effect */
    }

    /* INFO & TYPOGRAPHY */
    .home-about-info h4 {
        color: #E32619;
        text-transform: uppercase;
        letter-spacing: 4px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .home-about-info h2 {
        font-size: 3rem;
        color: #5C3749;
        line-height: 1.1;
        margin-bottom: 25px;
        font-weight: 800;
    }

    .home-about-info p {
        color: #333;
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .home-about-features {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 35px;
    }

    .feature-tag {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #5C3749;
    }

    .feature-tag i {
        color: #E32619;
    }

    .home-about-cta {
        display: inline-block;
        padding: 16px 45px;
        background: #5C3749;
        color: #fff;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        transition: all 0.3s ease;
    }

    .home-about-cta:hover {
        background: #E32619;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    @media (max-width: 1024px) {
        .home-about-container { height: auto; padding: 100px 5%; }
        .home-about-content-grid { grid-template-columns: 1fr; gap: 50px; text-align: center; }
        .home-about-features { justify-items: center; }
        .home-about-experience { right: 50%; transform: translateX(50%); }
    }
</style>

<section class="home-about-container" id="home-about">
    
    <img src="Assets/leaf.jpg" class="home-about-props leaf-pos prop-animate" data-aos="fade-left" alt="decor">
    <img src="Assets/brush.jpg" class="home-about-props brush-pos prop-animate" data-aos="fade-right" alt="decor">

    <div class="home-about-content-grid">
        <div class="home-about-visual" data-aos="zoom-in-right">
            <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&q=80&w=800" alt="Salon Setting">
            
            <div class="hover-overlay-content">
                <i class="fas fa-sparkles"></i>
                <h3 style="font-weight: 800; font-size: 1.5rem; margin-bottom: 5px;">Pure Luxury</h3>
                <p style="color: #fff; font-size: 0.9rem;">The Art of Hair & Beauty</p>
            </div>

            <div class="home-about-experience">
                <h3 style="margin:0; font-size: 2.2rem; font-weight: 900;">15+</h3>
                <p style="margin:0; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Branches Across India</p>
            </div>
        </div>

        <div class="home-about-info" data-aos="fade-left">
            <h4>Premium Unisex Salon</h4>
            <h2>Elevating Beauty <br> Standards Since Day One</h2>
            <p>
                Rlaunch Salon is a sanctuary where style meets excellence. We bring world-class hair, skin, and makeup artistry directly to you with our expert team and premium care. Experience luxury like never before.
            </p>

            <div class="home-about-features">
                <div class="feature-tag"><i class="fas fa-check-circle"></i> Hair Styling</div>
                <div class="feature-tag"><i class="fas fa-check-circle"></i> Advanced Skin</div>
                <div class="feature-tag"><i class="fas fa-check-circle"></i> Pro Makeup</div>
                <div class="feature-tag"><i class="fas fa-check-circle"></i> Bridal Care</div>
            </div>

            <a href="about-us.php" class="home-about-cta">Learn Our Story</a>
        </div>
    </div>
</section>