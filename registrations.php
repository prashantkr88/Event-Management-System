<?php
include "db.php";

$query="SELECT * FROM registrations";
$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Registered Users</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
padding:40px;
}

table{
width:80%;
margin:auto;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#ff6600;
color:white;
}

tr:hover{
background:#f2f2f2;
}

h1{
text-align:center;
margin-bottom:30px;
}

</style>

</head>

<body>

<h1>Registered Users</h1>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Event</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['event_name']; ?></td>
</tr>

<?php
}
?>

</table>

</body>
</html>