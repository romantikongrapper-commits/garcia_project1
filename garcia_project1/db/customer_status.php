<?php
include 'db.php';

if(isset($_POST['id']) && isset($_POST['status'])){
    $id = (int)$_POST['id'];
    $status = $_POST['status'] === 'Active' ? 'Active' : 'Inactive';

    $conn->query("UPDATE customers SET status='$status' WHERE id=$id");

    // Redirect back to the previous page
    $redirect = $_SERVER['HTTP_REFERER'] ?? '../index.php';
    header("Location: $redirect");
    exit();
}
?>