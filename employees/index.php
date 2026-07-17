<?php
include '../includes/auth.php';
include '../config/database.php';

$result=mysqli_query(
$conn,
"SELECT * FROM employees"
);

include '../includes/header.php';
include '../includes/navbar.php';

?>

<div class="container mt-5">

<div class="d-flex justify-content-between">

<h2>Employees</h2>

<a
href="create.php"
class="btn btn-primary">

Add Employee

</a>

</div>

<hr>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Department</th>

<th>Action</th>

</tr>

</thead>
<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['name'] ?></td>

<td><?= $row['email'] ?></td>

<td><?= $row['department'] ?></td>

<td>

<a
href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

<?php include '../includes/footer.php'; ?>
