<!DOCTYPE html>
<html>
<head>

<title>EventEase - Event Management</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f4f4f4;
}

/* NAVBAR */

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
background:#333;
padding:15px 40px;
}

.logo{
color:white;
font-size:24px;
font-weight:bold;
}

.logo span{
color:#ff6600;
}

.menu{
list-style:none;
display:flex;
align-items:center;
}

.menu li{
margin:0 15px;
position:relative;
}

.menu a{
color:white;
text-decoration:none;
font-size:18px;
}

/* Login Button */

.login-btn{
background:#ff6600;
padding:8px 15px;
border-radius:5px;
}

/* Dropdown */

.dropdown-content{
display:none;
position:absolute;
background:#444;
top:30px;
padding:10px;
}

.dropdown-content a{
display:block;
padding:8px;
}

.dropdown:hover .dropdown-content{
display:block;
}

/* HERO SECTION */

.hero{
background:url("https://images.unsplash.com/photo-1505373877841-8d25f7d46678");
background-size:cover;
background-position:center;
color:white;
text-align:center;
padding:120px 20px;
}

.hero h1{
font-size:50px;
}

.hero p{
font-size:20px;
}

.btn{
background:#ff6600;
color:white;
padding:12px 25px;
text-decoration:none;
border-radius:5px;
}

/* EVENT SECTION */

.section{
padding:40px;
text-align:center;
}

.cards{
display:flex;
justify-content:center;
flex-wrap:wrap;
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

footer{
background:#333;
color:white;
text-align:center;
padding:10px;
}
.card{
background:white;
width:250px;
margin:15px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
overflow:hidden;
transition:0.3s;
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}
.card img{
width:100%;
height:150px;
object-fit:cover;
transition:0.4s;
}

.card:hover img{
transform:scale(1.1);
}
.view-btn{
background:#ff6600;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:6px;
display:inline-block;
transition:0.3s;
}

.view-btn:hover{
background:#e65c00;
transform:scale(1.1);
box-shadow:0 4px 15px rgba(0,0,0,0.3);
}
.card{
animation:fadeUp 0.8s ease;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}
.stats-section{
display:flex;
justify-content:center;
flex-wrap:wrap;
background:#222;
padding:50px 20px;
color:white;
text-align:center;
}

.stat-box{
margin:20px;
padding:20px;
width:200px;
background:#333;
border-radius:10px;
transition:0.3s;
}

.stat-box h2{
font-size:40px;
color:#ff6600;
}

.stat-box:hover{
transform:translateY(-10px);
box-shadow:0 10px 25px rgba(0,0,0,0.5);
background:#444;
}


</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">
Event<span>Ease</span>
</div>

<ul class="menu">

<li><a href="index.php">Home</a></li>
<li><a href="events.php">Events</a></li>

<li class="dropdown">
<a href="#">More ▼</a>

<div class="dropdown-content">

<a href="contact.php">Contact Us</a>
<a href="about.php">About</a>
<a href="planner.php">Event Planner</a>
</div>

</li>

<li><a class="login-btn" href="login.php">Login </a></li>

</ul>

</div>

<!-- HERO -->

<div class="hero">

<h1>Welcome to EventEase</h1>

<p>Discover and Register for Amazing Events</p>

<br>

<a class="btn" href="events.php">View Events</a>

</div>

<!-- EVENTS -->

<div class="section">

<h2>Upcoming Events</h2>
<div class="stats-section">

<div class="stat-box">
<h2>500+</h2>
<p>Registered Users</p>
</div>

<div class="stat-box">
<h2>120+</h2>
<p>Events Hosted</p>
</div>

<div class="stat-box">
<h2>50+</h2>
<p>Organizers</p>
</div>

<div class="stat-box">
<h2>25+</h2>
<p>Locations</p>
</div>

</div>
<div class="cards">

<div class="card">

<img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87">

<div class="card-content">

<h3>Tech Conference</h3>

<p>April 30, 2026</p>

<a href="events.php" class="view-btn">View Details</a>

</div>

</div>


<div class="card">

<img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30">

<div class="card-content">

<h3>Music Festival</h3>

<p>May 15, 2026</p>

<a href="events.php" class="view-btn">View Details</a>

</div>

</div>


<div class="card">

<img src="https://images.unsplash.com/photo-1552664730-d307ca884978">

<div class="card-content">

<h3>Startup Meetup</h3>

<p>June 10, 2026</p>

<a href="events.php" class="view-btn">View Details</a>

</div>

</div>


<div class="card">

<img src="https://images.unsplash.com/photo-1547891654-e66ed7ebb968">

<div class="card-content">

<h3>Art Exhibition</h3>

<p>June 25, 2026</p>

<a href="events.php" class="view-btn">View Details</a>

</div>

</div>

</div>

</div>

<footer>

© 2026 EventEase | Online Event Management System

</footer>

</body>

</html>