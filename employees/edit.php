<?php
include '../includes/auth.php';
include '../config/database.php';

$id=$_GET['id'];

if(isset($_POST['update'])){

$name=$_POST['name'];
$email=$_POST['email'];
$department=$_POST['department'];
$salary=$_POST['salary'];

mysqli_query($conn,"
UPDATE employees
SET
name='$name',
email='$email',
department='$department',
salary='$salary'
WHERE id=$id
");

header("Location:index.php");
exit;

}

$result=mysqli_query($conn,"SELECT * FROM employees WHERE id=$id");
$row=mysqli_fetch_assoc($result);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-5">

<div class="card">

<div class="card-header">

<h3>Edit Employee</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?= $row['name'] ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= $row['email'] ?>">

</div>

<div class="mb-3">

<label>Department</label>

<input
type="text"
name="department"
class="form-control"
value="<?= $row['department'] ?>">

</div>

<div class="mb-3">

<label>Salary</label>

<input
type="number"
name="salary"
class="form-control"
value="<?= $row['salary'] ?>">

</div>

<button
class="btn btn-primary"
name="update">

Update Employee

</button>

</form>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>
