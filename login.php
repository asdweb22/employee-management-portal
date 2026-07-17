<?php

session_start();
include 'config/database.php';

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE email = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password, $user['password'])){

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];

        header("Location: dashboard.php");
        exit;

    }else{

        $error = "Invalid Email or Password";

    }

}else{

    $error = "Invalid Email or Password";

}}

include 'includes/header.php';
?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header">

<h3>Login</h3>

</div>

<div class="card-body">

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100"
name="login">

Login

</button>

</form>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
