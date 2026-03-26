<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM customers WHERE id=$id");
$row = $result->fetch_assoc();

$error = ""; // Initialize error message

if(isset($_POST['update'])){

    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $contact = $_POST['contact_no'];
    $address = $_POST['address'];

    // Check if email contains uppercase letters
    if($email !== strtolower($email)){
        $error = "Email must be lowercase only!";
    }

    
    // Only update if no error
    if(empty($error)){
        $sql="UPDATE customers SET
        first_name='$first',
        last_name='$last',
        email='$email',
        contact_no='$contact',
        address='$address',
        photo='$photo'
        WHERE id=$id";

        if($conn->query($sql)){
            header("Location: ../index.php?success=updated");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">

<h3>Edit Customer</h3>

<!-- Display error message -->
<?php if(!empty($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>First Name</label>
<input type="text" name="first_name" value="<?= $row['first_name'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Last Name</label>
<input type="text" name="last_name" value="<?= $row['last_name'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" value="<?= $row['email'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Contact</label>
<input type="text" name="contact_no" value="<?= $row['contact_no'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control"><?= $row['address'] ?></textarea>
</div>


<button name="update" class="btn btn-primary">Update</button>
<a href="../index.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script> 
</body>
</html>