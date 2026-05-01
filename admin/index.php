<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Rlaunch Salon</title>
    <link rel="icon" type="image/png" href="../Assets/icon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-red: #E32619;
            --primary-plum: #5C3749;
            --soft-peach: #FFEBE8;
            --sidebar-bg: #5C3749;
            --sidebar-hover: rgba(227, 38, 25, 0.1);
        }

        body { font-family: 'Poppins', sans-serif; background-color: #fdf8f7; overflow: hidden; }

        /* --- Sidebar Styling --- */
        .sidebar {
            background: var(--sidebar-bg);
            background-image: linear-gradient(180deg, #5C3749 0%, #3d2531 100%);
            transition: all 0.3s ease;
            height: 100vh;
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 14px 24px;
            color: var(--soft-peach);
            font-weight: 500;
            font-size: 0.9rem;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background-color: var(--sidebar-hover); 
            color: white;
            border-left-color: var(--brand-red);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(227, 38, 25, 0.15), transparent);
            color: white;
            border-left-color: var(--brand-red);
            font-weight: 700;
        }

        .nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.3);
            padding: 25px 24px 10px;
            font-weight: 800;
            letter-spacing: 0.1em;
        }

        .top-header {
            background: white;
            border-bottom: 3px solid var(--brand-red);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        #main-content-wrapper { height: 100vh; display: flex; flex-direction: column; }
        iframe { width: 100%; height: 100%; border: none; }

        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -100%; z-index: 50; width: 280px; }
            .sidebar.active { left: 0; }
        }
    </style>
</head>
<body>

    <div id="overlay" class="fixed inset-0 bg-black/60 z-40 hidden"></div>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar w-72 flex-shrink-0">
            <div class="p-6 border-bottom border-white/10 flex items-center gap-3">
                <img src="../Assets/logo2.png" alt="Logo" class="w-12">
                <div>
                    <h1 class="text-white font-black text-sm leading-none">RLAUNCH</h1>
                    <span class="text-[#E32619] text-[9px] font-bold uppercase tracking-widest">Salon Academy</span>
                </div>
            </div>

            <nav class="sidebar-nav overflow-y-auto">
                <div class="nav-label">Analytics</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-gauge-high mr-3"></i> Dashboard
                </a>

                <div class="nav-label">Salon Content</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images mr-3"></i> Hero Banners
                </a>
                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-scissors mr-3"></i> Our Services
                </a>
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-wand-magic-sparkles mr-3"></i> Manage Gallery
                </a>
                <a href="manage_booking.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-wand-magic-sparkles mr-3"></i> Manage Bookings
                </a>

                <div class="nav-label">Appointments</div>
                <a href="manage_booking.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-wand-magic-sparkles mr-3"></i> Manage Bookings
                </a>

                <div class="nav-label">Settings</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-user-lock mr-3"></i> Security
                </a>
            </nav>

            <div class="absolute bottom-0 w-72 p-4 bg-black/20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#E32619] flex items-center justify-center text-white font-bold">A</div>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-white uppercase">Salon Admin</p>
                        <a href="logout.php" class="text-[10px] text-red-400 font-bold uppercase flex items-center gap-1">
                            <i class="fa-solid fa-power-off"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div id="main-content-wrapper" class="flex-1">
            <header class="top-header h-16 flex items-center justify-between px-6">
                <div class="flex items-center gap-4">
                    <button id="menu-toggle" class="md:hidden text-[#5C3749] text-xl">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h2 id="page-title" class="text-xs font-black text-gray-700 uppercase tracking-widest">Dashboard</h2>
                </div>

                <div class="flex items-center gap-4">
                    <a href="../index.php" target="_blank" class="text-[10px] font-black text-[#5C3749] border-2 border-[#5C3749] px-3 py-1.5 rounded-full hover:bg-[#5C3749] hover:text-white transition-all uppercase">
                        View Site
                    </a>
                </div>
            </header>

            <main class="flex-1 relative">
                <iframe id="content-frame" name="content-frame" src="dashboard.php"></iframe>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        menuToggle.onclick = () => { sidebar.classList.toggle('active'); overlay.classList.toggle('hidden'); };
        overlay.onclick = () => { sidebar.classList.remove('active'); overlay.classList.add('hidden'); };

        links.forEach(link => {
            link.onclick = function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                pageTitle.textContent = this.textContent.trim();
                if(window.innerWidth < 768) { sidebar.classList.remove('active'); overlay.classList.add('hidden'); }
            };
        });
    </script>
</body>
</html>