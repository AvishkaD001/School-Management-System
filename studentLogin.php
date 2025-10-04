<?php

include 'Config.php';

    if(isset($_POST['submit'])){
        $id = $_POST['sid'];
        $password = $_POST['spassword'];

        $select = "SELECT * FROM students WHERE registration_id = '$id' AND password = '$password'";
        $result = mysqli_query($conn, $select);
        $row = mysqli_fetch_array($result);
        $count = mysqli_num_rows($result);

        if($count==1){
            session_start();
            $_SESSION['user_logged_in'] = true;
            $_SESSION['id'] = $row['id'];  
            $_SESSION['registration_id'] = $row['registration_id'];  
            $_SESSION['grade'] = $row['grade']; 
            $_SESSION['full_name'] = $row['full_name'];  
            

            header("Location:studentpage.html");
            exit();


          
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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="Login.css">
    <title>School Management System</title>
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">
                <a href="#">Logo</a>
            </div>
            <ul class="nav-links">
                <li><a href="Home.html">Home</a></li>
                <li><a href="home.html#about">About Us</a></li>
            </ul>
        </nav>
    </header>

    <!-- Main Container -->
    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <!-- Login Container -->
        <div class="row border rounded-5 p-3 bg-white shadow box-area">

            <!-- Left Box -->
            <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box" style="background: #103cbe;">
                <div class="featured-image mb-3">
                    <img src="img/pexels-max-fischer-5212329.jpg" class="img-fluid" style="width: 250px;">
                </div>
                <small class="text-white text-wrap text-center" style="width: 17rem; font-family: 'Courier New', Courier, monospace;">
                    You can only log in if you are Staff or Student of "School name".
                </small>
            </div>

            <!-- Right Box -->
            <div class="col-md-6 right-box">
                <div class="row align-items-center">
                    <div class="header-text mb-4">
                        <h2>Hello, Again</h2>
                        <p>Connect with our college</p>
                    </div>
                    <form action="" method="POST">
                        <div class="input-group mb-3">
                            <input type="text" name="sid" class="form-control form-control-lg bg-light fs-6" placeholder="ID" required>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" name="spassword" class="form-control form-control-lg bg-light fs-6" placeholder="Password" required>
                        </div>
                        <div class="input-group mb-3">
                            <button type="submit" name="submit" class="btn btn-lg btn-primary w-100 fs-6">Login</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
