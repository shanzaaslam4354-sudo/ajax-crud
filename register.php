<?php

include("db.php");

/* AJAX REGISTER */

if(isset($_POST['name']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<span style='color:red;'>Email Already Exists</span>";
        exit();
    }

    $insert = mysqli_query($conn,"
        INSERT INTO users(name,email,password)
        VALUES('$name','$email','$password')
    ");

    if($insert)
    {
        echo "<span style='color:lime;'>SUCCESS - Registration Completed</span>";
    }
    else
    {
        echo "<span style='color:red;'>Registration Failed</span>";
    }

    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#121212;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:400px;
    background:#1f1f1f;
    padding:30px;
    border-radius:10px;
}

.box h2{
    color:white;
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:none;
    border-radius:5px;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    background:#00c853;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#00b248;
}

#msg{
    text-align:center;
    margin-top:15px;
}

</style>

</head>
<body>

<div class="box">

<h2>Register</h2>

<form id="registerForm">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit">Register</button>

</form>

<div id="msg"></div>

</div>

<script>

document.getElementById("registerForm").addEventListener("submit", function(e){

    e.preventDefault();

    let formData = new FormData(this);

    fetch("register.php",{
        method:"POST",
        body:formData
    })

    .then(response => response.text())
    .then(data => {

        document.getElementById("msg").innerHTML = data;

        if(data.includes("SUCCESS"))
        {
            setTimeout(function(){
                window.location.href = "login.php";
            },1500);
        }

    })

    .catch(error => {
        document.getElementById("msg").innerHTML =
        "<span style='color:red;'>Something went wrong</span>";
    });

});

</script>

</body>
</html>