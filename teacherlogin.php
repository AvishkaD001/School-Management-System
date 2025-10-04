<?php

include 'Config.php';

    if(isset($_POST['submit'])){
        $id = $_POST['ids'];
        $password = $_POST['passwords'];

        $select = "SELECT * FROM teachers WHERE registration_id = '$id' AND password = '$password'";
        $result = mysqli_query($conn, $select);
        $row = mysqli_fetch_array($result);
        $count = mysqli_num_rows($result);

        if($count==1){
            session_start();
            $_SESSION['user_logged_in'] = true;
            $_SESSION['id'] = $row['id'];  
            $_SESSION['registration_id'] = $row['registration_id'];  
            $_SESSION['full_name'] = $row['full_name']; 
            $_SESSION['subject'] = $row['subject']; 
            $_SESSION['class'] = $row['class']; 
            
            
        
            header("Location:Teacher.html");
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login</title>
    <link rel="stylesheet" href="adminlogin.css"> 

</head>
<style>
    
body {
    font-family: Arial, sans-serif;
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.adminlogin {
    width: 100%;
    max-width: 400px; 
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1),
                0 8px 16px rgba(0, 0, 0, 0.1);
    padding: 20px;
}

.adminlogin h1 {
    color: #1877f2;
    font-size: 2.5rem;
    margin-bottom: 10px;
    text-align: center;
}

.adminlogin p {
    font-size: 1.1rem;
    color: #555;
    text-align: center;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
}

form input {
    height: 50px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 1rem;
    padding: 0 14px;
    transition: border-color 0.3s;
}

form input:focus {
    outline: none;
    border-color: #1877f2;
}

::placeholder {
    color: #777;
    font-size: 1rem;
}

.link {
    text-align: center;
}

.link .login {
    border: none;
    outline: none;
    cursor: pointer;
    background: #1877f2;
    padding: 15px 0;
    border-radius: 6px;
    color: #fff;
    font-size: 1.1rem;
    font-weight: 600;
    transition: background 0.2s ease;
    width: 100%;
}

.link .login:hover {
    background: #0d65d9;
}

@media (max-width: 460px) {
    .adminlogin h1 {
        font-size: 2rem;
    }

    .adminlogin p {
        font-size: 1rem;
    }
}

</style>
<body>
    <div class="adminlogin">
        <h1>Teacher Login</h1>
        <p>Access your admin panel to manage the system.</p>
        <form action="#" method="POST">
            <input type="text" name="ids" placeholder="Registation ID" required>
            <input type="password" name="passwords" placeholder="Password" required>
            <div class="link">
                <button type="submit"  name="submit" class="login">Login</button>
            </div>
        </form>
    </div>
</body>
</html>