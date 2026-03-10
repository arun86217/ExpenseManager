<?php

if ($_SESSION['type'] != 1) {
    echo '<h3>Access denied</h3>';
    return;
}

$id = $_GET['id'] ?? 0;

$q = "SELECT * FROM user_list WHERE user_id=$id";

$res = $conn->query($q);

$user = $res->fetch_assoc();

?>

<h2>Manage User</h2>

<form id="manageUserForm">

    <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">

    <label>Status</label>

    <select name="status">

        <option value="1" <?= $user['status'] == 1 ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= $user['status'] == 0 ? 'selected' : '' ?>>Pending</option>
        <option value="2" <?= $user['status'] == 2 ? 'selected' : '' ?>>Denied</option>
        <option value="3" <?= $user['status'] == 3 ? 'selected' : '' ?>>Blocked</option>

    </select>

    <br><br>

    <label>Role</label>

    <select name="type">

        <option value="0" <?= $user['type'] == 0 ? 'selected' : '' ?>>User</option>
        <option value="1" <?= $user['type'] == 1 ? 'selected' : '' ?>>Admin</option>

    </select>

    <br><br>

    <button>Update</button>

</form>

<script>
$("#manageUserForm").submit(function(e) {

    e.preventDefault();

    $.post(
        "LoginRegistration.php?a=update_user",
        $(this).serialize(),
        function() {
            window.location = "?page=users";
        });

});
</script>