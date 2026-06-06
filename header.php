<?php
/**
 * Samreddhi Properties - Common Page Header (PHP)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simple dynamic profile switcher logic
if (isset($_GET['switch_role'])) {
    $_SESSION['role'] = $_GET['switch_role'];
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'user'; // default profile preview
}

$role = $_SESSION['role'];
$badgeColor = ($role === 'admin') ? 'bg-amber-55 text-amber-900' : (($role === 'agent') ? 'bg-secondary text-white' : 'bg-slate-100 text-slate-700');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Samreddhi Properties | Luxury Commercial, Industrial & Residential Property Marketplace</title>
    <meta name="description" content="Discover premium commercial buildings, state-of-the-art warehouses, industrial complexes, and luxury residential estates." />
    
    <!-- Tailwind Play CDN for high fidelity, standalone styling support with zero dependency compilation -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        secondary: '#2563eb',
                        accent: '#f59e0b',
                        back: '#f8fafc'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Space Grotesk', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts Inter & Space Grotesk -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style type="text/css">
        .luxury-shadow {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }
        .glass {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .glass-dark {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        /* Custom scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-back text-primary font-sans antialiased min-h-screen flex flex-col">

    <!-- Active Profile Tester Rail -->
    <div class="bg-primary text-white text-xs px-4 py-2 flex flex-wrap justify-between items-center border-b border-white/10 gap-2 z-50">
        <div class="flex items-center gap-1.5 font-mono">
            <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>ACTIVE PHP DEMO PROFILE: </span>
            <span class="text-accent font-bold uppercase tracking-wide"><?php echo htmlspecialchars($role); ?></span>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-slate-400 hidden sm:inline">Change active role view for demo testing:</span>
            <div class="flex gap-1 bg-slate-800 p-0.5 rounded-lg border border-slate-700">
                <a href="?switch_role=user" class="px-2.5 py-1 rounded-md <?php echo ($role === 'user') ? 'bg-secondary text-white' : 'text-slate-300 hover:text-white'; ?> font-medium transition text-[11px]">User</a>
                <a href="?switch_role=agent" class="px-2.5 py-1 rounded-md <?php echo ($role === 'agent') ? 'bg-secondary text-white' : 'text-slate-300 hover:text-white'; ?> font-medium transition text-[11px]">Agent</a>
                <a href="?switch_role=admin" class="px-2.5 py-1 rounded-md <?php echo ($role === 'admin') ? 'bg-secondary text-white' : 'text-slate-300 hover:text-white'; ?> font-medium transition text-[11px]">Admin</a>
            </div>
        </div>
    </div>

    <!-- Main Dynamic Navigation Header -->
    <header class="sticky top-0 z-40 glass shadow-sm">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex justify-between items-center">
            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-2.5 text-2xl font-bold font-display tracking-tight text-primary py-4">
                <svg class="w-7 h-7 text-secondary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 10.5V20a1 1 0 0 1-1 1h-5v-6h-2v6H6a1 1 0 0 1-1-1v-9.5l7-4.8 7 4.8zM12 2a1 1 0 0 1 .57.18l8 5.5A1 1 0 0 1 20 9.32V20a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V9.32a1 1 0 0 1-.43-.82V8.5L11.43 2.18A1 1 0 0 1 12 2z"/>
                </svg>
                <span>APEX<span class="text-secondary font-medium">ESTATE</span></span>
            </a>

            <!-- Desktop Items -->
            <nav class="hidden md:flex items-center gap-8 font-medium text-slate-600">
                <a href="index.php" class="hover:text-secondary transition text-sm">Home</a>
                <a href="properties.php" class="hover:text-secondary transition text-sm">Browse Properties</a>
                <a href="about.php" class="hover:text-secondary transition text-sm">About us</a>
                <a href="contact.php" class="hover:text-secondary transition text-sm">Contact Us</a>
                <a href="dashboard.php" class="hover:text-secondary transition text-sm flex items-center gap-1.5">
                    Workspace Portal
                    <span class="text-[9px] bg-secondary/15 text-secondary px-2 py-0.5 rounded-full font-extrabold uppercase tracking-widest"><?php echo htmlspecialchars($role); ?></span>
                </a>
            </nav>

            <!-- Right-Side Buttons -->
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="hidden sm:inline-flex items-center gap-1.5 bg-primary text-white text-xs px-4.5 py-2.5 rounded-xl hover:bg-primary/95 transition font-bold luxury-shadow uppercase tracking-wide">
                    <span>Broker Console</span>
                </a>
                
                <!-- Mobile burger button toggle -->
                <button onclick="document.getElementById('mobile-nav-panel').classList.toggle('hidden')" class="md:hidden p-2 text-slate-700 hover:bg-slate-100 rounded-xl transition cursor-pointer" aria-label="Toggle Navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation view menu -->
        <div id="mobile-nav-panel" class="hidden md:hidden border-t border-slate-100 bg-white">
            <div class="px-4 py-4 space-y-2 flex flex-col font-medium">
                <a href="index.php" class="px-3 py-2 rounded-xl text-slate-800 hover:bg-slate-50 hover:text-secondary text-sm transition">Home</a>
                <a href="properties.php" class="px-3 py-2 rounded-xl text-slate-800 hover:bg-slate-50 hover:text-secondary text-sm transition">Browse Properties</a>
                <a href="about.php" class="px-3 py-2 rounded-xl text-slate-800 hover:bg-slate-50 hover:text-secondary text-sm transition">About Us</a>
                <a href="contact.php" class="px-3 py-2 rounded-xl text-slate-800 hover:bg-slate-50 hover:text-secondary text-sm transition">Contact Us</a>
                <a href="dashboard.php" class="px-3 py-2 rounded-xl text-slate-800 hover:bg-slate-50 hover:text-secondary text-sm transition flex justify-between items-center">
                    <span>Workspace Console</span>
                    <span class="text-[9px] bg-secondary text-white px-2 py-0.5 rounded-full font-bold uppercase"><?php echo htmlspecialchars($role); ?></span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main dynamic body content window wrap -->
    <main class="flex-grow shrink-0">
