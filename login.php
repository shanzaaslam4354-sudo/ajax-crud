
<?php

session_start();
include("db.php");


if(isset($_POST['ajax_login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id,name,password FROM users WHERE email=?"
    );

    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            echo "success";
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "Email Not Found";
    }

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employee Login</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(
        135deg,
        #667eea,
        #764ba2
    );
}

.container{
    width:420px;
    background:#fff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.logo{
    text-align:center;
    font-size:40px;
    margin-bottom:10px;
}

h2{
    text-align:center;
    color:#2c3e50;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:18px;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:15px;
    outline:none;
    transition:.3s;
}

input:focus{
    border-color:#667eea;
    box-shadow:0 0 8px rgba(102,126,234,.3);
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#667eea;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#5568d9;
}

#message{
    margin-top:15px;
    text-align:center;
    font-weight:600;
}

.success{
    color:green;
}

.error{
    color:red;
}

.footer{
    text-align:center;
    margin-top:20px;
}

.footer a{
    text-decoration:none;
    color:#667eea;
    font-weight:600;
}

.footer a:hover{
    text-decoration:underline;
}

.loader{
    display:none;
    text-align:center;
    margin-top:10px;
    color:#555;
}

</style>

</head>
<body>

<div class="container">

    <div class="logo">
        
    </div>

    <h2>Employee Login</h2>

    <form id="loginForm">

        <div class="input-group">
            <input
                type="email"
                name="email"
                placeholder="Enter Email Address"
                required>
        </div>

        <div class="input-group">
            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required>
        </div>

        <input
            type="hidden"
            name="ajax_login"
            value="1">

        <button type="submit">
            Login Now
        </button>

    </form>

    <div class="loader">
        Checking Credentials...
    </div>

    <div id="message"></div>

    <div class="footer">
        <a href="register.php">
            Create New Account
        </a>
    </div>

</div>

<script>

$(document).ready(function(){

    $("#loginForm").submit(function(e){

        e.preventDefault();

        $(".loader").show();

        $.ajax({

            url:"",
            type:"POST",
            data:$(this).serialize(),

            success:function(response){

                $(".loader").hide();

                if(response.trim()=="success")
                {
                    $("#message")
                    .removeClass("error")
                    .addClass("success")
                    .html("Login Successful...");

                    setTimeout(function(){

                        window.location="dashboard.php";

                    },1000);
                }
                else
                {
                    $("#message")
                    .removeClass("success")
                    .addClass("error")
                    .html(response);
                }

            }

        });

    });

});

</script>

</body>
</html>
```
