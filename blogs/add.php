<?php

session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}

$image = '';
$imageerror = $titleerror = $nameerror = $contenterror = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $blogtitle   = htmlspecialchars(trim($_POST['blogtitle']));
    $authorname  = htmlspecialchars(trim($_POST['authorname']));
    $blogcontent = htmlspecialchars(trim($_POST['blogcontent']));
    $image       = $_FILES['image'];
    $filename = $image['name'];
    $filepath = "uploads/" . basename($filename);

    if ($blogtitle == '') $titleerror = 'Title is required';
    if ($authorname == '')  $nameerror = 'Author name is required';
    if ($blogcontent == '') $contenterror = 'Description is required';
    if ($filename == '') $imageerror = 'Image is required';

    if (empty($titleerror) && empty($nameerror) && empty($contenterror) && empty($imageerror)) {

        if (move_uploaded_file($image["tmp_name"], $filepath)) {
            $sql = "INSERT INTO blog_title (blogtitle, authorname, blogcontent, image) 
                    VALUES ('$blogtitle', '$authorname', '$blogcontent', '$filepath')";

            if ($conn->query($sql) === TRUE) {
                header("Location: ./blogs.php");
                exit;
            } else {
                echo "Database Error: " . $conn->error;
            }
        } else {
            $imageerror = "Failed to upload image. Check folder permissions.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
<div class="flex">
    <?php include "../bar/sidebar.php" ?>
    <div class="flex-grow flex flex-col">
        <?php include "../bar/navbar.php"; ?>
        <main class="p-4 flex-grow flex items-center justify-center">
            <div class="max-w-xl w-full bg-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-xl font-bold text-slate-800 mb-4 text-center">Create a New Blog Post</h2>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="block text-slate-700 text-sm font-semibold mb-1">Blog Title</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            </span>
                            <input type="text" name="blogtitle" class="w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" id="title" placeholder="e.g., The Future of Web Development">
                        </div>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $titleerror; ?></p>
                    </div>
                    <div class="mb-3">
                        <label for="author" class="block text-slate-700 text-sm font-semibold mb-1">Author Name</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            </span>
                            <input type="text" name="authorname" class="w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" id="author" placeholder="e.g., John Doe">
                        </div>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $nameerror; ?></p>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="block text-slate-700 text-sm font-semibold mb-1">Blog Content</label>
                        <textarea name="blogcontent" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" id="content" rows="6" placeholder="Write your amazing blog post here..."></textarea>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $contenterror; ?></p>
                    </div>
                    <div class="mb-4">
                        <label for="image" class="block text-slate-700 text-sm font-semibold mb-1">Featured Image</label>
                        <input type="file" name="image" id="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $imageerror; ?></p>
                    </div>
                    <div class="flex items-center gap-2 justify-end">
                        <a href="./blogs.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-2 px-4 rounded-lg text-sm transition-colors">Back</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">Publish Post</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>