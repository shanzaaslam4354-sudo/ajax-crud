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

if(isset($_POST['update']))
{
    $title  = $_POST['title'];
    $artist = $_POST['artist'];
    $genre  = $_POST['genre'];

    // CHECK NEW IMAGE
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "")
    {
        $imageName = time()."_".$_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"uploads/".$imageName);

        // delete old image
        if(!empty($row['image']) && file_exists("uploads/".$row['image']))
        {
            unlink("uploads/".$row['image']);
        }

        mysqli_query($conn,
        "UPDATE songs SET 
        title='$title',
        artist='$artist',
        genre='$genre',
        image='$imageName'
        WHERE id=$id");
    }
    else
    {
        mysqli_query($conn,
        "UPDATE songs SET 
        title='$title',
        artist='$artist',
        genre='$genre'
        WHERE id=$id");
    }

    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Song</title>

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
    width:420px;
    background:#1f1f1f;
    padding:25px;
    border-radius:12px;
}

h2{
    text-align:center;
    color:orange;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    outline:none;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:orange;
    border:none;
    color:white;
    cursor:pointer;
    border-radius:6px;
}

button:hover{
    background:#e69500;
}

img{
    width:120px;
    margin:10px 0;
    border-radius:8px;
    border:2px solid orange;
}

a{
    display:block;
    text-align:center;
    margin-top:10px;
    color:white;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="box">

<h2>Edit Song</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" value="<?php echo $row['title']; ?>" required>

<input type="text" name="artist" value="<?php echo $row['artist']; ?>" required>

<input type="text" name="genre" value="<?php echo $row['genre']; ?>" required>

<img src="uploads/<?php echo $row['image']; ?>">

<input type="file" name="image">

<button type="submit" name="update">Update Song</button>

</form>

<a href="dashboard.php">← Back</a>

</div>

</body>
</html>