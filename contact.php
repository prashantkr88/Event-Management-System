<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>

<style>

body{
font-family:Arial;
margin:0;
background:#f4f4f4;
}

.container{
width:80%;
margin:auto;
padding:50px;
text-align:center;
}

.contact-box{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

input, textarea{
width:80%;
padding:10px;
margin:10px;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#ff6600;
color:white;
padding:10px 20px;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#e65c00;
}

</style>

</head>

<body>

<div class="container">

<h1>Contact Us</h1>

<div class="contact-box">

<form>

<input type="text" placeholder="Your Name" required><br>

<input type="email" placeholder="Your Email" required><br>

<textarea rows="5" placeholder="Your Message"></textarea><br>

<button type="submit">Send Message</button>

</form>

</div>

</div>

</body>
</html>