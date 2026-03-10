<?php

require_once('auth.php');
require_once('DBConnection.php');

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<link rel="stylesheet" href="css/bootstrap.min.css">

<script src="js/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</head>

<body class="bg-dark">

<div class="container">

<div class="row justify-content-center align-items-center" style="height:100vh">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h4 class="mb-3 text-center">Finance Tracker Login</h4>

<form id="loginForm">

<div class="mb-3">
<input name="username" class="form-control" placeholder="Username" required>
</div>

<div class="mb-3">
<input name="password" type="password" class="form-control" placeholder="Password" required>
</div>

<button class="btn btn-primary w-100">
Login
</button>

</form>

<div id="loginError" class="text-danger mt-2"></div>

<hr>

<div class="text-center">

<span>Don't have an account?</span>

<br>

<a href="registration.php" class="btn btn-sm btn-success mt-2">
Create Account
</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

$("#loginForm").submit(function(e){

e.preventDefault();

$.post(
"LoginRegistration.php?a=login",
$(this).serialize(),
function(res){

try{

var r = JSON.parse(res);

if(r.status === "success"){
window.location = "./";
}
else{
$("#loginError").text(r.msg);
}

}catch(e){
$("#loginError").text("Login failed");
}

});

});

</script>

</body>
</html>
