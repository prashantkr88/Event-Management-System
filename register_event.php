<?php
include "db.php";

$event = $_GET['event'];

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];

$query="INSERT INTO registrations(name,email,event_name)
VALUES('$name','$email','$event')";

mysqli_query($conn,$query);

echo "<script>alert('Registration Successful!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Event</title>

<style>

body{
font-family:Arial;
background:linear-gradient(135deg,#1d4350,#a43931);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.form-box{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 10px 20px rgba(0,0,0,0.3);
width:350px;
text-align:center;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
background:#ff6600;
color:white;
border:none;
padding:10px;
width:100%;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#e65c00;
transform:scale(1.05);
}

</style>

</head>

<body>

<div class="form-box">

<h2>Register for <?php echo $event; ?></h2>

<form method="POST">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Your Email" required>

<button name="register">Register Now</button>

</form>

</div>

</body>
</html>