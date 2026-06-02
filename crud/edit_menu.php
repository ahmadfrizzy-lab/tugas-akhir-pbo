
<?php
$id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="container py-5">

<div class="form-box">

<h1 class="mb-4">Edit Menu #<?= $id; ?></h1>

<form action="../admin/menu.php" method="GET">

<input type="text" class="form-control mb-3" value="Sample Menu">

<select class="form-control mb-3">
<option>Main Course</option>
<option>Japanese</option>
</select>

<input type="number" class="form-control mb-3" value="250000">

<button class="btn btn-warning">
Update Menu
</button>

</form>

</div>

</div>

</body>
</html>
