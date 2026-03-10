<?php

session_start();
require_once('DBConnection.php');

class LoginRegistration extends DBConnection
{
    /* LOGIN */

    public function login()
    {

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "SELECT * FROM user_list WHERE username = '$username' LIMIT 1";

        $res = $this->query($sql);
        $user = $res->fetch_assoc();

        if (!$user) {

            echo json_encode([
            'status' => 'failed',
            'msg' => 'Invalid username or password',
            ]);
            return;

        }

        if (!password_verify($password, $user['password'])) {

            echo json_encode([
            'status' => 'failed',
            'msg' => 'Invalid username or password',
            ]);
            return;

        }

        if ($user['status'] != 1) {

            echo json_encode([
            'status' => 'failed',
            'msg' => 'Account not active',
            ]);
            return;

        }

        /* create session */

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['type'] = $user['type'];

        echo json_encode([
        'status' => 'success',
        ]);

    }


    /* REGISTER */

    public function register()
    {

        $fullname = $_POST['fullname'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $check = $this->querySingle("
SELECT COUNT(*) FROM user_list WHERE username='$username'
");

        if ($check) {

            echo json_encode([
            'status' => 'failed',
            'msg' => 'Username already exists',
            ]);
            return;

        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->exec("
INSERT INTO user_list(fullname,username,password,type,status)
VALUES('$fullname','$username','$hash',0,1)
");

        echo json_encode([
        'status' => 'success',
        ]);

    }


    /* UPDATE USER (ADMIN) */

    public function update_user()
    {

        $user_id = $_POST['user_id'];
        $status = $_POST['status'];
        $type = $_POST['type'];

        $this->exec("
UPDATE user_list
SET status='$status',
type='$type'
WHERE user_id=$user_id
");

        echo json_encode([
        'status' => 'success',
        ]);

    }


    /* LOGOUT */

    public function logout()
    {

        session_destroy();
        header('Location: login.php');
        exit;

    }

}


/* ROUTER */

$a = $_GET['a'] ?? '';

$LG = new LoginRegistration();

switch ($a) {

    case 'login':
        $LG->login();
        break;

    case 'register':
        $LG->register();
        break;

    case 'update_user':
        $LG->update_user();
        break;

    case 'logout':
        $LG->logout();
        break;

}