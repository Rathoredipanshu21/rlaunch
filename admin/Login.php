<?php
session_start();

$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $error = "An error occurred. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Rlaunch Salon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-red: #E32619;
            --primary-plum: #5C3749;
            --soft-peach: #FFEBE8;
            --white: #FFFFFF;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #5C3749 0%, #3a222e 100%);
            color: var(--white);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .main-container {
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .header img {
            height: 70px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));
        }

        .header h1 {
            font-size: 26px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header h1 span { color: var(--brand-red); }

        .header p {
            font-size: 11px;
            color: var(--soft-peach);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 25px;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            text-align: left;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-top: 5px solid var(--brand-red);
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--soft-peach);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .input-field { position: relative; margin-bottom: 20px; }

        .input-field i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--brand-red);
        }

        .input-field input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            transition: 0.3s;
        }

        .input-field input:focus {
            outline: none;
            border-color: var(--brand-red);
            background: rgba(255, 255, 255, 0.15);
        }

        .login-button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: var(--brand-red);
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            box-shadow: 0 10px 20px rgba(227, 38, 25, 0.3);
        }

        .login-button:hover {
            background: #ff2d1f;
            transform: translateY(-2px);
        }

        .error-message {
            color: #ff9999;
            background: rgba(255, 0, 0, 0.1);
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="header">
            <img src="../Assets/logo2.png" alt="Logo">
            <h1>Rlaunch <span>Salon</span></h1>
            <p>Admin Control Center</p>
        </header>

        <div class="login-box">
            <form method="post">
                <div class="input-group">
                    <label>Username</label>
                    <div class="input-field">
                        <input type="text" name="username" placeholder="Enter Username" required>
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-field">
                        <input type="password" name="password" placeholder="Enter Password" required>
                        <i class="fas fa-key"></i>
                    </div>
                </div>

                <button type="submit" class="login-button">Sign In</button>

                <?php if ($error): ?>
                    <div class="error-message">
                        <i class="fas fa-circle-exclamation"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>