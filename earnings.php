<?php

$user = $_SESSION['user_id'];

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-t');

$q = "
SELECT *
FROM earnings
WHERE user_id=$user
AND DATE(date_created) BETWEEN '$from' AND '$to'
ORDER BY date_created DESC
";

$res = $conn->query($q);

?>

<h2 class="mb-4">Earnings</h2>

<div class="card mb-4">
    <div class="card-body">

        <form method="GET" class="row g-2">

            <input type="hidden" name="page" value="earnings">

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

        <h5>Add Income</h5>

        <form id="earningForm">

            <div class="row mb-2">

                <div class="col-md-3">
                    <input name="name" class="form-control" placeholder="Income Source" required>
                </div>

                <div class="col-md-2">
                    <input name="amount" type="number" step="0.01" class="form-control" placeholder="Amount" required>
                </div>

                <div class="col-md-3">

                    <select name="category" class="form-control">

                        <option value="Salary">Salary</option>
                        <option value="Freelance">Freelance</option>
                        <option value="Investment">Investment</option>
                        <option value="Business">Business</option>
                        <option value="Bonus">Bonus</option>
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

        <h5>Income History</h5>

        <table class="table table-striped">

            <tr>
                <th>Date</th>
                <th>Source</th>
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

                <td class="text-success">
                    ₹ <?= number_format($row['amount'], 2) ?>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>
</div>


<script>
$("#earningForm").submit(function(e) {

    e.preventDefault();

    $.post(
        "Master.php?a=save_earning",
        $(this).serialize(),
        function() {
            location.reload();
        }
    );

});
</script>