<?php require_once 'config/auth_check.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech-Gudang | Inventori Hardware PC</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk Ikon Modern -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

<!-- Navbar -->
<nav class="bg-slate-800/80 backdrop-blur-md border-b-2 border-sky-500 sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <a href="index.php" class="flex items-center space-x-2 text-xl font-black tracking-tight text-sky-400">
                    <i class="fa-solid fa-microchip text-2xl"></i>
                    <span>TECH<span class="text-white font-light">GUDANG</span></span>
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-slate-400 flex items-center space-x-2">
                    <i class="fa-solid fa-circle-user text-sky-400"></i>
                    <span class="text-slate-200 font-medium"><?=enc($_SESSION['username'])?></span>
                    <span class="px-2 py-0.5 text-xs font-bold uppercase rounded border border-sky-500/50 text-sky-400 bg-sky-950/30">
                        <?=enc($_SESSION['role'])?>
                    </span>
                </span>
                <a href="logout.php" class="text-xs font-semibold px-4 py-1.5 rounded-full border border-red-500/50 text-red-400 hover:bg-red-500 hover:text-white transition-all duration-200">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Container Utama -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex-grow py-8 w-full">