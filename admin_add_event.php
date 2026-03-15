<?php
include 'db.php';

if(isset($_POST['add']))
{
$name=$_POST['event_name'];
$date=$_POST['event_date'];
$venue=$_POST['venue'];
$desc=$_POST['description'];

$query="INSERT INTO events(event_name,event_date,venue,description)
VALUES('$name','$date','$venue','$desc')";

mysqli_query($conn,$query);

echo "Event Added Successfully";
}
?>

<h2>Add Event</h2>
<form method="POST">
<input type="text" name="event_name" placeholder="Event Name" required><br><br>
<input type="date" name="event_date" required><br><br>
<input type="text" name="venue" placeholder="Venue" required><br><br>
<textarea name="description" placeholder="Event Description"></textarea><br><br>
<button type="submit" name="add">Add Event</button>
</form>
