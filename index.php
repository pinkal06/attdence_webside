<!DOCTYPE html>
<html>
<head>
<title>Attendance System</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Body */
body {
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar {
    background: #FF7070;
}

.navbar-brand {
    color: black !important;
    font-weight: bold;
    font-size: 24px;
}

.nav-link {
    color: white !important;
    margin: 0 10px;
    transition: 0.3s;
}

.nav-link:hover {
    color: black !important;
}

/* Hero Section */
.hero {
    height: 90vh;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1523580494863-6f3031224c94');
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
}

.hero h1 {
    font-size: 50px;
    animation: fadeInDown 1s ease;
}

.hero p {
    animation: fadeInUp 1.2s ease;
}

.btn-custom {
    background: #ff4c68;
    color: white;
    padding: 10px 25px;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-custom:hover {
    background: #e63e5c;
}



/* Cards */
.module-card {
    background: white;
    padding: 25px;
    margin: 15px;
    border-radius: 15px;
    transition: 0.3s;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
    animation: fadeUp 1s ease;
}

/* Hover Effect */
.module-card:hover {
    transform: translateY(-10px) scale(1.03);
}

/* Mail Box */
.mail-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
    animation: slideLeft 1s ease;
    text-align: center;
}

/* Map Box */
.map-box {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
    animation: slideRight 1s ease;
    text-align: center;
}

/* Inputs */
.mail-box input,
.mail-box textarea {
    width: 90%;
    padding: 10px;
    margin: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

/* Button */
.mail-box button {
    padding: 10px 20px;
    background: #ff6b6b;
    color: white;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    transition: 0.3s;
}

.mail-box button:hover {
    background: #e55050;
    transform: scale(1.05);
}

/* Animations */
@keyframes slideLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}
/* Footer Background */
.footer {
    background: linear-gradient(135deg,#ff4d4d,#EB4C4C);
    color: white;
    padding-top: 50px;
    margin-top: 60px;
    animation: fadeIn 1.5s ease;
}

/* Container */
.footer-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    padding: 20px;
}

/* Boxes */
.footer-box {
    width: 220px;
    margin: 15px;
    animation: slideUp 1s ease;
}

.footer-box h3 {
    margin-bottom: 15px;
    border-bottom: 2px solid #ff4c68;
    display: inline-block;
    padding-bottom: 5px;
}

/* Links */
.footer-box a {
    display: block;
    color: #ddd;
    text-decoration: none;
    margin: 8px 0;
    transition: 0.3s;
}

.footer-box a:hover {
    color: white;
    transform: translateX(8px);
}

/* Social Icons */
.social-icons a {
    font-size: 20px;
    margin-right: 10px;
    display: inline-block;
    transition: 0.3s;
}

.social-icons a:hover {
    transform: scale(1.3) rotate(10deg);
    color: #ff4c68;
}

/* Bottom */
.footer-bottom {
    text-align: center;
    background: rgba(0,0,0,0.4);
    padding: 15px;
    margin-top: 20px;
}

/* Animations */
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
/* Navbar */
.navbar{
    background:#ff4d4d;
}

.navbar a{
    color:white !important;
    font-weight:bold;
}

/* Cards */
.card-box{
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition:0.3s;
}

.card-box:hover{
    transform:scale(1.05);
}

.icon{
    font-size:40px;
    color:#ff1a1a;
}

.btn-custom{
    background:#ff1a1a;
    color:white;
    border:none;
}

.btn-custom:hover{
    background:#cc0000;
}
.mentor-card{
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    transition:0.4s;
}

.mentor-card:hover{
    transform:translateY(-10px) scale(1.05);
}

.mentor-img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
    margin-bottom:15px;
    border:4px solid #ff4d4d;
    transition:0.4s;
}

.mentor-card:hover .mentor-img{
    transform:scale(1.1);
}
.pro-card{
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    transition:0.4s;
    position:relative;
    overflow:hidden;
}

.pro-card::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background:linear-gradient(45deg,#ff4d4d,#FF7070,#ff9999);
    top:0;
    left:-100%;
    transition:0.5s;
    z-index:0;
}

.pro-card:hover::before{
    left:0;
}

.pro-card *{
    position:relative;
    z-index:1;
}

.pro-card:hover{
    transform:translateY(-15px) scale(1.05);
    color:white;
}

.pro-icon{
    font-size:45px;
    margin-bottom:15px;
    color:#ff1a1a;
    transition:0.4s;
}

.pro-card:hover .pro-icon{
    color:white;
    transform:rotate(360deg);
}

.btn-pro{
    background:#ff1a1a;
    color:white;
    border:none;
    margin-top:10px;
}

.pro-card:hover .btn-pro{
    background:white;
    color:#ff1a1a;
}
.footer-box a {
    display: block;
    color: #ddd;
    text-decoration: none;
    margin: 8px 0;
    transition: 0.3s;
}

.footer-box a:hover {
    color: #fff;
    padding-left: 10px;
}
</style>

</head>

<body>

