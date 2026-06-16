<?php

session_start();
include("db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn,"SELECT * FROM songs WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row)
{
    echo "Song not found";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>View Song</title>

<style>

body{
    margin:0;
    background:#0f0f0f;
    font-family:Arial;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:400px;
    background:#1f1f1f;
    padding:25px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.5);
}

h2{
    color:#00c853;
    margin-bottom:15px;
}

img{
    width:150px;
    height:150px;
    object-fit:cover;
    border-radius:10px;
    border:3px solid #00c853;
    margin-bottom:15px;
}

p{
    background:#2a2a2a;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
}

a{
    display:inline-block;
    margin-top:15px;
    background:#00c853;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
}

a:hover{
    background:#00b248;
}

</style>

</head>
<body>

<div class="box">

<h2><?php echo $row['title']; ?></h2>

<img src="uploads/<?php echo $row['image']; ?>" alt="Song Image">

<p><b>Artist:</b> <?php echo $row['artist']; ?></p>

<p><b>Genre:</b> <?php echo $row['genre']; ?></p>

<a href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>