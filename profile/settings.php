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

$errorfirst = $errorsecond = $errorthird = $errorfourth = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_info'])) {
        $firstname = htmlspecialchars($_POST['firstname']);
        $lastname = htmlspecialchars($_POST['lastname']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        if ($firstname == '') $errorfirst = 'The first name is required';
        if ($lastname == '') $errorsecond = 'The last name is required';
        if ($email == '') $errorthird = 'The email is required';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorthird = "Enter a valid email";
        if ($password == '') $errorfourth = 'The password is required';

        if (!$errorfirst && !$errorsecond && !$errorthird && !$errorfourth) {
            $sql_update = "UPDATE user_table SET firstname='$firstname', lastname='$lastname', email='$email', password='$password' WHERE email='$user_email'";
            if ($conn->query($sql_update) === TRUE) {
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $firstname;
                $message = 'Information updated successfully';
                $user['firstname'] = $firstname;
                $user['lastname'] = $lastname;
                $user['email'] = $email;
                $user['password'] = $password;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100 h-screen overflow-hidden">
<div class="flex h-full">
    <?php include "../bar/sidebar.php" ?>

    <div class="flex-grow flex flex-col h-full overflow-y-auto">
        <?php include "../bar/navbar.php"; ?>
        <main class="p-4 sm:p-6 flex-grow overflow-y-auto">
            <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-xl font-bold text-slate-800 mb-5">Account Settings</h2>
                
                <?php if ($message): ?>
                    <div class="bg-emerald-50 text-emerald-700 text-sm font-semibold p-3 rounded-lg mb-4" role="alert">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <form action="" method="post">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="mb-3">
                            <label for="firstname" class="block text-slate-700 text-xs font-semibold mb-1">First Name</label>
                            <input type="text" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" name="firstname" id="firstname" value="<?php echo $user['firstname']; ?>">
                            <p class="text-rose-500 text-xs mt-1"><?php echo $errorfirst; ?></p>
                        </div>
                        <div class="mb-3">
                            <label for="lastname" class="block text-slate-700 text-xs font-semibold mb-1">Last Name</label>
                            <input type="text" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" name="lastname" id="lastname" value="<?php echo $user['lastname']; ?>">
                            <p class="text-rose-500 text-xs mt-1"><?php echo $errorsecond; ?></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="block text-slate-700 text-xs font-semibold mb-1">Email</label>
                        <input type="email" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" name="email" id="email" value="<?php echo $user['email']; ?>">
                        <p class="text-rose-500 text-xs mt-1"><?php echo $errorthird; ?></p>
                    </div>
                    <div class="mb-5">
                        <label for="password" class="block text-slate-700 text-xs font-semibold mb-1">Password</label>
                        <input type="password" class="w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" name="password" id="password" value="<?php echo $user['password']; ?>">
                        <p class="text-rose-500 text-xs mt-1"><?php echo $errorfourth; ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="submit" name="update_info" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-5 rounded-lg text-xs transition-transform transform hover:scale-105">Update Info</button>
                        <a href="./profile.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-2 px-5 rounded-lg text-xs transition-colors">Back</a>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-200">
                    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg">
                        <h5 class="text-rose-800 font-bold text-sm">Danger Zone</h5>
                        <p class="text-rose-700 text-xs mt-1">Once you delete your account, this action cannot be undone.</p>
                        <a href="./delete_account.php" class="mt-3 inline-block bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition-colors" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">Delete Account</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>