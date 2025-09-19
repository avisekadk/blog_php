<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}

$user_email = $_SESSION['email'];
$sql = "SELECT * FROM user_table WHERE email='$user_email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100">
<div class="flex">
    <?php include "../bar/sidebar.php" ?>

    <div class="flex-grow flex flex-col min-h-screen">
        <?php include "../bar/navbar.php"; ?>
        <main class="p-4 sm:p-6 flex-grow">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row items-center gap-5 mb-6 pb-6 border-b border-slate-200">
                        <div class="relative">
                            <div class="bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 text-3xl sm:text-4xl font-bold">
                                <?php echo strtoupper(substr($user['firstname'], 0, 1)); ?>
                            </div>
                        </div>
                        <div class="w-full text-center sm:text-left">
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight"><?php echo $user['firstname'] . ' ' . $user['lastname']; ?></h3>
                            <p class="text-slate-500 mt-1 text-sm"><?php echo $user['email']; ?></p>
                            <a href="./settings.php" class="mt-3 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-transform transform hover:scale-105 text-xs">
                                Edit Profile
                            </a>
                        </div>
                    </div>

                    <h4 class="text-base sm:text-lg font-bold text-slate-800 mb-4">Your Information</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <h6 class="text-xs font-semibold text-slate-500">First Name</h6>
                            <p class="text-sm text-slate-800 font-medium"><?php echo $user['firstname']; ?></p>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <h6 class="text-xs font-semibold text-slate-500">Last Name</h6>
                            <p class="text-sm text-slate-800 font-medium"><?php echo $user['lastname']; ?></p>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <h6 class="text-xs font-semibold text-slate-500">Email Address</h6>
                            <p class="text-sm text-slate-800 font-medium break-all"><?php echo $user['email']; ?></p>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <h6 class="text-xs font-semibold text-slate-500">Password</h6>
                            <p class="text-sm text-slate-800 font-medium tracking-widest">••••••••</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>