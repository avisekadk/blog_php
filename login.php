<?php
session_start();
include './db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    if ($email == '' || $password == '') {
        $error = "Both fields are required";
    } else {
        $sql = "SELECT * FROM user_table WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $_SESSION['email'] = $email;
            $user = $result->fetch_assoc();
            $_SESSION['name'] = $user['firstname'];
            header('location: ./dashboard.php');
            exit;
        } else {
            $error = "Invalid credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white shadow-lg rounded-xl p-8">
            <h3 class="text-2xl font-bold text-center text-gray-800 mb-6">Login</h3>
            <form action="" method="post">
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="email" id="email">
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="password" id="password">
                </div>
                
                <?php if ($error): ?>
                    <p class="text-red-500 text-xs italic mb-4"><?php echo $error; ?></p>
                <?php endif; ?>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Login
                </button>
                <p class="text-center text-gray-600 text-sm mt-4">
                    Don't have an account? <a href="./register.php" class="font-bold text-blue-600 hover:underline">Register here</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>