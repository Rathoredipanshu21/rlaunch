<?php 
include('config/db.php'); 
include('navbar.php'); 

// Form Submission Logic
$message_status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_with_data($conn, $_POST['name']);
    $email = mysqli_real_escape_with_data($conn, $_POST['email']);
    $phone = mysqli_real_escape_with_data($conn, $_POST['phone']);
    $subject = mysqli_real_escape_with_data($conn, $_POST['subject']);
    $message = mysqli_real_escape_with_data($conn, $_POST['message']);

    $sql = "INSERT INTO salon_contacts (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        $message_status = "success";
    } else {
        $message_status = "error";
    }
}

// Helper function for security
function mysqli_real_escape_with_data($conn, $data) {
    return mysqli_real_escape_string($conn, htmlspecialchars($data));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Rlaunch Salon Jaipur</title>
    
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
        body { background-color: var(--rl-beige); overflow-x: hidden; }

        /* --- HERO SECTION (80vh) --- */
        .rl-contact-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&q=80&w=1920') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .rl-contact-hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 6vw, 4rem); letter-spacing: 5px; }

        /* --- CONTACT CONTENT --- */
        .rl-contact-wrapper { padding: 100px 10%; display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; }

        /* Left Side Info */
        .rl-info-card { background: var(--rl-plum); color: white; padding: 50px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .rl-info-card h2 { font-family: 'Marcellus', serif; margin-bottom: 30px; font-size: 2rem; color: var(--rl-peach); }
        .rl-info-item { display: flex; gap: 20px; margin-bottom: 30px; align-items: flex-start; }
        .rl-info-item i { font-size: 1.5rem; color: var(--rl-red); background: white; padding: 15px; border-radius: 50%; }
        .rl-info-item h4 { font-size: 1.1rem; margin-bottom: 5px; }
        .rl-info-item p { opacity: 0.8; font-size: 0.9rem; }

        /* Right Side Form */
        .rl-contact-form { background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .rl-form-group { margin-bottom: 20px; }
        .rl-form-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem; }
        .rl-input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; outline: none; transition: 0.3s; }
        .rl-input:focus { border-color: var(--rl-red); }
        textarea.rl-input { height: 120px; resize: none; }

        .rl-submit-btn { 
            background: var(--rl-red); color: white; border: none; padding: 15px 35px; 
            border-radius: 50px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.3s; 
        }
        .rl-submit-btn:hover { background: var(--rl-plum); transform: translateY(-3px); }

        /* Success/Error Alerts */
        .rl-alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; text-align: center; }
        .rl-alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .rl-alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* --- BIG MAP --- */
        .rl-map-container { width: 100%; height: 500px; border-top: 5px solid var(--rl-red); }

        @media (max-width: 992px) {
            .rl-contact-wrapper { grid-template-columns: 1fr; padding: 60px 5%; }
            .rl-info-card { order: 2; }
            .rl-contact-form { order: 1; }
        }
    </style>
</head>
<body>

    <section class="rl-contact-hero">
        <div data-aos="zoom-in">
            <h1>Get In <span>Touch</span></h1>
            <p style="letter-spacing: 3px; font-size: 0.9rem; margin-top: 10px; opacity: 0.8;">LET'S TALK ABOUT YOUR BEAUTY JOURNEY</p>
            
        </div>
    </section>

    <section class="rl-contact-wrapper">
        
        <div class="rl-info-card" data-aos="fade-right">
            <h2>Contact Details</h2>
            <div class="rl-info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Visit Us</h4>
                    <p>Capital Galleria Mall, Sirsi Road,<br>Jaipur 302012, Rajasthan</p>
                </div>
            </div>
            <div class="rl-info-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h4>Call Us</h4>
                    <p>+91 7070 704 281</p>
                </div>
            </div>
            <div class="rl-info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email Us</h4>
                    <p>info@rlaunchsalon.com</p>
                </div>
            </div>
            
            <div style="margin-top: 40px;">
                <h4 style="margin-bottom: 15px;">Follow Our Style</h4>
                <div style="display:flex; gap:15px; font-size: 1.5rem;">
                    <a href="#" style="color:white;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color:white;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="color:white;"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="rl-contact-form" data-aos="fade-left">
            <?php if($message_status == "success"): ?>
                <div class="rl-alert rl-alert-success">Message Sent Successfully! We will contact you soon.</div>
            <?php elseif($message_status == "error"): ?>
                <div class="rl-alert rl-alert-error">Oops! Something went wrong. Please try again.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="rl-form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="rl-input" placeholder="Your Name" required>
                </div>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                    <div class="rl-form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="rl-input" placeholder="Email Address" required>
                    </div>
                    <div class="rl-form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="rl-input" placeholder="+91 ..." required>
                    </div>
                </div>
                <div class="rl-form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" class="rl-input" placeholder="Inquiry Type">
                </div>
                <div class="rl-form-group">
                    <label>How can we help?</label>
                    <textarea name="message" class="rl-input" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" class="rl-submit-btn">SEND MESSAGE</button>
            </form>
        </div>
    </section>

    <div class="rl-map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.4682496584285!2d75.70617347614051!3d26.911000676648763!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db37b2d555555%3A0xc3f9821869e5f5f!2sCapital%20Galleria%20Jaipur!5e0!3m2!1sen!2sin!4v1712570000000!5m2!1sen!2sin" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>

</body>
</html>

<?php include('footer.php'); ?>