<?php

$user = $_SESSION['user_id'];

$totalEarnings = $conn->total_earnings($user);
$totalExpenses = $conn->total_expenses($user);
$monthlyCommitments = $conn->monthly_commitments($user);

$walletBalance = $totalEarnings - $totalExpenses;
$disposable = $walletBalance - $monthlyCommitments;

?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">

<div class="col-md-3 mb-3">
<div class="card">
<div class="card-body">
<h6>Total Earnings</h6>
<h3 class="text-success">
₹ <?= number_format($totalEarnings, 2) ?>
</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card">
<div class="card-body">
<h6>Total Expenses</h6>
<h3 class="text-danger">
₹ <?= number_format($totalExpenses, 2) ?>
</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card">
<div class="card-body">
<h6>Wallet Balance</h6>
<h3 class="text-primary">
₹ <?= number_format($walletBalance, 2) ?>
</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card">
<div class="card-body">
<h6>Monthly Commitments</h6>
<h3 class="text-warning">
₹ <?= number_format($monthlyCommitments, 2) ?>
</h3>
</div>
</div>
</div>

</div>


<div class="row">

<div class="col-md-6">

<div class="card mb-4">
<div class="card-body">

<h5>Disposable Income</h5>

<h2 class="<?= ($disposable >= 0) ? 'text-success' : 'text-danger' ?>">

₹ <?= number_format($disposable, 2) ?>

</h2>

<p class="text-muted">
Balance after recurring commitments
</p>

</div>
</div>

</div>


<div class="col-md-6">

<div class="card mb-4">
<div class="card-body">

<h5>Upcoming Dues</h5>

<?php

$q = "
SELECT amount,due_date
FROM recurring_transactions
WHERE user_id=$user
AND status='pending'
ORDER BY due_date
LIMIT 5
";

$res = $conn->query($q);

?>

<table class="table table-sm">

<tr>
<th>Due Date</th>
<th>Amount</th>
</tr>

<?php while ($r = $res->fetch_assoc()): ?>

<tr>

<td><?= $r['due_date'] ?></td>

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


<div class="card">
<div class="card-body">

<h5>Recent Expenses</h5>

<?php

$q = "
SELECT name,amount,date_created
FROM expenses
WHERE user_id=$user
ORDER BY date_created DESC
LIMIT 5
";

$res = $conn->query($q);

?>

<table class="table table-sm">

<tr>
<th>Name</th>
<th>Date</th>
<th>Amount</th>
</tr>

<?php while ($r = $res->fetch_assoc()): ?>

<tr>

<td><?= $r['name'] ?></td>

<td><?= date('Y-m-d', strtotime($r['date_created'])) ?></td>

<td class="text-danger">
₹ <?= number_format($r['amount'], 2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>
