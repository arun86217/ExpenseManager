<?php

$user = $_SESSION['user_id'];

$q = "
SELECT
t.id,
t.amount,
t.due_date,
t.status,
p.name,
p.type
FROM recurring_transactions t
LEFT JOIN recurring_payments p
ON p.id = t.recurring_id
WHERE t.user_id = $user
AND t.status = 'pending'
ORDER BY t.due_date ASC
";

$res = $conn->query($q);

?>

<h2 class="mb-4">Upcoming Dues</h2>

<div class="card">
<div class="card-body">

<table class="table table-striped">

<tr>
<th>Due Date</th>
<th>Name</th>
<th>Type</th>
<th>Amount</th>
<th>Action</th>
</tr>

<?php while ($row = $res->fetch_assoc()): ?>

<tr>

<td>
<?= date('Y-m-d', strtotime($row['due_date'])) ?>
</td>

<td>
<?= $row['name'] ?>
</td>

<td>
<?= ucfirst($row['type']) ?>
</td>

<td class="text-warning">
₹ <?= number_format($row['amount'], 2) ?>
</td>

<td>

<button
class="btn btn-sm btn-success payBtn"
data-id="<?= $row['id'] ?>"
data-amount="<?= $row['amount'] ?>"
data-name="<?= htmlspecialchars($row['name']) ?>"
>
Mark Paid
</button>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>


<script>

$(".payBtn").click(function(){

var id = $(this).data("id");
var amount = $(this).data("amount");
var name = $(this).data("name");

if(!confirm("Mark this payment as paid?")) return;

$.post(
"Master.php?a=pay_due",
{
id:id,
amount:amount,
name:name
},
function(){
location.reload();
});

});

</script>
