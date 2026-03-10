<?php

$user = $_SESSION['user_id'];

$q = "
SELECT *
FROM recurring_payments
WHERE user_id=$user
ORDER BY created_at DESC
";

$res = $conn->query($q);

?>

<h2 class="mb-4">Subscriptions / EMIs</h2>

<div class="card mb-4">
<div class="card-body">

<h5>Add Subscription / EMI</h5>

<form id="recurringForm">

<div class="row mb-3">

<div class="col-md-3">
<input name="name" class="form-control" placeholder="Name (Netflix / Laptop EMI)" required>
</div>

<div class="col-md-2">
<select name="type" class="form-control">
<option value="subscription">Subscription</option>
<option value="emi">EMI</option>
<option value="credit">Credit</option>
</select>
</div>

<div class="col-md-2">
<input name="amount" type="number" step="0.01" class="form-control" placeholder="Amount" required>
</div>

<div class="col-md-2">
<select name="frequency" class="form-control">
<option value="monthly">Monthly</option>
<option value="yearly">Yearly</option>
</select>
</div>

<div class="col-md-2">
<input name="start_date" type="date" class="form-control" required>
</div>

<div class="col-md-1">
<input name="cycles" type="number" class="form-control" placeholder="Months">
</div>

</div>

<button class="btn btn-success">Add Recurring</button>

</form>

</div>
</div>


<div class="card">
<div class="card-body">

<h5>Active Recurring Payments</h5>

<table class="table table-striped">

<tr>
<th>Name</th>
<th>Type</th>
<th>Amount</th>
<th>Frequency</th>
<th>Start</th>
<th>Cycles</th>
<th>Status</th>
</tr>

<?php while ($row = $res->fetch_assoc()): ?>

<tr>

<td><?= $row['name'] ?></td>

<td><?= ucfirst($row['type']) ?></td>

<td>₹ <?= number_format($row['amount'], 2) ?></td>

<td><?= ucfirst($row['frequency']) ?></td>

<td><?= $row['start_date'] ?></td>

<td><?= $row['total_cycles'] ?></td>

<td>

<?php if ($row['status'] == 'active'): ?>
<span class="badge bg-success">Active</span>
<?php else: ?>
<span class="badge bg-secondary">Stopped</span>
<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>


<script>

$("#recurringForm").submit(function(e){

e.preventDefault();

$.post(
"Master.php?a=add_recurring",
$(this).serialize(),
function(){
location.reload();
}
);

});

</script>
