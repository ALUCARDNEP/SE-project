
<?php include("header.php"); ?>

<?php
require_once("db.php");
?>

<h2>Add Donor</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Age: <input type="number" name="age"><br><br>
    Gender: <input type="text" name="gender"><br><br>
    Blood Group: <input type="text" name="blood"><br><br>
    Organ: <input type="text" name="organ"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Address: <input type="text" name="address"><br><br>

    <button name="save">Save Donor</button>
</form>

<?php
require_once("db.php");

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood = $_POST['blood'];
    $organ = $_POST['organ'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO donors 
    VALUES (NULL,'$name','$age','$gender','$blood','$organ','$phone','$address')";

    mysqli_query($conn,$sql);

    echo "Donor Added Successfully";
}
?>