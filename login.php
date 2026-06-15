<?php
session_start();
require_once("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- CSS LINK (IMPORTANT) -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-wrap">
    <div class="login-card">

        <div class="login-logo">
            <h1>🫀 Organ Donation System</h1>
            <p>Login to continue</p>
        </div>

        <form method="POST">

            Username:<br>
            <input type="text" name="username"><br><br>

            Password:<br>
            <input type="password" name="password"><br><br>

            <button type="submit" name="login">Login</button>

        </form>

        <?php
        if(isset($_POST['login'])){

            $username = $_POST['username'];
            $password = $_POST['password'];

            $sql = "SELECT * FROM users 
                    WHERE username='$username' 
                    AND password='$password'";

            $result = mysqli_query($conn, $sql);

            if(!$result){
                die("Query error: " . mysqli_error($conn));
            }

            if(mysqli_num_rows($result) > 0){
                $_SESSION['user'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                echo "<p style='color:red'>Invalid Login</p>";
            }
        }
        ?>

    </div>
</div>

</body>
</html>