<?php
include 'db.php';

if(isset($_POST['submit'])){

$first = $_POST['first_name'];
$last = $_POST['last_name'];
$gender = $_POST['gender'];
$email = strtolower($_POST['email']);
$address = $_POST['address'];
$contact = $_POST['contact_no'];
$birthday = $_POST['birthday'];
$status = $_POST['status'];

$photo = "";

/* PHOTO UPLOAD */
if(isset($_FILES['photo']) && $_FILES['photo']['name']!=""){

$upload_dir = "../uploads/";

$photo = time()."_".$_FILES['photo']['name'];

move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir.$photo);

}

/* CUSTOMER CODE GENERATOR */

$result = $conn->query("SELECT id FROM customers ORDER BY id DESC LIMIT 1");

$row = $result->fetch_assoc();

$next_id = $row ? $row['id'] + 1 : 1;

$customer_code = "CUST-".str_pad($next_id,4,"0",STR_PAD_LEFT);

/* INSERT CUSTOMER */

$sql = "INSERT INTO customers
(customer_code, first_name, last_name, gender, email, address, contact_no, birthday, status, photo)
VALUES
('$customer_code','$first','$last','$gender','$email','$address','$contact','$birthday','$status','$photo')";

if($conn->query($sql)){

header("Location: ../index.php?success=added");
exit();

}else{

echo "Error: ".$conn->error;

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Customer</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-4">

<h3>Add Customer</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>First Name</label>
<input type="text" name="first_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Last Name</label>
<input type="text" name="last_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Gender</label>
<select name="gender" class="form-control" required>
<option value="">Select</option>
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Contact</label>
<input type="text" name="contact_no" class="form-control" required>
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Birthday</label>
<input type="date" name="birthday" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-control">
<option>Active</option>
<option>Inactive</option>
</select>
</div>


<button name="submit" class="btn btn-success">Save Customer</button>

<a href="../index.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</body>
</html>