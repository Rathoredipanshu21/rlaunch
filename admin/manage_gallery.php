<?php
include('../config/db.php');

// Ensure the directory exists
$target_dir = "../uploads/gallery/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$status = "";

// --- Handle Upload ---
if (isset($_POST['upload_btn'])) {
    $file_name = time() . '_' . basename($_FILES["gallery_img"]["name"]);
    $target_file = $target_dir . $file_name;
    $db_path = "uploads/gallery/" . $file_name; 

    if (move_uploaded_file($_FILES["gallery_img"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "INSERT INTO salon_gallery (image_path) VALUES ('$db_path')");
        header("Location: manage_gallery.php?status=success");
        exit();
    }
}

// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = mysqli_query($conn, "SELECT image_path FROM salon_gallery WHERE id = $id");
    if ($row = mysqli_fetch_assoc($res)) {
        unlink("../" . $row['image_path']); 
        mysqli_query($conn, "DELETE FROM salon_gallery WHERE id = $id");
    }
    header("Location: manage_gallery.php");
    exit();
}

$images = mysqli_query($conn, "SELECT * FROM salon_gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Dashboard | Rlaunch Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --admin-red: #E32619;
            --admin-plum: #5C3749;
            --admin-bg: #f8f9fa;
            --white: #ffffff;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: var(--admin-bg); 
            margin: 0; 
            padding: 40px; 
            color: #333;
        }

        .dashboard-container {
            max-width: 1100px;
            margin: auto;
        }

        /* Header Section */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: var(--white);
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .admin-header h2 { margin: 0; color: var(--admin-plum); display: flex; align-items: center; gap: 10px; }
        
        .add-new-btn {
            background: var(--admin-red);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            text-decoration: none;
        }
        .add-new-btn:hover { background: var(--admin-plum); transform: translateY(-2px); }

        /* Gallery Grid */
        .img-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
            gap: 25px; 
        }

        .img-item { 
            position: relative; 
            border-radius: 12px; 
            overflow: hidden; 
            height: 220px; 
            background: var(--white);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 3px solid var(--white);
            transition: 0.3s;
        }
        .img-item:hover { transform: scale(1.02); border-color: var(--admin-red); }
        .img-item img { width: 100%; height: 100%; object-fit: cover; }

        .del-btn { 
            position: absolute; 
            top: 10px; 
            right: 10px; 
            background: rgba(227, 38, 25, 0.9); 
            color: white; 
            border: none; 
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer; 
            border-radius: 50%; 
            transition: 0.3s;
        }
        .del-btn:hover { background: var(--admin-plum); transform: rotate(90deg); }

        /* Modal Styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .file-upload-box {
            border: 2px dashed #ddd;
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
            cursor: pointer;
            transition: 0.3s;
        }
        .file-upload-box:hover { border-color: var(--admin-red); }

        .upload-submit {
            background: var(--admin-plum);
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <div class="admin-header">
        <h2><i class="fas fa-photo-video"></i> Salon Gallery Manager</h2>
        <div style="display: flex; gap: 10px;">
            <a href="../gallery.php" target="_blank" class="add-new-btn" style="background: #6c757d;">
                <i class="fas fa-external-link-alt"></i> View Live
            </a>
            <button class="add-new-btn" onclick="openModal()">
                <i class="fas fa-plus-circle"></i> Add New Image
            </button>
        </div>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
            <i class="fas fa-check-circle"></i> Image uploaded successfully!
        </div>
    <?php endif; ?>

    <div class="img-grid">
        <?php while($img = mysqli_fetch_assoc($images)): ?>
            <div class="img-item">
                <img src="../<?php echo $img['image_path']; ?>" alt="Gallery Image">
                <a href="?delete=<?php echo $img['id']; ?>" class="del-btn" onclick="return confirm('Permanently delete this image?')">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div id="uploadModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h3 style="color: var(--admin-plum);">Upload New Image</h3>
        <p style="color: #666; font-size: 14px;">Select a high-quality image for your salon gallery.</p>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="file-upload-box" onclick="document.getElementById('fileInput').click()">
                <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #ddd; margin-bottom: 10px;"></i>
                <p id="fileNameDisplay" style="margin:0; font-size: 14px; color: #888;">Click to browse files</p>
                <input type="file" name="gallery_img" id="fileInput" hidden required onchange="updateFileName(this)">
            </div>
            <button type="submit" name="upload_btn" class="upload-submit">Start Upload</button>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('uploadModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('uploadModal').style.display = 'none';
    }

    function updateFileName(input) {
        const fileName = input.files[0].name;
        document.getElementById('fileNameDisplay').innerHTML = "Selected: <b>" + fileName + "</b>";
    }

    // Close modal if user clicks outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('uploadModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>