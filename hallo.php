<?php
// hallo.php

// Contoh sederhana halaman Hallo
$title = "Halaman Hallo";
$name = "Teman Programmer 👋";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #2c3e50;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            text-decoration: none;
            color: white;
            background-color: #3498db;
            border-radius: 8px;
        }
        a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <h1>Hallo, <?= $name ?>!</h1>
    <p>Selamat datang di halaman hallo PHP kamu 🚀</p>
    <a href="index.php">Kembali ke Beranda</a>
</body>
</html>
