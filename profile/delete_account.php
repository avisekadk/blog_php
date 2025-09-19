<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
header('location: ../login.php');
exit;
}

$user_email = $_SESSION['email'];
$sql_delete = "DELETE FROM user_table WHERE email='$user_email'";
if ($conn->query($sql_delete) === TRUE) {
session_unset();
session_destroy();
header('location: ../login.php');
exit;
} else {
echo "Error deleting account: " . $conn->error;
}
?>