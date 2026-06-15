<?php include("header.php"); ?>


<?php
require_once("db.php");

$result = mysqli_query($conn, "SELECT * FROM recipients");
?>

<h2>All Recipients</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Blood Group</th>
    <th>Required Organ</th>
    <th>Urgency</th>
    <th>Phone</th>
    <th>Address</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['full_name'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['gender'] ?></td>
    <td><?= $row['blood_group'] ?></td>
    <td><?= $row['required_organ'] ?></td>
    <td><?= $row['urgency_level'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['address'] ?></td>
</tr>

<?php } ?>
</table>