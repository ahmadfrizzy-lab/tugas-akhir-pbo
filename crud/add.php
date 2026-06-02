<?php
include '../config/database.php';

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    mysqli_query($conn,"INSERT INTO menu(name,category,price)
    VALUES('$name','$category','$price')");

    header('Location: ../admin/dashboard.php');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="form-page">

<div class="form-card">

<h1>Add New Menu</h1>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Menu Name" required>

<select name="category" class="form-control mb-3">
<option>Main Course</option>
<option>Japanese</option>
<option>Dessert</option>
</select>

<input type="number" name="price" class="form-control mb-4" placeholder="Price" required>

<button name="save" class="btn btn-warning">
Save Menu
</button>

<a href="../admin/dashboard.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>
