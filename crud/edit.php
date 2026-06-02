<?php
include '../config/database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM menu WHERE id='$id'");
$menu = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    mysqli_query($conn,"UPDATE menu SET
    name='$name',
    category='$category',
    price='$price'
    WHERE id='$id'");

    header('Location: ../admin/dashboard.php');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="form-page">

<div class="form-card">

<h1>Edit Menu</h1>

<form method="POST">

<input type="text" name="name" value="<?= $menu['name']; ?>" class="form-control mb-3">

<select name="category" class="form-control mb-3">

<option value="Main Course" <?= $menu['category']=='Main Course' ? 'selected' : ''; ?>>
Main Course
</option>

<option value="Japanese" <?= $menu['category']=='Japanese' ? 'selected' : ''; ?>>
Japanese
</option>

<option value="Dessert" <?= $menu['category']=='Dessert' ? 'selected' : ''; ?>>
Dessert
</option>

</select>

<input type="number" name="price" value="<?= $menu['price']; ?>" class="form-control mb-4">

<button name="update" class="btn btn-warning">
Update Menu
</button>

<a href="../admin/dashboard.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>
