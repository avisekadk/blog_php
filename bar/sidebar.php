<?php
$base_path = '/PHP/MyProject/';
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<div id="sidebar" class="bg-white border-r border-slate-200 flex flex-col p-4 w-64 h-screen overflow-y-auto shrink-0 fixed md:static top-0 left-0 z-20 hidden md:flex">
    <a href="<?php echo $base_path; ?>dashboard.php" class="flex items-center gap-2 mb-8 text-decoration-none">
        <span class="bg-indigo-600 text-white rounded-lg p-2">
        </span>
        <span class="text-2xl font-bold text-slate-800 tracking-tight">Dashboard</span>
    </a>

    <ul class="flex flex-col gap-y-2 mb-auto">
        <li>
            <a href="<?php echo $base_path; ?>dashboard.php" class="flex items-center p-2 rounded-lg font-semibold <?php echo ($current_page == 'dashboard.php') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
                Dashboard
            </a>
        </li>
        <li>
            <a href="<?php echo $base_path; ?>blogs/blogs.php" class="flex items-center p-2 rounded-lg font-semibold <?php echo ($current_dir == 'blogs') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
                Blogs
            </a>
        </li>
        <li>
            <a href="<?php echo $base_path; ?>profile/profile.php" class="flex items-center p-2 rounded-lg font-semibold <?php echo ($current_dir == 'profile') ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'; ?>">
                Profile
            </a>
        </li>
    </ul>

    <div class="border-t border-slate-200 pt-4">
        <div class="mb-2"><strong class="text-sm font-medium text-slate-700 break-all"><?php echo $_SESSION['email']; ?></strong></div>
        <a href="<?php echo $base_path; ?>logout.php" class="w-full text-center bg-rose-500 hover:bg-rose-600 transition-colors text-white font-bold py-2 px-4 rounded-lg text-sm">
            Logout
        </a>
    </div>
</div>