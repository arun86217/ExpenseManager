<?php

if ($_SESSION['type'] != 1) {
    echo '<h3>Access denied</h3>';
    return;
}

$q = '
SELECT user_id,fullname,username,status,type
FROM user_list
WHERE user_id NOT IN ('.$_SESSION['user_id'].')
';

$res = $conn->query($q);

?>

<h2 class="mb-4">Users</h2>

<table class="table table-striped">

<tr>
<th>ID</th>
<th>Name</th>
<th>Username</th>
<th>Status</th>
<th>Role</th>
<th>Manage</th>
</tr>

<?php while ($row = $res->fetch_assoc()): ?>

<tr>

<td><?= $row['user_id'] ?></td>
<td><?= $row['fullname'] ?></td>
<td><?= $row['username'] ?></td>

<td>

<?php

switch ($row['status']) {

    case 0: echo 'Pending';
        break;
    case 1: echo 'Active';
        break;
    case 2: echo 'Denied';
        break;
    case 3: echo 'Blocked';
        break;

}

    ?>

</td>

<td><?= $row['type'] == 1 ? 'Admin' : 'User' ?></td>

<td>

<a class="btn btn-sm btn-primary"
href="?page=manage_user&id=<?= $row['user_id'] ?>">
Manage
</a>

</td>

</tr>

<?php endwhile; ?>

</table>
