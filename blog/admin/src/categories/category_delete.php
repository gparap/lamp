<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] .'/blog/config/config.php');
require_once('../utils/functions.php');
checkUserAuthentication();

//connect to database
$connection = connectToDatabase();

//get category id to be deleted
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === FALSE || $id < 1) {
    http_response_code(400);
    exit('Category id is invalid');
}

//count category posts
$posts = 0;
$sql = "SELECT posts FROM categories WHERE id='$id'";
$results = mysqli_query($connection, $sql);
while ($row = mysqli_fetch_assoc($results)) {
    $posts = $row['posts'];
}

//delete category only if it is empty
if ($posts == 0) {
    $sql = "DELETE FROM categories WHERE id='$id'";
    mysqli_query($connection, $sql);
} else {
    echo "<script>alert('category is not empty.');</script>";
}

//redirect to categories
$location = ADMIN_URL . "/src/categories/categories.php";
echo '<script>window.location.href = "'.$location.'";</script>';

//!!! important
$connection->close();
?>