<?php
include '../config/db.php';

$upload_dir = '../uploads/hero-banner/';
if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }

// Handle Upload
if (isset($_POST['upload'])) {
    $filename = time() . '_' . $_FILES['image']['name'];
    $target = $upload_dir . $filename;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $conn->query("INSERT INTO hero_banners (image_path) VALUES ('$filename')");
        header("Location: manage_hero.php");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT image_path FROM hero_banners WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        unlink($upload_dir . $row['image_path']);
        $conn->query("DELETE FROM hero_banners WHERE id=$id");
    }
    header("Location: manage_hero.php");
    exit();
}

$banners = $conn->query("SELECT * FROM hero_banners ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hero Carousel | Rlaunch Salon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand-red: #E32619; --plum: #5C3749; --peach: #FFEBE8; }
        body { font-family: 'Poppins', sans-serif; background: #fdf8f7; padding: 30px; }
        
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--brand-red); padding-bottom: 15px; }
        
        .add-btn { background: var(--brand-red); color: white; border: none; padding: 12px 25px; border-radius: 50px; cursor: pointer; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }

        /* Grid Display for Multiple Images */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .img-item { position: relative; border-radius: 15px; overflow: hidden; height: 160px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .img-item img { width: 100%; height: 100%; object-fit: cover; }
        .del-btn { position: absolute; top: 10px; right: 10px; background: white; color: var(--brand-red); border: none; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; }

        /* Modal Box Styling */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(92, 55, 73, 0.9); display: none; justify-content: center; align-items: center; z-index: 1000; }
        .modal-card { background: white; padding: 35px; border-radius: 20px; width: 450px; text-align: center; position: relative; }
        
        .suggestion-box { background: var(--peach); padding: 15px; border-radius: 10px; font-size: 0.85rem; color: var(--plum); margin-bottom: 20px; line-height: 1.5; }
        .upload-submit { background: var(--brand-red); color: white; border: none; width: 100%; padding: 15px; border-radius: 10px; font-weight: 700; cursor: pointer; text-transform: uppercase; }
        .close-btn { position: absolute; top: 15px; right: 20px; font-size: 1.5rem; cursor: pointer; color: #ccc; }
    </style>
</head>
<body>

    <div class="header-flex">
        <h2 style="color:var(--plum)">Hero Carousel Banners</h2>
        <button class="add-btn" onclick="toggleModal(true)">+ Add New Banner</button>
    </div>

    <div class="grid">
        <?php while($row = $banners->fetch_assoc()): ?>
            <div class="img-item">
                <img src="../uploads/hero-banner/<?= $row['image_path'] ?>">
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete banner?')">
                    <button class="del-btn"><i class="fas fa-trash"></i></button>
                </a>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="modal-overlay" id="modalBox">
        <div class="modal-card">
            <span class="close-btn" onclick="toggleModal(false)">&times;</span>
            <h3 style="margin-bottom:15px; color:var(--plum)">Upload Banner</h3>
            
            <div class="suggestion-box">
                <strong>Pro Tip:</strong> Images sized <strong>1920 x 1080 pixels</strong> (or any <strong>16:9 ratio</strong>) will look best on the hero section for all devices.
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="image" required style="margin-bottom:20px; display:block; width:100%;">
                <button type="submit" name="upload" class="upload-submit">Add to Carousel</button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(show) { document.getElementById('modalBox').style.display = show ? 'flex' : 'none'; }
    </script>
</body>
</html>