<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --brand-red: #E32619;
        --primary-plum: #5C3749;
        --soft-peach: #FFEBE8;
        --footer-bg: rgba(92, 55, 73, 0.98); 
    }

    footer {
        background: linear-gradient(to bottom, rgba(0,0,0,0.85), var(--footer-bg)), 
                    url('https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&q=80&w=1920');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        color: #fff;
        padding: 80px 5% 20px;
        position: relative;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }

    .footer-container {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.2fr 1.3fr;
        gap: 40px;
    }

    .footer-about img {
        height: 75px;
        margin-bottom: 25px;
        filter: drop-shadow(0 4px 15px rgba(0,0,0,0.5));
    }

    .footer-about p {
        font-size: 0.85rem;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 25px;
    }

    .social-icons {
        display: flex;
        gap: 15px;
    }

    .social-icons a {
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .social-icons a:hover {
        background: var(--brand-red);
        transform: translateY(-5px);
    }

    .footer-col h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--soft-peach);
        position: relative;
    }

    .footer-col h3::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--brand-red);
        border-radius: 5px;
    }

    .footer-links ul { list-style: none; padding: 0; }
    .footer-links li { margin-bottom: 12px; }
    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.9rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .footer-links a:hover { color: var(--brand-red); transform: translateX(5px); }

    .contact-list { list-style: none; padding: 0; }
    .contact-list li {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.8);
    }
    .contact-list i { color: var(--brand-red); font-size: 1.2rem; }

    .footer-map-box {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .footer-map-box iframe {
        width: 100%;
        height: 200px;
        display: block;
        filter: grayscale(1) invert(0.9) contrast(1.2);
        transition: 0.6s ease;
    }
    .footer-map-box iframe:hover { filter: grayscale(0) invert(0); }

    .seo-keywords { display: none; }

    .footer-bottom {
        margin-top: 60px;
        padding-top: 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
    }

    /* AKCS Branding Style */
    .akcs-link {
        color: var(--soft-peach);
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }
    .akcs-link:hover {
        color: var(--brand-red);
    }

    @media (max-width: 1100px) {
        .footer-container { grid-template-columns: 1fr 1fr; gap: 50px; }
    }

    @media (max-width: 650px) {
        .footer-container { grid-template-columns: 1fr; text-align: center; }
        .footer-col h3::after { left: 50%; transform: translateX(-50%); }
        .social-icons, .footer-links a, .contact-list li { justify-content: center; }
        .footer-bottom { justify-content: center; text-align: center; flex-direction: column; }
    }
</style>

<footer data-aos="fade-up">
    <div class="footer-container">
        <div class="footer-col footer-about">
            <img src="Assets/logo2.png" alt="Rlaunch Salon Jaipur Logo">
            <p><strong>Rlaunch Salon</strong> is the premier <strong>unisex professional salon in Jaipur</strong>. We provide stylish hair transformations, luxury skincare, and expert makeup artistry. Experience a world-class beauty journey in the heart of Rajasthan.</p>
            <div class="social-icons">
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-col footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home Page</a></li>
                <li><a href="about.php">About Our Salon</a></li>
                <li><a href="services.php">Salon Services</a></li>
                <li><a href="academy.php">Beauty Academy</a></li>
                <li><a href="contact.php">Contact Jaipur Branch</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact Info</h3>
            <ul class="contact-list">
                <li>
                    <i class="fas fa-map-marker-alt"></i>
                    Capital Galleria Mall, Kanakpura, <br>Sirsi Road, Jaipur, Rajasthan 302034
                </li>
                <li>
                    <i class="fas fa-phone-alt"></i>
                    +91 7070 704 281
                </li>
                <li>
                    <i class="fas fa-envelope"></i>
                    info@rlaunchsalon.com
                </li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Visit Our Salon</h3>
            <div class="footer-map-box">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.447814316132!2d75.71441867522464!3d26.9209999593259!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db379e49265f1%3A0xc34850720b08051a!2sCapital%20Galleria%20Jaipur!5e0!3m2!1sen!2sin!4v1712495000000!5m2!1sen!2sin" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <div class="seo-keywords">
        best unisex salon in jaipur, top hair salon jaipur, professional bridal makeup rajasthan, hair styling jaipur, beauty parlour sirsi road, luxury salon kanakpura jaipur, rlaunch salon academy jaipur.
    </div>

    <div class="footer-bottom">
        <div>
            © <?php echo date("Y"); ?> Rlaunch Salon Academy. All Rights Reserved.
        </div>
        <div>
            Developed and Designed with <i class="fas fa-heart" style="color:var(--brand-red)"></i> by 
            <a href="https://akcsgroup.com/" target="_blank" class="akcs-link">AK Consultancy and Services</a>
        </div>
    </div>
</footer>