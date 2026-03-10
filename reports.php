<?php

$user = $_SESSION['user_id'];

/* monthly earnings */

$earnings = $conn->query("
SELECT DATE_FORMAT(date_created,'%Y-%m') month,
SUM(amount) total
FROM earnings
WHERE user_id=$user
GROUP BY month
ORDER BY month DESC
LIMIT 12
");

/* monthly expenses */

$expenses = $conn->query("
SELECT DATE_FORMAT(date_created,'%Y-%m') month,
SUM(amount) total
FROM expenses
WHERE user_id=$user
GROUP BY month
ORDER BY month DESC
LIMIT 12
");

/* category expenses */

$categories = $conn->query("
SELECT category,
SUM(amount) total
FROM expenses
WHERE user_id=$user
GROUP BY category
ORDER BY total DESC
");

/* subscription cost */

$subs = $conn->query("
SELECT name,amount
FROM recurring_payments
WHERE user_id=$user
AND status='active'
");

?>

<h2 class="mb-4">Reports</h2>

<div class="row">

<div class="col-md-6">

<div class="card mb-4">
<div class="card-body">

<h5>Monthly Earnings</h5>

<table class="table table-sm">

<tr>
<th>Month</th>
<th>Total</th>
</tr>

<?php while ($r = $earnings->fetch_assoc()): ?>

<tr>

<td><?= $r['month'] ?></td>

<td class="text-success">
₹ <?= number_format($r['total'], 2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

</div>


<div class="col-md-6">

<div class="card mb-4">
<div class="card-body">

<h5>Monthly Expenses</h5>

<table class="table table-sm">

<tr>
<th>Month</th>
<th>Total</th>
</tr>

<?php while ($r = $expenses->fetch_assoc()): ?>

<tr>

<td><?= $r['month'] ?></td>

<td class="text-danger">
₹ <?= number_format($r['total'], 2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

</div>

</div>


<div class="row">

<div class="col-md-6">

<div class="card">
<div class="card-body">

<h5>Expense Categories</h5>

<table class="table table-sm">

<tr>
<th>Category</th>
<th>Total</th>
</tr>

<?php while ($r = $categories->fetch_assoc()): ?>

<tr>

<td><?= $r['category'] ?></td>

<td>
₹ <?= number_format($r['total'], 2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

</div>


<div class="col-md-6">

<div class="card">
<div class="card-body">

<h5>Active Subscriptions</h5>

<table class="table table-sm">

<tr>
<th>Name</th>
<th>Monthly Cost</th>
</tr>

<?php while ($r = $subs->fetch_assoc()): ?>

<tr>

<td><?= $r['name'] ?></td>

<td class="text-warning">
₹ <?= number_format($r['amount'], 2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

</div>

</div>
