<?php

session_start();
include("db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$name = $_SESSION['user_name'];

// TOTAL SONGS
$totalSongs = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM songs"));

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#0f0f0f;
    color:white;
}

.header{
    background:#1f1f1f;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
}

.container{
    width:90%;
    margin:20px auto;
}

/* CARDS */
.cards{
    display:flex;
    gap:15px;
    margin-bottom:20px;
}

.card{
    flex:1;
    background:#1f1f1f;
    padding:20px;
    text-align:center;
    border-radius:10px;
}

.card h1{
    color:#00c853;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:#1f1f1f;
}

th{
    background:#00c853;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #333;
}

img{
    width:60px;
    border-radius:5px;
}

/* BUTTONS */
.view{background:#2196f3;padding:6px 10px;color:white;text-decoration:none;}
.edit{background:orange;padding:6px 10px;color:white;text-decoration:none;}
.delete{background:red;padding:6px 10px;color:white;text-decoration:none;}

.btn{
    display:inline-block;
    background:#00c853;
    padding:10px 15px;
    color:white;
    text-decoration:none;
    margin-bottom:15px;
}

</style>

</head>
<body>

<div class="header">
    <h2>🎵 Music Dashboard</h2>
    <div>Welcome, <?php echo $name; ?></div>
</div>

<div class="container">

<!-- CARDS SAFE -->
<div class="cards">

    <div class="card">
        <h3>Total Songs</h3>
        <h1><?php echo $totalSongs; ?></h1>
    </div>

    <div class="card">
        <h3>Status</h3>
        <h1>Active</h1>
    </div>

    <div class="card">
        <h3>Library</h3>
        <h1>Music</h1>
    </div>

</div>

<a href="add_song.php" class="btn">+ Add Song</a>

<table>

<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Artist</th>
<th>Genre</th>
<th>Action</th>
</tr>

<?php

$query = mysqli_query($conn,"SELECT * FROM songs ORDER BY id DESC");

while($row = mysqli_fetch_assoc($query))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])) { ?>

    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>">

<?php } else { ?>

    No Image

<?php } ?>
</td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['artist']; ?></td>

<td><?php echo $row['genre']; ?></td>

<td>

<a class="view" href="view_song.php?id=<?php echo $row['id']; ?>">View</a>

<a class="edit" href="edit_song.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete_song.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure to delete?')"
class="delete">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>