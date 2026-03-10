<?php

require_once('config.php');

class DBConnection
{
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_errno) {
            die('Database connection failed');
        }

        $this->conn->set_charset(DB_CHARSET);



        /* USERS */

        $this->conn->query('
CREATE TABLE IF NOT EXISTS user_list(
user_id INT AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(255) NOT NULL,
username VARCHAR(100) UNIQUE,
password VARCHAR(255),
type INT DEFAULT 0,
status INT DEFAULT 1,
date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
');

        /* SETTINGS */

        $this->conn->query('
CREATE TABLE IF NOT EXISTS settings(
setting_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
name VARCHAR(100),
value TEXT,
date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
');

        /* EARNINGS */

        $this->conn->query('
CREATE TABLE IF NOT EXISTS earnings(
earning_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
name VARCHAR(255),
category VARCHAR(100),
notes TEXT,
amount DECIMAL(10,2),
date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
');

        /* EXPENSES */

        $this->conn->query('
CREATE TABLE IF NOT EXISTS expenses(
expense_id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
name VARCHAR(255),
category VARCHAR(100),
notes TEXT,
amount DECIMAL(10,2),
date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
');

        /* RECURRING PAYMENTS */

        $this->conn->query("
CREATE TABLE IF NOT EXISTS recurring_payments(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
name VARCHAR(255),
type VARCHAR(50),
amount DECIMAL(10,2),
frequency VARCHAR(50),
start_date DATE,
end_date DATE,
total_cycles INT,
completed_cycles INT DEFAULT 0,
status VARCHAR(50) DEFAULT 'active',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

        /* RECURRING TRANSACTIONS */

        $this->conn->query("
CREATE TABLE IF NOT EXISTS recurring_transactions(
id INT AUTO_INCREMENT PRIMARY KEY,
recurring_id INT,
user_id INT,
amount DECIMAL(10,2),
due_date DATE,
paid_date DATE,
status VARCHAR(50) DEFAULT 'pending'
)
");

        /* DEFAULT ADMIN */

        $check = $this->querySingle("SELECT COUNT(*) FROM user_list WHERE username='admin'");

        if (!$check) {

            $hash = password_hash('admin123', PASSWORD_DEFAULT);

            $this->conn->query("
INSERT INTO user_list(fullname,username,password,type,status)
VALUES('Administrator','admin','$hash',1,1)
");

        }

    }

    /* helpers */

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function exec($sql)
    {
        return $this->conn->query($sql);
    }

    public function querySingle($sql)
    {

        $res = $this->conn->query($sql);

        if (!$res) {
            return 0;
        }

        $row = $res->fetch_row();

        return $row[0] ?? 0;

    }

    public function total_earnings($uid)
    {
        $r = $this->querySingle("SELECT SUM(amount) FROM earnings WHERE user_id=$uid");
        return $r ? $r : 0;
    }

    public function total_expenses($uid)
    {
        $r = $this->querySingle("SELECT SUM(amount) FROM expenses WHERE user_id=$uid");
        return $r ? $r : 0;
    }

    public function monthly_commitments($uid)
    {

        $r = $this->querySingle("
SELECT SUM(amount)
FROM recurring_payments
WHERE user_id=$uid
AND status='active'
AND frequency='monthly'
");

        return $r ? $r : 0;

    }

}

$conn = new DBConnection();
