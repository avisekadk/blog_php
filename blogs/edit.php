<?php
session_start();
include '../db.php'; 

if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('location: ./blogs.php'); 
    exit;
}

$edited_id = $_GET['id']; 
$blogtitle = $authorname = $blogcontent = '';
$titleerror = $nameerror = $contenterror = '';

$sql_select = "SELECT * FROM blog_title WHERE id='$edited_id'";
$result_select = $conn->query($sql_select);

if ($result_select && $result_select->num_rows > 0){
    $row = $result_select->fetch_assoc();
    $blogtitle = $row['blogtitle'];
    $authorname = $row['authorname'];
    $blogcontent = $row['blogcontent'];
    $old_image = $row['image']; 
} else {
    echo "Blog post not found.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $blogtitle   = htmlspecialchars($_POST['blogtitle']);
    $authorname  = htmlspecialchars($_POST['authorname']);
    $blogcontent = htmlspecialchars($_POST['blogcontent']);
    $filepath = $old_image; 

    if (empty($blogtitle)) $titleerror = 'Title is required';
    if (empty($authorname)) $nameerror = 'Author name is required';
    if (empty($blogcontent)) $contenterror = 'Description is required';

    if (empty($titleerror) && empty(
        $nameerror) && empty($contenterror)) {
        if (!empty($_FILES["image"]["name"])) {
            $filename = time() . '_' . basename($_FILES["image"]["name"]);
            $file = "uploads/" . $filename;

            if (!empty($old_image) && file_exists($old_image)) {
                unlink($old_image);
            }

            if (move_uploaded_file($_FILES['image']['tmp_name'], $file)) {
                $filepath = $file;
            } else {
                echo "Failed to upload image.";
                exit;
            }
        }
        
        $sql_update = "UPDATE blog_title SET blogtitle='$blogtitle', authorname='$authorname', blogcontent='$blogcontent', image='$filepath' WHERE id='$edited_id'";
        if ($conn->query($sql_update) === TRUE) {
            header('location: ./blogs.php');
            exit;
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100">
<div class="flex">
    <?php include "../bar/sidebar.php"; ?>

    <div class="flex-grow flex flex-col min-h-screen">
        <?php include "../bar/navbar.php"; ?>
        <main class="p-4 sm:p-6 flex-grow">
            <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-6">Edit Blog Post</h2>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $edited_id); ?>" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label for="title" class="block text-slate-700 text-sm font-semibold mb-2">Blog Title</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            </span>
                            <input type="text" name="blogtitle" class="w-full text-sm pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="title" value="<?php echo htmlspecialchars($blogtitle); ?>">
                        </div>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $titleerror; ?></p>
                    </div>

                    <div class="mb-4">
                        <label for="author" class="block text-slate-700 text-sm font-semibold mb-2">Author Name</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            </span>
                            <input type="text" name="authorname" class="w-full text-sm pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="author" value="<?php echo htmlspecialchars($authorname); ?>">
                        </div>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $nameerror; ?></p>
                    </div>

                    <div class="mb-6">
                        <label for="content" class="block text-slate-700 text-sm font-semibold mb-2">Blog Content</label>
                        <textarea name="blogcontent" class="w-full text-sm px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="content" rows="6"><?php echo htmlspecialchars($blogcontent); ?></textarea>
                        <p class="text-rose-500 text-xs mt-1"><?php echo $contenterror; ?></p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-slate-700 text-sm font-semibold mb-2">Current Featured Image</label>
                        <img src="<?php echo $old_image; ?>" class="w-32 h-32 object-cover rounded-md" alt="Blog Image">
                    </div>
                    <div class="mb-4">
                        <label for="image" class="block text-slate-700 text-sm font-semibold mb-1">Upload New Image</label>
                        <input type="file" name="image" id="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">Save Changes</button>
                        <a href="./blogs.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-2 px-4 rounded-lg text-sm transition-colors">Back</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>