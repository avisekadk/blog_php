<?php
include "../db.php";
$id = $_GET['id'];
$sql = "DELETE FROM blog_title WHERE id='$id'";
$result = $conn->query($sql);
if($result === TRUE){
    header('location: ./blogs.php');
    exit();
} else {
    echo 'Error Deleting';
}

?>