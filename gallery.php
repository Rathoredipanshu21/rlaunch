<?php 
include('config/db.php'); 
include('navbar.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery | Rlaunch Salon Jaipur</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --rl-red: #E32619;
            --rl-plum: #5C3749;
            --rl-beige: #F8F3F1;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--rl-beige); overflow-x: hidden; }

        /* --- HERO (60vh) --- */
        .rl-gal-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://plus.unsplash.com/premium_photo-1664048712492-9d395c204e37?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8c2Fsb258ZW58MHx8MHx8fDA%3D') center/cover;
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
        }
        .rl-gal-hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 6vw, 4.5rem); letter-spacing: 5px; text-transform: uppercase; }

        /* --- INTRO CONTENT --- */
        .rl-gal-intro {
            padding: 80px 10% 40px;
            text-align: center;
        }
        .rl-gal-intro h2 {
            font-family: 'Marcellus', serif;
            font-size: 2.5rem;
            color: var(--rl-plum);
            margin-bottom: 20px;
        }
        .rl-gal-intro p {
            max-width: 800px;
            margin: 0 auto;
            color: #666;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .rl-gal-intro .rl-accent-line {
            width: 80px;
            height: 3px;
            background: var(--rl-red);
            margin: 25px auto;
        }

        /* --- GALLERY GRID --- */
        .rl-gal-section { padding: 40px 10% 80px; }
        .rl-gal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .rl-gal-item {
            height: 350px;
            overflow: hidden;
            border-radius: 15px;
            cursor: pointer;
            position: relative;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .rl-gal-item img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .rl-gal-item:hover img { transform: scale(1.1); }
        .rl-gal-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(92, 55, 73, 0.4);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: 0.3s;
        }
        .rl-gal-item:hover .rl-gal-overlay { opacity: 1; }
        .rl-gal-overlay i { color: white; font-size: 2rem; }

        /* --- ZOOM MODAL --- */
        #rl-modal {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 9999; display: none;
            padding: 50px; 
            align-items: center; justify-content: center;
        }
        #rl-modal img {
            max-width: 100%; max-height: 100%;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(255,255,255,0.1);
        }
        .rl-modal-close {
            position: absolute; top: 20px; right: 30px;
            color: white; font-size: 2.5rem; cursor: pointer;
        }
    </style>
</head>
<body>

    <section class="rl-gal-hero">
        <div data-aos="fade-up">
            <h1>Our <span>Visual</span> Journey</h1>
            <p style="letter-spacing: 3px; color: var(--rl-red); margin-top: 10px;">EXCELLENCE IN EVERY FRAME</p>
        </div>
    </section>

    <section class="rl-gal-intro" data-aos="fade-up">
        <h2>Artistry in Motion</h2>
        <div class="rl-accent-line"></div>
        <p>
            Welcome to the Rlaunch visual sanctuary. Every image here tells a story of transformation, precision, and passion. From avant-garde hair styling to flawless bridal makeovers, explore the standard of luxury we bring to Jaipur. Witness the craft of our master stylists and the glowing smiles of our satisfied clients.
        </p>
         <img src="Assets/divider.png" class="header-divider" alt="divider">
    </section>

    <section class="rl-gal-section">
        <div class="rl-gal-grid">
            <?php
            $fetch = mysqli_query($conn, "SELECT * FROM salon_gallery ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($fetch)):
            ?>
            <div class="rl-gal-item" data-aos="zoom-in" onclick="openModal('<?php echo $row['image_path']; ?>')">
                <img src="<?php echo $row['image_path']; ?>" alt="Salon Transformation">
                <div class="rl-gal-overlay"><i class="fas fa-search-plus"></i></div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div id="rl-modal">
        <span class="rl-modal-close" onclick="closeModal()">&times;</span>
        <img id="rl-modal-img" src="">
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        const modal = document.getElementById('rl-modal');
        const modalImg = document.getElementById('rl-modal-img');

        function openModal(src) {
            modal.style.display = 'flex';
            modalImg.src = src;
            document.body.style.overflow = 'hidden'; 
        }

        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            if (event.target == modal) closeModal();
        }
    </script>

</body>
</html>
<?php include('footer.php'); ?>