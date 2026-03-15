<?php
include "db.php";

if(isset($_POST['create_event']))
{
$event_name=$_POST['event_name'];
$event_date=$_POST['event_date'];
$venue=$_POST['venue'];
$description=$_POST['description'];

$query="INSERT INTO events(event_name,event_date,venue,description) 
VALUES('$event_name','$event_date','$venue','$description')";

$result=mysqli_query($conn,$query);

if($result)
{
echo "<script>alert('Event Created Successfully');</script>";
}
else
{
echo "<script>alert('Error creating event');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Event Planner</title>

<style>

body{
font-family:Arial;
background:linear-gradient(135deg,#1f4037,#99f2c8);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
margin:0;
}

.planner-box{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
width:350px;
text-align:center;
}

input,textarea{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
background:#ff6600;
color:white;
padding:10px;
border:none;
border-radius:5px;
cursor:pointer;
width:100%;
}

button:hover{
background:#e65c00;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="planner-box">

<h2>Create Event</h2>

<form method="POST">

<input type="text" name="event_name" placeholder="Event Name" required>

<input type="date" name="event_date" required>

<input type="text" name="venue" placeholder="Event Venue" required>

<textarea name="description" placeholder="Event Description"></textarea>

<button type="submit" name="create_event">Create Event</button>

</form>

</div>

</body>
</html>