<?php

session_start();
require_once('DBConnection.php');

class Master extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
        if (isset($_SESSION['user_id'])) {
            $this->generate_recurring_dues();
        }
    }

    /* GENERATE RECURRING DUES */

    public function generate_recurring_dues()
    {

        $user = $_SESSION['user_id'];
        $today = date('Y-m-d');

        $q = "
SELECT *
FROM recurring_payments
WHERE user_id=$user
AND status='active'
";

        $res = $this->query($q);

        while ($row = $res->fetch_assoc()) {

            $id = $row['id'];
            $amount = $row['amount'];
            $start = $row['start_date'];
            $end = $row['end_date'];

            if ($today < $start) {
                continue;
            }
            if ($end && $today > $end) {
                continue;
            }

            $day = date('d', strtotime($start));

            $currentMonth = date("Y-m");

            $dueDate = $currentMonth . "-" . $day;

            if($today >= $dueDate){

                $check = $this->querySingle("
SELECT COUNT(*)
FROM recurring_transactions
WHERE recurring_id=$id
AND DATE_FORMAT(due_date,'%Y-%m') = DATE_FORMAT(NOW(),'%Y-%m')
");

                if (!$check) {

                    $this->exec("
INSERT INTO recurring_transactions
(recurring_id,user_id,amount,due_date,status)
VALUES
($id,$user,$amount,'$today','pending')
");

                }

            }

        }

    }

    /* SAVE EXPENSE */

    public function save_expense()
    {

        $user = $_SESSION['user_id'];

        $name = $_POST['name'];
        $amount = $_POST['amount'];
        $category = $_POST['category'];
        $notes = $_POST['notes'];

        $sql = "
INSERT INTO expenses(user_id,name,category,notes,amount)
VALUES('$user','$name','$category','$notes','$amount')
";

        $this->exec($sql);

        echo json_encode(['status' => 'success']);

    }

    /* SAVE EARNING */

    public function save_earning()
    {

        $user = $_SESSION['user_id'];

        $name = $_POST['name'];
        $amount = $_POST['amount'];
        $category = $_POST['category'];
        $notes = $_POST['notes'];

        $sql = "
INSERT INTO earnings(user_id,name,category,notes,amount)
VALUES('$user','$name','$category','$notes','$amount')
";

        $this->exec($sql);

        echo json_encode(['status' => 'success']);

    }

    /* ADD RECURRING PAYMENT */

    public function add_recurring()
    {

        $user = $_SESSION['user_id'];

        $name = $_POST['name'];
        $type = $_POST['type'];
        $amount = $_POST['amount'];
        $frequency = $_POST['frequency'];
        $start = $_POST['start_date'];
        $cycles = $_POST['cycles'];

        $sql = "
INSERT INTO recurring_payments
(user_id,name,type,amount,frequency,start_date,total_cycles,status)
VALUES
('$user','$name','$type','$amount','$frequency','$start','$cycles','active')
";

        $this->exec($sql);

        echo json_encode(['status' => 'success']);

    }

    /* LIST ACTIVE SUBSCRIPTIONS */

    public function active_subscriptions()
    {

        $user = $_SESSION['user_id'];

        $q = "
SELECT *
FROM recurring_payments
WHERE user_id=$user
AND status='active'
";

        $res = $this->query($q);

        $data = [];

        while ($r = $res->fetch_assoc()) {
            $data[] = $r;
        }

        echo json_encode($data);

    }

    /* UPCOMING DUES */

    public function upcoming_dues()
    {

        $user = $_SESSION['user_id'];

        $q = "
SELECT *
FROM recurring_transactions
WHERE user_id=$user
AND status='pending'
ORDER BY due_date ASC
";

        $res = $this->query($q);

        $data = [];

        while ($r = $res->fetch_assoc()) {
            $data[] = $r;
        }

        echo json_encode($data);

    }

    /* MARK DUE AS PAID */

    public function pay_due()
    {

        $id = $_POST['id'];
        $amount = $_POST['amount'];
        $name = $_POST['name'];

        $user = $_SESSION['user_id'];
        $today = date('Y-m-d');

        /* mark recurring transaction paid */

        $this->exec("
UPDATE recurring_transactions
SET status='paid',
paid_date='$today'
WHERE id=$id
");

        /* record expense */

        $this->exec("
INSERT INTO expenses(user_id,name,category,notes,amount)
VALUES('$user','$name','Recurring','Auto generated payment','$amount')
");

        echo json_encode(['status' => 'success']);

    }

    /* SAVE WALLET STARTING BALANCE */

    public function save_wallet()
    {

        $user = $_SESSION['user_id'];
        $balance = $_POST['startingBalance'];

        $check = $this->querySingle("
SELECT COUNT(*)
FROM settings
WHERE user_id=$user
AND name='startingBalance'
");

        if ($check) {

            $this->exec("
UPDATE settings
SET value='$balance'
WHERE user_id=$user
AND name='startingBalance'
");

        } else {

            $this->exec("
INSERT INTO settings(user_id,name,value)
VALUES('$user','startingBalance','$balance')
");

        }

        echo json_encode(['status' => 'success']);

    }

}

/* ROUTER */

$a = $_GET['a'] ?? '';

$m = new Master();

switch ($a) {

    case 'save_expense':
        $m->save_expense();
        break;

    case 'save_earning':
        $m->save_earning();
        break;

    case 'add_recurring':
        $m->add_recurring();
        break;

    case 'active_subscriptions':
        $m->active_subscriptions();
        break;

    case 'dues':
        $m->upcoming_dues();
        break;

    case 'pay_due':
        $m->pay_due();
        break;

    case 'save_wallet':
        $m->save_wallet();
        break;

}