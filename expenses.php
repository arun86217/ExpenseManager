<?php

$user = $_SESSION['user_id'];

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-t');

$q = "
SELECT *
FROM expenses
WHERE user_id=$user
AND DATE(date_created) BETWEEN '$from' AND '$to'
ORDER BY date_created DESC
";

$res = $conn->query($q);

?>

<h2 class="mb-4">Expenses</h2>

<div class="card mb-4">
    <div class="card-body">

        <form method="GET" class="row g-2">

            <input type="hidden" name="page" value="expenses">

            <div class="col-md-4">
                <input type="date" name="from" value="<?= $from ?>" class="form-control">
            </div>

            <div class="col-md-4">
                <input type="date" name="to" value="<?= $to ?>" class="form-control">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

        </form>

    </div>
</div>


<div class="card mb-4">
    <div class="card-body">

        <h5>Add Expense</h5>

        <form id="expenseForm">

            <div class="row mb-2">

                <div class="col-md-3">
                    <input name="name" class="form-control" placeholder="Expense Name" required>
                </div>

                <div class="col-md-2">
                    <input name="amount" type="number" step="0.01" class="form-control" placeholder="Amount" required>
                </div>

                <div class="col-md-3">

                    <select name="category" class="form-control">

                        <option value="Food">Food</option>
                        <option value="Transport">Transport</option>
                        <option value="Bills">Bills</option>
                        <option value="Shopping">Shopping</option>
                        <option value="Health">Health</option>
                        <option value="Other">Other</option>

                    </select>

                </div>

                <div class="col-md-3">
                    <input name="notes" class="form-control" placeholder="Notes">
                </div>

                <div class="col-md-1">
                    <button class="btn btn-success w-100">Add</button>
                </div>

            </div>

        </form>

    </div>
</div>


<div class="card">
    <div class="card-body">

        <h5>Expense History</h5>

        <table class="table table-striped">

            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Category</th>
                <th>Notes</th>
                <th>Amount</th>
            </tr>

            <?php while ($row = $res->fetch_assoc()): ?>

            <tr>

                <td><?= date('Y-m-d', strtotime($row['date_created'])) ?></td>

                <td><?= $row['name'] ?></td>

                <td><?= $row['category'] ?></td>

                <td><?= $row['notes'] ?></td>

                <td class="text-danger">
                    ₹ <?= number_format($row['amount'], 2) ?>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>
</div>


<script>
$("#expenseForm").submit(function(e) {

    e.preventDefault();

    $.post(
        "Master.php?a=save_expense",
        $(this).serialize(),
        function() {
            location.reload();
        }
    );

});
</script>