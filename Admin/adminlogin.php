
<?php

include 'Config.php';

    if(isset($_POST['submit'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $select = "SELECT * FROM admin WHERE email = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $select);
        $row = mysqli_fetch_array($result);
        $count = mysqli_num_rows($result);

        if($count==1){
            header("Location:addteacher.php");
        }
        else{
          echo "<script type='text/javascript'>alert('wrong password or email!!!');</script>";
        }

    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="adminlogin.css"> 

</head>
<body>
    <div class="adminlogin">
        <h1>Admin Login</h1>
        <p>Access your admin panel to manage the system.</p>
        <form action="#" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="link">
                <button type="submit" name="submit" class="login">Login</button>
            </div>
        </form>
    </div>
</body>
</html>