<!-- 🔷 Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">📘 Attendance</a>

    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#menu">
        ☰
    </button>

    <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
             <li class="nav-item"><a class="nav-link" href="teacher.php">teacher</a></li>
              <li class="nav-item"><a class="nav-link" href="subject.php">subject</a></li>
                 <li class="nav-item"><a class="nav-link" href="timetable.php">timetable</a></li>
            <li class="nav-item"><a class="nav-link" href="student.php">Student</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php">Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php">Report</a></li>
        </ul>
    </div>
  </div>
</nav>

<!-- 🔷 Hero Section -->
<div class="hero">
    <div>
        <h1>Smart Attendance System</h1>
        <p>Manage Students, Attendance & Reports Easily</p>
        <a href="student.php" class="btn btn-custom mt-3">Get Started</a>
    </div>
</div>

<div class="container mt-5">

<h3 class="text-center mb-5" style="font-size: 50px;">📊 Management Dashboard</h3>
<br>
<br>
<div class="row g-4">

<!-- CARD -->
<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-user pro-icon"></i>
    <h5>Teacher</h5>
    <p>Manage faculty records and details</p>
    <a href="teacher.php" class="btn btn-pro">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-book pro-icon"></i>
    <h5>Subject</h5>
    <p>Manage subject details and allocation</p>
    <a href="subject.php" class="btn btn-pro">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-clock pro-icon"></i>
    <h5>Timetable</h5>
    <p>Schedule and manage class timetable</p>
    <a href="timetable.php" class="btn btn-pro">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-users pro-icon"></i>
    <h5>Student</h5>
    <p>Manage student information</p>
    <a href="student.php" class="btn btn-pro">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-chart-bar pro-icon"></i>
    <h5>Attendance</h5>
    <p>Track and manage attendance records</p>
    <a href="attendance.php" class="btn btn-pro">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="pro-card">
    <i class="fa fa-file pro-icon"></i>
    <h5>Report</h5>
    <p>View attendance reports and analysis</p>
    <a href="report.php" class="btn btn-pro">Open</a>
</div>
</div>

</div>
</div>
<!-- Mentor Section -->
<div class="container mt-5">
<br>
<br>
<h3 class="text-center mb-4" style="font-size: 50px;">👨‍🏫 Our Expert Mentors</h3>
<br>
<br>
<div class="row g-4">

<!-- CARD START -->
<!-- Copy same block 12 times -->

<div class="col-md-3">
<div class="mentor-card text-center">

<img src="ajay paarikha.jpeg" class="mentor-img">

<h5>ajay paarikha</h5>
<p class="text-muted">HOD</p>

<p class="small">
    10+ years experience in digital marketing and SEO strategies.
     Former Marketing Manager .
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>20K+</h6>
<small>HOD</small>
</div>
<div>
<h6>10</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 2 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="8.jpg" class="mentor-img">

<h5>PARUL BHEDA</h5>
<p class="text-muted">Digital Marketing Guru</p>

<p class="small">
10+ years experience in digital marketing and SEO strategies.
Former Marketing Manager.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>15K+</h6>
<small> faculty</small>
</div>
<div>
<h6>8</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 3 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="2.jpg" class="mentor-img">

<h5>RUCHITA SHAH</h5>
<p class="text-muted">Data Science Specialist</p>

<p class="small">
7+ years experience in data analysis and machine learning.
Former Data Scientist at Facebook.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>18K+</h6>
<small> faculty</small>
</div>
<div>
<h6>12</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 4 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="3.jpg" class="mentor-img">

<h5>NIYATI VASHISTHA</h5>
<p class="text-muted">Graphic Design Artist</p>

<p class="small">
9+ years experience in graphic design and visual arts.
Former Creative Director at Adobe.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>22K+</h6>
<small> faculty</small>
</div>
<div>
<h6>9</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>
<div class="row g-4">

<!-- CARD START -->
<!-- Copy same block 12 times -->

<div class="col-md-3">
<div class="mentor-card text-center">

<img src="4.jpg" class="mentor-img">

<h5>CHINTAN GOHEL</h5>
<p class="text-muted">network</p>

<p class="small">
    10+ years experience in digital marketing and SEO strategies. 
    Former Marketing Manager .
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>20K+</h6>
<small> faculty</small>
</div>
<div>
<h6>10</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 2 -->

<div class="col-md-3">
<div class="mentor-card text-center">

<img src="5.jpg" class="mentor-img">

<h5>PARTH SIR
</h5>
<p class="text-muted">Digital Marketing Guru</p>

<p class="small">
10+ years experience in digital marketing and SEO strategies.
Former Marketing Manager .
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>15K+</h6>
<small> faculty</small>
</div>
<div>
<h6>8</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 3 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="6.jpg" class="mentor-img">

<h5>RUPA TRIVEDI</h5>
<p class="text-muted">Data Science Specialist</p>

<p class="small">
7+ years experience in data analysis and machine learning.
Former Data Scientist at Facebook.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>18K+</h6>
<small> faculty</small>
</div>
<div>
<h6>12</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 4 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="7.jpg" class="mentor-img">

