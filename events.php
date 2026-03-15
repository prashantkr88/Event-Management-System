<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Events</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
margin:0;
}

h1{
text-align:center;
margin-top:30px;
}

.container{
display:flex;
justify-content:center;
flex-wrap:wrap;
padding:20px;
}

.card{
background:white;
width:250px;
margin:15px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
overflow:hidden;
}

.card img{
width:100%;
height:150px;
object-fit:cover;
}

.card-content{
padding:15px;
}

.card button{
background:#ff6600;
border:none;
padding:10px;
color:white;
border-radius:5px;
cursor:pointer;
}
.register-btn{
display:inline-block;
padding:8px 18px;
background:#ff6600;
color:white;
text-decoration:none;
border-radius:6px;
font-weight:bold;
transition:0.3s;
}

.register-btn:hover{
background:#ff3300;
transform:scale(1.1);
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}
.card:hover{
transform:translateY(-10px);
box-shadow:0 10px 25px rgba(0,0,0,0.3);
transition:0.3s;
}
</style>

</head>

<body>

<h1>Available Events</h1>

<div class="container">

<?php

$query="SELECT * FROM events";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-content">

<h3><?php echo $row['event_name']; ?></h3>

<p><b>Date:</b> <?php echo $row['event_date']; ?></p>

<p><b>Venue:</b> <?php echo $row['venue']; ?></p>

<p><?php echo $row['description']; ?></p>

<a href="register_event.php?event=<?php echo $row['event_name']; ?>" class="register-btn">Register</a>

</div>

</div>

<?php
}
?>

</div>

</body>
</html>