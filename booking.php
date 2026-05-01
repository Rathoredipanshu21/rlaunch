<?php 
include('config/db.php'); 
include('navbar.php'); 

$services = $conn->query("SELECT id, service_name, price FROM salon_services");
$success_msg = "";

if(isset($_POST['confirm_booking'])) {
    $bid = "RL" . strtoupper(substr(md5(time()), 0, 6));
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $sid = $_POST['service_id'];
    $date = $_POST['selected_date'];
    $time = $_POST['selected_time'];

    $sql = "INSERT INTO salon_bookings (booking_id, customer_name, customer_phone, customer_address, service_id, booking_date, booking_time) 
            VALUES ('$bid', '$name', '$phone', '$address', '$sid', '$date', '$time')";
    
    if($conn->query($sql)) { $success_msg = $bid; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Slot | Rlaunch Salon Jaipur</title>
    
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

        /* --- STYLISH HERO (80vh) --- */
        .rl-booking-hero {
            height: 80vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&q=80&w=1920') center/cover fixed;
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
        }
        .rl-booking-hero h1 { font-family: 'Marcellus', serif; font-size: clamp(2.5rem, 7vw, 4.5rem); letter-spacing: 5px; text-transform: uppercase; }

        /* --- MAIN LAYOUT --- */
        .rl-booking-container { padding: 100px 10%; display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; }

        /* Left Side Content */
        .rl-booking-info h2 { font-family: 'Marcellus', serif; font-size: 2.8rem; color: var(--rl-plum); margin-bottom: 20px; }
        .rl-booking-info p { font-size: 1.1rem; line-height: 1.8; color: #555; margin-bottom: 30px; }
        .rl-feature-list { list-style: none; }
        .rl-feature-list li { margin-bottom: 20px; display: flex; align-items: center; gap: 15px; font-weight: 500; font-size: 1rem; }
        .rl-feature-list i { background: var(--rl-red); color: white; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 0.9rem; }

        /* Right Side Form */
        .rl-booking-card { background: white; padding: 45px; border-radius: 25px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border-top: 5px solid var(--rl-red); }
        .rl-form-title { font-family: 'Marcellus', serif; font-size: 1.8rem; margin-bottom: 25px; text-align: center; color: var(--rl-plum); }

        .rl-input-group { margin-bottom: 20px; }
        .rl-input-group label { display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 8px; color: var(--rl-plum); }
        .rl-field { width: 100%; padding: 12px 15px; border: 1px solid #eee; border-radius: 10px; background: #fdfdfd; outline: none; transition: 0.3s; }
        .rl-field:focus { border-color: var(--rl-red); background: #fff; box-shadow: 0 0 10px rgba(227, 38, 25, 0.05); }

        /* Slots Grid */
        .rl-slot-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(85px, 1fr)); gap: 10px; margin-top: 15px; }
        .rl-slot { padding: 10px; border-radius: 8px; text-align: center; cursor: pointer; font-size: 0.8rem; font-weight: 700; border: 1px solid #eee; transition: 0.3s; }
        .rl-slot.available { background: #fff; color: #2ecc71; border-color: #2ecc71; }
        .rl-slot.booked { background: #fdf2f2; color: #e74c3c; border-color: #fadbd8; cursor: not-allowed; opacity: 0.5; }
        .rl-slot.selected { background: var(--rl-plum) !important; color: #fff !important; border-color: var(--rl-plum); }

        .rl-submit-btn { width: 100%; padding: 16px; background: var(--rl-red); color: white; border: none; border-radius: 50px; font-weight: 700; font-size: 1rem; cursor: pointer; margin-top: 30px; transition: 0.3s; letter-spacing: 1px; }
        .rl-submit-btn:hover { background: var(--rl-plum); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        /* Leaf Animation */
        #rl-leaf-wrap { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1001; }
        .rl-leaf { position: absolute; background: var(--rl-red); opacity: 0.3; border-radius: 0 100% 0 100%; }

        @media (max-width: 992px) {
            .rl-booking-container { grid-template-columns: 1fr; padding: 60px 5%; }
            .rl-booking-info { text-align: center; }
            .rl-feature-list li { justify-content: center; }
        }
    </style>
</head>
<body>

    <div id="rl-leaf-wrap"></div>

    <section class="rl-booking-hero">
        <div data-aos="zoom-out" data-aos-duration="1500">
            <p style="letter-spacing: 5px; color: var(--rl-peach); margin-bottom: 15px;">SECURE YOUR TRANSFORMATION</p>
            <h1>Book Your <span>Slot Now</span></h1>
        </div>
    </section>

    <section class="rl-booking-container">
        
        <div class="rl-booking-info" data-aos="fade-right">
            <h2>Leave the Queue, <br> <span style="color: var(--rl-red);">Book Instantly</span></h2>
            <p>Don't wait for hours. Reserve your preferred stylist and time-slot in just a few clicks. Our real-time booking system ensures you get priority service every time you visit.</p>
            
            <ul class="rl-feature-list">
                <li><i class="fas fa-bolt"></i> Real-time Slot Availability</li>
                <li><i class="fas fa-user-shield"></i> Priority Entry - No Waiting</li>
                <li><i class="fas fa-clock"></i> Choose Your Preferred 30-Min Slot</li>
                <li><i class="fas fa-gift"></i> Exclusive Online Booking Perks</li>
            </ul>
        </div>

        <div class="rl-booking-card" data-aos="fade-left">
            <?php if($success_msg): ?>
                <div style="text-align:center; padding: 30px 0;">
                    <i class="fas fa-check-double" style="font-size: 5rem; color: #2ecc71;"></i>
                    <h2 style="font-family:'Marcellus'; margin-top:20px;">Reservation Successful!</h2>
                    <p>Booking ID: <b style="color:var(--rl-red);">#<?= $success_msg ?></b></p>
                    <p style="font-size: 0.9rem; color:#888; margin-top:10px;">Please show this ID at the counter.</p>
                    <button onclick="window.location.href='booking.php'" class="rl-submit-btn" style="width:200px;">Book Another</button>
                </div>
            <?php else: ?>
                <h3 class="rl-form-title">Reservation Form</h3>
                <form method="POST" id="bookingForm">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="rl-input-group">
                            <label>Pick Date</label>
                            <input type="date" name="selected_date" class="rl-field" required min="<?= date('Y-m-d') ?>" onchange="fetchSlots(this.value)">
                        </div>
                        <div class="rl-input-group">
                            <label>Service Type</label>
                            <select name="service_id" class="rl-field" required>
                                <option value="">Select Service</option>
                                <?php while($s = $services->fetch_assoc()): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['service_name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div id="slot-container">
                        <label style="font-weight: 600; font-size: 0.85rem; color: var(--rl-plum);"><i class="far fa-clock"></i> Available Appointments</label>
                        <div class="rl-slot-grid" id="slots-display">
                            <p style="grid-column: 1/-1; text-align: center; color: #bbb; font-size: 0.8rem; padding: 20px;">Select a date to check available slots...</p>
                        </div>
                    </div>

                    <input type="hidden" name="selected_time" id="final_time_input">

                    <div id="personal-info" style="display:none; margin-top: 30px;" data-aos="fade-up">
                        <div class="rl-input-group">
                            <label>Your Name</label>
                            <input type="text" name="name" class="rl-field" placeholder="Enter Full Name" required>
                        </div>
                        <div class="rl-input-group">
                            <label>Contact Number</label>
                            <input type="text" name="phone" class="rl-field" placeholder="+91 ..." required>
                        </div>
                        <div class="rl-input-group">
                            <label>Notes (Optional)</label>
                            <textarea name="address" class="rl-field" placeholder="Any specific requirements?" style="height: 80px; resize: none;"></textarea>
                        </div>
                        <button type="submit" name="confirm_booking" class="rl-submit-btn">CONFIRM MY SLOT</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        
        function fetchSlots(date) {
            const display = document.getElementById('slots-display');
            display.innerHTML = '<p style="grid-column:1/-1; text-align:center;">Scanning slots...</p>';
            
            fetch(`get_slots.php?date=${date}`)
                .then(res => res.json())
                .then(data => {
                    display.innerHTML = "";
                    data.forEach(slot => {
                        const div = document.createElement('div');
                        div.className = `rl-slot ${slot.status}`;
                        div.innerText = slot.time;
                        if(slot.status === 'available') {
                            div.onclick = () => {
                                document.querySelectorAll('.rl-slot').forEach(s => s.classList.remove('selected'));
                                div.classList.add('selected');
                                document.getElementById('final_time_input').value = slot.time;
                                document.getElementById('personal-info').style.display = 'block';
                                document.getElementById('personal-info').scrollIntoView({behavior: 'smooth', block: 'center'});
                            };
                        }
                        display.appendChild(div);
                    });
                });
        }

        // Falling Leaf Particles
        setInterval(() => {
            const wrap = document.getElementById('rl-leaf-wrap');
            const leaf = document.createElement('div');
            leaf.classList.add('rl-leaf');
            leaf.style.width = leaf.style.height = (Math.random() * 12 + 10) + 'px';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.top = '-20px';
            wrap.appendChild(leaf);
            leaf.animate([{top: '-20px', transform: 'rotate(0deg)'}, {top: '110vh', transform: 'rotate(360deg)'}], {duration: 6000});
            setTimeout(() => leaf.remove(), 6000);
        }, 800);
    </script>

</body>
</html>
<?php include('footer.php'); ?>