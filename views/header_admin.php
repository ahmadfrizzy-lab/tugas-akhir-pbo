<?php
// Header dashboard admin/kasir.
// Dipisah agar tidak perlu menulis ulang HTML head di setiap halaman.
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Old Sky Panel'; ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/admin.css?v=8">
</head>
<body>
<div class="app-layout">
