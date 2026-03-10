<?php
require_once("auth.php");
require_once("DBConnection.php");
require_once("Master.php");

$page = $_GET['page'] ?? "home";

$title = ucfirst($page);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= $title ?> | Finance Tracker</title>

<link rel="stylesheet" href="css/bootstrap.min.css">

<script src="js/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="./">Finance Tracker</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navMenu">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link <?= ($page=="home")?'active':'' ?>" href="./">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="expenses")?'active':'' ?>" href="?page=expenses">Expenses</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="earnings")?'active':'' ?>" href="?page=earnings">Earnings</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="subscriptions")?'active':'' ?>" href="?page=subscriptions">Subscriptions</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="dues")?'active':'' ?>" href="?page=dues">Upcoming Dues</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="wallet")?'active':'' ?>" href="?page=wallet">Wallet</a>
</li>

<li class="nav-item">
<a class="nav-link <?= ($page=="reports")?'active':'' ?>" href="?page=reports">Reports</a>
</li>

<?php if($_SESSION['type']==1): ?>

<li class="nav-item">
<a class="nav-link <?= ($page=="users")?'active':'' ?>" href="?page=users">Users</a>
</li>

<?php endif; ?>

</ul>

<span class="navbar-text text-white me-3">
Hello <?= $_SESSION['fullname'] ?>
</span>

<a class="btn btn-sm btn-outline-light" href="LoginRegistration.php?a=logout">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<?php

$file = $page.".php";

if(file_exists($file)){
include($file);
}else{
echo "<h3>Page not found</h3>";
}

?>

</div>

</body>

</html>