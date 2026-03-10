<?php

require_once('auth.php');
require_once('DBConnection.php');

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register</title>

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

<h4 class="mb-3 text-center">Create Account</h4>

<form id="registerForm">

<div class="mb-3">
<input name="fullname" class="form-control" placeholder="Full Name" required>
</div>

<div class="mb-3">
<input name="username" class="form-control" placeholder="Username" required>
</div>

<div class="mb-3">
<input name="password" type="password" class="form-control" placeholder="Password" required>
</div>

<button class="btn btn-success w-100">
Register
</button>

</form>

<div id="registerMsg" class="mt-3 text-center"></div>

<hr>

<div class="text-center">

<a href="login.php" class="btn btn-outline-primary btn-sm">
Back to Login
</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

$("#registerForm").submit(function(e){

e.preventDefault();

$.post(
"LoginRegistration.php?a=register",
$(this).serialize(),
function(res){

try{

var r = JSON.parse(res);

if(r.status === "success"){

$("#registerMsg").html(
"<span class='text-success'>Account created. Redirecting to login...</span>"
);

setTimeout(function(){

window.location = "login.php";

},2000);

}
else{

$("#registerMsg").html(
"<span class='text-danger'>"+r.msg+"</span>"
);

}

}catch(e){

$("#registerMsg").html(
"<span class='text-danger'>Registration failed</span>"
);

}

});

});

</script>

</body>

</html>
