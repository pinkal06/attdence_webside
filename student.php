<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Contact</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Background */
body{
    background: linear-gradient(135deg,#f8c6c6,#f4978e);
    font-family: Arial;
}

/* Navbar */
.navbar{
    background:#ff4d4d;
}
.navbar a{
    color:white !important;
    font-weight:bold;
}
body{
    
        font-family: 'Segoe UI', sans-serif;
}
/* Navbar */
.navbar {
    background: #EB4C4C;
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
/* Container */
.contact-container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:90vh;
}

/* Card */
.contact-left{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    width:350px;
    animation:fadeIn 1s ease;
}

/* Title */
.contact-left-title h2{
    text-align:center;
    color:#ff1a1a;
}
.contact-left-title hr{
    width:60px;
    height:3px;
    background:#ff1a1a;
    margin:auto;
}

/* Inputs */
.contact-inputs{
    width:100%;
    padding:10px;
    margin-top:15px;
    border-radius:10px;
    border:1px solid #ccc;
    transition:0.3s;
}

.contact-inputs:focus{
    border-color:#ff1a1a;
    box-shadow:0 0 10px rgba(255,0,0,0.3);
}

/* Button */
button{
    width:100%;
    padding:10px;
    margin-top:20px;
    border:none;
    background:#ff1a1a;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

button:hover{
    background:#cc0000;
    transform:scale(1.05);
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand text-white">📘 Attendance</a>

<div>
<a href="index.php" class="me-3">Home</a>
<a href="teacher.php" class="me-3">Teacher</a>
<a href="subject.php" class="me-3">Subject</a>
<a href="timetable.php" class="me-3">Timetable</a>
<a href="student.php" class="me-3">Student</a>
<a href="attendance.php" class="me-3">Attendance</a>
<a href="report.php">Report</a>
</div>

</div>
</nav>

<!-- FORM -->
<div class="contact-container">

<form action="https://api.web3forms.com/submit" method="POST" class="contact-left">

<div class="contact-left-title">
<h2>🎓 Student Contact</h2>
<hr>
</div>

<input type="hidden" name="access_key" value="6fd70ffb-a90a-45a8-9233-859017c35532">

<input type="text" name="name" placeholder="Student Name" class="contact-inputs" required>

<input type="email" name="email" placeholder="Email" class="contact-inputs" required>

<input type="text" name="class" placeholder="Class" class="contact-inputs" required>

<input type="text" name="subject" placeholder="Subject" class="contact-inputs">

<textarea name="message" placeholder="Message" class="contact-inputs" required></textarea>

<button type="submit">Send Message</button>

</form>

</div>

<!-- JS Animation -->
<script>

// Input animation
document.querySelectorAll(".contact-inputs").forEach((input,i)=>{
    input.style.opacity=0;
    setTimeout(()=>{
        input.style.transition="0.5s";
        input.style.opacity=1;
    },i*200);
});

</script>

</body>
</html>