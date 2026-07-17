<?php 
include '../includes/auth.php';
include '../config/database.php';

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $salary = $_POST['salary'];

    mysqli_query($conn,"
        INSERT INTO employees(name,email,department,salary)
        VALUES('$name','$email','$department','$salary')
    ");

    header("Location:index.php");
    exit;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-5">

<div class="card">

<div class="card-header">
<h3>Add Employee</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Department</label>
<input type="text" name="department" class="form-control" required>
</div>

<div class="mb-3">
<label>Salary</label>
<input type="number" name="salary" class="form-control" required>
</div>

<button class="btn btn-success" name="save">
Save Employee
</button>

<a href="index.php" class="btn btn-secondary">
Cancel
</a>

</form>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>
