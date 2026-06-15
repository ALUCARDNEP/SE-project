<?php include("header.php"); ?>


<?php
require_once("db.php");

$result = mysqli_query($conn, "
SELECT r.full_name AS recipient_name,
       r.blood_group,
       r.required_organ,
       d.full_name AS donor_name,
       d.blood_group AS donor_blood,
       d.organ
FROM recipients r
JOIN donors d
ON r.blood_group = d.blood_group
AND r.required_organ = d.organ
");
?>

<h2>Matched Donors & Recipients</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Recipient</th>
    <th>Blood Group</th>
    <th>Required Organ</th>
    <th>Donor</th>
    <th>Donor Blood</th>
    <th>Donor Organ</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['recipient_name'] ?></td>
    <td><?= $row['blood_group'] ?></td>
    <td><?= $row['required_organ'] ?></td>
    <td><?= $row['donor_name'] ?></td>
    <td><?= $row['donor_blood'] ?></td>
    <td><?= $row['organ'] ?></td>
</tr>

<?php } ?>
</table>