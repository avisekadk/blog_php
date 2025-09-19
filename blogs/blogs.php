<?php
session_start();
include '../db.php';
if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs Dashboard</title>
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
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 tracking-tight">Blog Posts</h2>
                    <p class="text-sm text-slate-600 mt-1">Manage all your articles from one place.</p>
                </div>
                <a href="./add.php" class="w-full md:w-auto flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition-transform transform hover:scale-105">
                    <span>Add Blog</span>
                </a>
            </div>

            <div class="mb-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    </span>
                    <input type="text" id="searchInput" class="w-full text-sm pl-10 pr-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Search by author...">
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm text-left text-slate-600" id="blogsTable">
                    <thead class="text-xs text-slate-700 uppercase bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3">#</th>
                            <th scope="col" class="px-4 py-3">Title</th>
                            <th scope="col" class="px-4 py-3">Image</th>
                            <th scope="col" class="px-4 py-3">Content Snippet</th>
                            <th scope="col" class="px-4 py-3">Author</th>
                            <th scope="col" class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
            
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM blog_title ORDER BY id DESC";
                        $result = $conn->query($sql);
                        $i = 1;

                        while($row = $result->fetch_assoc()){ ?>

                        <tr class="bg-white border-b border-slate-200 hover:bg-slate-50 text-xs md:text-sm">
                            <td class="px-4 py-3 font-medium text-slate-500"><?php echo $i; ?></td>
                            <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap"><?php echo htmlspecialchars($row['blogtitle']); ?></td>
                            <td class="px-4 py-3"><img class="w-16 h-16 object-cover rounded-md" src="<?php echo htmlspecialchars($row['image']); ?>" alt="Blog Image"></td>
                            <td class="px-4 py-3 max-w-xs truncate"><?php echo htmlspecialchars($row['blogcontent']); ?></td>
                            <td class="px-4 py-3 whitespace-nowrap"><?php echo htmlspecialchars($row['authorname']); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="flex items-center gap-1 font-semibold text-sky-700 bg-sky-100 hover:bg-sky-200 py-1 px-3 rounded-full text-xs transition-colors">
                                        <span>Edit</span>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="flex items-center gap-1 font-semibold text-rose-700 bg-rose-100 hover:bg-rose-200 py-1 px-3 rounded-full text-xs transition-colors">
                                        <span>Delete</span>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <?php
                        $i++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</div>
<script>
</script>
</body>
</html>