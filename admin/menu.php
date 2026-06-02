
<?php include '../data/menus.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Menu Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="layout">

<div class="sidebar">
<h2>OLD SKY</h2>

<a href="dashboard.php">Dashboard</a>
<a href="menu.php" class="active">Menu</a>
<a href="../crud/add_menu.php">Add Menu</a>

</div>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">
<h1>Menu Management</h1>

<a href="../crud/add_menu.php" class="btn btn-warning">
Tambah Menu
</a>
</div>

<div class="table-box">

<table class="table table-dark table-hover">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($menus as $menu): ?>

<tr>

<td><?= $menu['id']; ?></td>
<td><?= $menu['name']; ?></td>
<td><?= $menu['category']; ?></td>
<td>Rp <?= $menu['price']; ?></td>

<td>
<a href="../crud/edit_menu.php?id=<?= $menu['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="../crud/delete_menu.php?id=<?= $menu['id']; ?>" class="btn btn-danger btn-sm">
Delete
</a>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>
</div>

</body>
</html>
