<?php
session_start();
include './db.php';

$errorfirst = $errorsecond = $errorthird = $errorfourth = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        $sql = "INSERT INTO user_table (firstname,lastname,email,password) VALUES ('$firstname','$lastname','$email','$password')";
        if ($conn->query($sql) === TRUE) {
            header('location: ./login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center py-8">
    <div class="w-full max-w-md">
        <div class="bg-white shadow-lg rounded-xl p-8">
            <h3 class="text-2xl font-bold text-center text-gray-800 mb-6">Register</h3>
            <form action="" method="post">
                <div class="mb-4">
                    <label for="firstname" class="block text-gray-700 text-sm font-bold mb-2">First Name</label>
                    <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="firstname" id="firstname">
                    <p class="text-red-500 text-xs italic mt-1"><?php echo $errorfirst; ?></p>
                </div>
                <div class="mb-4">
                    <label for="lastname" class="block text-gray-700 text-sm font-bold mb-2">Last Name</label>
                    <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="lastname" id="lastname">
                    <p class="text-red-500 text-xs italic mt-1"><?php echo $errorsecond; ?></p>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="email" id="email">
                    <p class="text-red-500 text-xs italic mt-1"><?php echo $errorthird; ?></p>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" name="password" id="password">
                    <p class="text-red-500 text-xs italic mt-1"><?php echo $errorfourth; ?></p>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Register
                </button>
                <p class="text-center text-gray-600 text-sm mt-4">
                    Already have an account? <a href="./login.php" class="font-bold text-blue-600 hover:underline">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>