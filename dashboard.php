<?php
session_start();
include './db.php'; 

if (!isset($_SESSION['email'])) {
    header('location: ./login.php');
    exit;
}

$total_blogs = 0;
$total_authors = 0;
$user_posts = 0;

$sql_total = "SELECT COUNT(*) as total FROM blog_title";
$result_total = $conn->query($sql_total);
if ($result_total && $result_total->num_rows > 0) {
    $row = $result_total->fetch_assoc();
    $total_blogs = $row['total'];
}

$sql_authors = "SELECT COUNT(DISTINCT authorname) as authors FROM blog_title";
$result_authors = $conn->query($sql_authors);
if ($result_authors && $result_authors->num_rows > 0) {
    $row = $result_authors->fetch_assoc();
    $total_authors = $row['authors'];
}

if (isset($_SESSION['name'])) {
    $current_user_name = $conn->real_escape_string($_SESSION['name']);
    $sql_user = "SELECT COUNT(*) as user_posts FROM blog_title WHERE authorname = '$current_user_name'";
    $result_user = $conn->query($sql_user);
    if ($result_user && $result_user->num_rows > 0) {
        $row = $result_user->fetch_assoc();
        $user_posts = $row['user_posts'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100">

<div class="flex h-screen">

    <?php include './bar/sidebar.php'; ?>
    
    <div class="flex-grow flex flex-col overflow-hidden">
        
        <?php include './bar/navbar.php'; ?>

        <main class="p-6 md:p-8 flex-grow overflow-y-auto">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg flex items-center gap-4">
                    <div class="bg-indigo-100 text-indigo-600 p-3 rounded-lg"><class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Total Blogs</p>
                        <p class="text-2xl font-bold text-slate-800"><?php echo $total_blogs; ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex items-center gap-4">
                    <div class="bg-emerald-100 text-emerald-600 p-3 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-1a6 6 0 00-5.176-5.97M15 21H9" /></svg></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Authors</p>
                        <p class="text-2xl font-bold text-slate-800"><?php echo $total_authors; ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex items-center gap-4">
                    <div class="bg-sky-100 text-sky-600 p-3 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Your Posts</p>
                        <p class="text-2xl font-bold text-slate-800"><?php echo $user_posts; ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex items-center gap-4">
                    <div class="bg-amber-100 text-amber-600 p-3 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg></div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Comments</p>
                        <p class="text-2xl font-bold text-slate-800">352</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-white rounded-xl shadow-lg">
                <h3 class="text-lg font-semibold text-slate-800 p-4 border-b border-slate-200">Recent Blogs</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="text-xs text-slate-700 uppercase bg-slate-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">Title</th>
                                <th scope="col" class="px-6 py-3">Author</th>
                                <th scope="col" class="px-6 py-3 hidden sm:table-cell">Status</th>
                                <th scope="col" class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_recent = "SELECT id, blogtitle, authorname FROM blog_title ORDER BY id DESC LIMIT 10";
                            $result_recent = $conn->query($sql_recent);

                            if ($result_recent && $result_recent->num_rows > 0) {
                                while ($row = $result_recent->fetch_assoc()) {
                                    echo "<tr class='bg-white border-b border-slate-200 hover:bg-slate-50'>";
                                    echo "<td class='px-6 py-4 font-medium text-slate-900'>" . htmlspecialchars($row['blogtitle']) . "</td>";
                                    echo "<td class='px-6 py-4'>" . htmlspecialchars($row['authorname']) . "</td>";
                                    echo "<td class='px-6 py-4 hidden sm:table-cell'><span class='bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded'>Published</span></td>";
                                    echo "<td class='px-6 py-4 text-right'>";
                                    echo "<a href='./blogs/view.php?id=" . $row['id'] . "' class='font-medium text-indigo-600 hover:underline mr-3'>View</a>";
                                    echo "<a href='./blogs/edit.php?id=" . $row['id'] . "' class='font-medium text-slate-600 hover:underline'>Edit</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr class='bg-white border-b border-slate-200'>";
                                echo "<td colspan='4' class='px-6 py-4 text-center text-slate-500'>No blog posts found. <a href='./blogs/add.php' class='text-indigo-600 hover:underline'>Create your first post!</a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h4 class="text-lg font-semibold text-slate-800 mb-2">Quick Actions</h4>
                    <div class="space-y-3">
                        <a href="./blogs/add.php" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">
                            Write New Post
                        </a>
                        <a href="./blogs/blogs.php" class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium py-2 px-4 rounded-lg text-center transition-colors">
                            View All Posts
                        </a>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h4 class="text-lg font-semibold text-slate-800 mb-2">Your Stats</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-slate-600">Posts Published:</span>
                            <span class="font-semibold text-slate-800"><?php echo $user_posts; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Account Status:</span>
                            <span class="text-green-600 font-semibold">Active</span>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h4 class="text-lg font-semibold text-slate-800 mb-2">Account</h4>
                    <div class="space-y-3">
                        <a href="./profile/profile.php" class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium py-2 px-4 rounded-lg text-center transition-colors">
                            View Profile
                        </a>
                        <a href="./profile/settings.php" class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-medium py-2 px-4 rounded-lg text-center transition-colors">
                            Settings
                        </a>
                    </div>
                </div>
            </div>
        </main>

    </div>
</div>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const sidebar = document.getElementById('sidebar');
    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });
    }
</script>

</body>
</html>