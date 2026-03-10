<?php

$user = $_SESSION['user_id'];

/* fetch starting balance */

$q = "
SELECT value
FROM settings
WHERE user_id=$user
AND name='startingBalance'
";

$starting = $conn->querySingle($q);

$starting = $starting ? $starting : 0;

/* totals */

$totalEarnings = $conn->total_earnings($user);
$totalExpenses = $conn->total_expenses($user);

$walletBalance = ($starting + $totalEarnings) - $totalExpenses;

?>

<h2 class="mb-4">Wallet</h2>

<div class="row">

    <div class="col-md-4">

        <div class="card">
            <div class="card-body">

                <h6>Starting Balance</h6>

                <form id="walletForm">

                    <input type="number" step="0.01" name="startingBalance" value="<?= $starting ?>"
                        class="form-control mb-2" required>

                    <button class="btn btn-primary w-100">
                        Update
                    </button>

                </form>

            </div>
        </div>

    </div>


    <div class="col-md-4">

        <div class="card">
            <div class="card-body">

                <h6>Total Earnings</h6>

                <h3 class="text-success">
                    ₹ <?= number_format($totalEarnings, 2) ?>
                </h3>

            </div>
        </div>

    </div>


    <div class="col-md-4">

        <div class="card">
            <div class="card-body">

                <h6>Total Expenses</h6>

                <h3 class="text-danger">
                    ₹ <?= number_format($totalExpenses, 2) ?>
                </h3>

            </div>
        </div>

    </div>

</div>


<div class="row mt-3">

    <div class="col-md-12">

        <div class="card">
            <div class="card-body">

                <h5>Wallet Balance</h5>

                <h2 class="text-primary">
                    ₹ <?= number_format($walletBalance, 2) ?>
                </h2>

                <p class="text-muted">

                    Starting Balance
                    + Earnings
                    - Expenses

                </p>

            </div>
        </div>

    </div>

</div>


<script>
$("#walletForm").submit(function(e) {

    e.preventDefault();

    $.post(
        "Master.php?a=save_wallet",
        $(this).serialize(),
        function() {
            location.reload();
        });

});
</script>