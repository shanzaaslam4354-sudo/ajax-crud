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

// GET SONG DATA
$result = mysqli_query($conn,"SELECT * FROM songs WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if($row)
{
    // DELETE IMAGE
    if(!empty($row['image']) && file_exists("uploads/".$row['image']))
    {
        unlink("uploads/".$row['image']);
    }

    // DELETE FROM DB
    mysqli_query($conn,"DELETE FROM songs WHERE id=$id");
}

// REDIRECT BACK
header("Location: dashboard.php");
exit();

?>