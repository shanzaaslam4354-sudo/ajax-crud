<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['save']))
{
    $title  = $_POST['title'];
    $artist = $_POST['artist'];
    $genre  = $_POST['genre'];

    // IMAGE VALIDATION
    if(!empty($_FILES['image']['name']))
    {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $tmpPath   = $_FILES['image']['tmp_name'];

        // MAKE SURE UPLOADS FOLDER EXISTS
        if(!is_dir("uploads"))
        {
            mkdir("uploads", 0777, true);
        }

        $uploadPath = "uploads/" . $imageName;

        if(move_uploaded_file($tmpPath, $uploadPath))
        {
            // ESCAPE DATA (basic safety)
            $title  = mysqli_real_escape_string($conn, $title);
            $artist = mysqli_real_escape_string($conn, $artist);
            $genre  = mysqli_real_escape_string($conn, $genre);

            // INSERT INTO DB
            $query = mysqli_query($conn,
                "INSERT INTO songs(title,artist,genre,image)
                 VALUES('$title','$artist','$genre','$imageName')"
            );

            if($query)
            {
                header("Location: dashboard.php");
                exit();
            }
            else
            {
                echo "Database Error: " . mysqli_error($conn);
            }
        }
        else
        {
            echo "Image upload failed!";
        }
    }
    else
    {
        echo "Please select an image!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Song</title>

<style>
body{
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
    padding:20px;
    border-radius:10px;
}

h2{
    text-align:center;
    color:#00c853;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    outline:none;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    background:#00c853;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#00b248;
}
</style>

</head>

<body>

<div class="box">

<h2>Add Song</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Song Title" required>

<input type="text" name="artist" placeholder="Artist" required>

<input type="text" name="genre" placeholder="Genre" required>

<input type="file" name="image" required>

<button type="submit" name="save">Save Song</button>

</form>

</div>

</body>
</html>