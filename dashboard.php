<?php

include 'includes/auth.php';
include 'includes/header.php';
include 'includes/navbar.php';
include 'config/database.php';

/* Total Employees */
$totalEmployees = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees")
);

/* Total Departments */
$totalDepartments = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT department) AS total FROM employees")
);

/* Average Salary */
$avgSalary = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT AVG(salary) AS avg_salary FROM employees")
);

?>

<div class="container mt-4">

<div class="row">

<div class="col-md-12 mb-4">

<h2>
Welcome,
<?= htmlspecialchars($_SESSION['name']) ?>
</h2>

<p class="text-muted">
Employee Management Portal
</p>

</div>

</div>

<div class="row">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Total Employees</h5>

<h2><?= $totalEmployees['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Departments</h5>

<h2><?= $totalDepartments['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Average Salary</h5>

<h2>
₹ <?= number_format($avgSalary['avg_salary'],2); ?>
</h2>

</div>

</div>

</div>

</div>

<div class="row mt-5">

<div class="col-md-12">

<div class="card shadow">

<div class="card-header">

<h4>Project Information</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>Application</th>

<td>Employee Management Portal</td>

</tr>

<tr>

<th>Server</th>

<td>Apache2</td>

</tr>

<tr>

<th>Backend</th>

<td>PHP <?= phpversion(); ?></td>

</tr>

<tr>

<th>Database</th>

<td>MySQL</td>

</tr>

<tr>

<th>Hosting</th>

<td>AWS EC2 Ubuntu</td>

</tr>

<tr>

<th>Current User</th>

<td><?= htmlspecialchars($_SESSION['name']); ?></td>

</tr>

<tr>

<th>Login Time</th>

<td><?= date('d M Y h:i:s A'); ?></td>

</tr>

</table>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