<h5>KAMALESH SALUNKE</h5>
<p class="text-muted">Graphic Design Artist</p>

<p class="small">
9+ years experience in graphic design and visual arts.
Former Creative Director at Adobe.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>22K+</h6>
<small> faculty</small>
</div>
<div>
<h6>9</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>
<div class="row g-4">

<!-- CARD START -->
<!-- Copy same block 12 times -->

<div class="col-md-3">
<div class="mentor-card text-center">

<img src="9.jpg" class="mentor-img">

<h5>DHIREN PATEL</h5>
<p class="text-muted">web development   </p>

<p class="small">
    10+ years experience in digital marketing and SEO strategies. Former Marketing Manager.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>20K+</h6>
<small> faculty</small>
</div>
<div>
<h6>10</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 2 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="1.jpg" class="mentor-img">

<h5>NEEPA SHAH</h5>
<p class="text-muted">Digital Marketing Guru</p>

<p class="small">
10+ years experience in digital marketing and SEO strategies.
Former Marketing Manager .
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>15K+</h6>
<small> faculty</small>
</div>
<div>
<h6>8</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 3 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="download (2).jpg" class="mentor-img">

<h5>Mike Chen</h5>
<p class="text-muted">Data Science Specialist</p>

<p class="small">
7+ years experience in data analysis and machine learning.
Former Data Scientist at Facebook.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>18K+</h6>
<small> faculty</small>
</div>
<div>
<h6>12</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>

<!-- CARD 4 -->
<div class="col-md-3">
<div class="mentor-card text-center">

<img src="download (3).jpg" class="mentor-img">

<h5>Emma Davis</h5>
<p class="text-muted">Graphic Design Artist</p>

<p class="small">
9+ years experience in graphic design and visual arts.
Former Creative Director at Adobe.
</p>

<div class="d-flex justify-content-around mt-3">
<div>
<h6>22K+</h6>
<small> faculty</small>
</div>
<div>
<h6>9</h6>
<small>Courses</small>
</div>
</div>

</div>
</div>


<script>

// Fade Animation
document.querySelectorAll(".mentor-card").forEach((card,i)=>{
    card.style.opacity = 0;
    card.style.transform = "translateY(30px)";

    setTimeout(()=>{
        card.style.transition = "0.6s";
        card.style.opacity = 1;
        card.style.transform = "translateY(0)";
    }, i * 150);
});

</script>

<br>

<br>
<br>
<br>
<h2 class="text-center mb-4 fw-bold">
    📩 Contact & Location
</h2>
<br>
<br>
<div class="container mt-5">

    <div class="row">

<br>
<br>
        <!-- 🔷 Form -->
        <div class="col-md-6">
            <div class="mail-box">

                <h2>📩 Send Attendance Notification</h2>

                <form method="POST">

                    <input type="text" name="name" placeholder="Enter Name" required>

                    <input type="email" name="email" placeholder="Enter Email" required>

                    <textarea name="message" placeholder="Enter Message"></textarea>

                    <button name="send">Send Mail</button>

                </form>

            </div>
        </div>

        <!-- 🔷 Map -->
        <div class="col-md-6">
            <div class="map-box">

                <h2>📍 College Location</h2>

                <iframe 
                    src="https://www.google.com/maps?q=Ahmedabad+College&output=embed"
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>

            </div>
        </div>

    </div>

</div>
<?php
if(isset($_POST['send'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    $to = $email; // user email
    $subject = "Attendance Notification";

    $message = "Hello $name,\n\nYour attendance has been successfully marked as PRESENT.\n\n$msg";

    $headers = "From: admin@attendance.com";

    if(mail($to, $subject, $message, $headers)){
        echo "<script>alert('Mail Sent Successfully');</script>";
    } else {
        echo "<script>alert('Mail Failed');</script>";
    }
}
?>
<footer class="footer">

    <div class="footer-container">

        <!-- About -->
        <div class="footer-box">
            <h3>📘 Attendance System</h3>
            <p>
                Smart system to manage students, attendance and reports with ease and efficiency.
            </p>
        </div>

      <div class="footer-box">
    <h3>Quick Links</h3>
    
    <a href="index.php">🏠 Home</a>
    <a href="teacher.php">👨‍🏫 Teacher</a>
    <a href="subject.php">📘 Subject</a>
    <a href="timetable.php">🕒 Timetable</a>
    <a href="student.php">🎓 Student</a>
    <a href="attendance.php">📊 Attendance</a>
    <a href="report.php">📑 Report</a>
</div>

        <!-- Contact -->
        <div class="footer-box">
            <h3>Contact Info</h3>
            <p>📧 admin@gmail.com</p>
            <p>📞 +91 9876543210</p>
            <p>📍 Gujarat, India</p>
        </div>

        <!-- Social -->
        <div class="footer-box">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#">🌐</a>
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">💼</a>
            </div>
        </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
        <p>© 2026 Attendance System | All Rights Reserved 😎</p>
    </div>

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>