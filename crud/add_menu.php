
<!DOCTYPE html>
<html>
<head>
<title>Add Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="container py-5">

<div class="form-box">

<h1 class="mb-4">Add New Menu</h1>

<form action="../admin/menu.php" method="GET">

<input type="text" class="form-control mb-3" placeholder="Menu Name" required>

<select class="form-control mb-3">
<option>Main Course</option>
<option>Japanese</option>
<option>Dessert</option>
</select>

<input type="number" class="form-control mb-3" placeholder="Price" required>

<button class="btn btn-warning">
Save Menu
</button>

</form>

</div>

</div>

</body>
</html>
