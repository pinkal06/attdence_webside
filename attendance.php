<?php
$conn = mysqli_connect("localhost","root","","rp_manag");

// ADD
if(isset($_POST['add'])){
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $date = $_POST['enroll_date'];
    $roll = $_POST['roll_no'];
    $status = $_POST['status'];

    mysqli_query($conn,"INSERT INTO attendance(course_code,course_name,enroll_date,roll_no,status)
    VALUES('$code','$name','$date','$roll','$status')");
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM attendance WHERE id=$id");
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $code = $_POST['course_code'];
    $name = $_POST['course_name'];
    $date = $_POST['enroll_date'];
    $roll = $_POST['roll_no'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE attendance SET
    course_code='$code',
    course_name='$name',
    enroll_date='$date',
    roll_no='$roll',
    status='$status'
    WHERE id=$id");
}

// FETCH
$data = mysqli_query($conn,"SELECT * FROM attendance");

// SUMMARY
$total = mysqli_num_rows($data);
$present = mysqli_query($conn,"SELECT COUNT(*) as p FROM attendance WHERE status='Present'");
$absent = mysqli_query($conn,"SELECT COUNT(*) as a FROM attendance WHERE status='Absent'");

$p = mysqli_fetch_assoc($present)['p'];
$a = mysqli_fetch_assoc($absent)['a'];

$percent = ($total>0)? ($p/$total)*100 : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Page</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
background: linear-gradient(135deg,#f8c6c6,#f4978e);
    
    font-family: 'Segoe UI';
}

.box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    animation: fadeIn 1s;
}

.card-box{
    background:#fff;
    padding:15px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    transition:0.3s;
}
.card-box:hover{
    transform:scale(1.05);
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1;}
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


<div class="container mt-5">
<div class="box">

<h3 class="text-center mb-4">📊 Attendance Management</h3>

<!-- SUMMARY -->
<div class="row mb-4 text-center">

<div class="col-md-3">
<div class="card-box">
<h4><?php echo $total; ?></h4>
<p>Total</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h4><?php echo $p; ?></h4>
<p>Present</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h4><?php echo $a; ?></h4>
<p>Absent</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h4><?php echo round($percent,2); ?>%</h4>
<p>Attendance %</p>
</div>
</div>

</div>

<!-- FORM -->
<form method="POST" class="row g-2 mb-4">

<div class="col-md-2">
<input type="text" name="course_code" placeholder="Course Code" class="form-control" required>
</div>

<div class="col-md-2">
<input type="text" name="course_name" placeholder="Course" class="form-control" required>
</div>

<div class="col-md-2">
<input type="date" name="enroll_date" class="form-control" required>
</div>

<div class="col-md-2">
<input type="text" name="roll_no" placeholder="Roll No" class="form-control" required>
</div>

<div class="col-md-2">
<select name="status" class="form-control" required>
<option value="">Select</option>
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
</div>

<div class="col-md-2">
<button name="add" class="btn btn-success w-100">
<i class="fa fa-plus"></i> Add
</button>
</div>

</form>

<!-- TABLE -->
<table class="table table-bordered text-center">

<tr>
<th>ID</th>
<th>Course Code</th>
<th>Course</th>
<th>Date</th>
<th>Roll</th>
<th>Status</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php 
mysqli_data_seek($data,0);
while($row = mysqli_fetch_assoc($data)){ 
?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>

<td><input type="text" name="course_code" value="<?php echo $row['course_code']; ?>" class="form-control"></td>

<td><input type="text" name="course_name" value="<?php echo $row['course_name']; ?>" class="form-control"></td>

<td><input type="date" name="enroll_date" value="<?php echo $row['enroll_date']; ?>" class="form-control"></td>

<td><input type="text" name="roll_no" value="<?php echo $row['roll_no']; ?>" class="form-control"></td>

<td>
<select name="status" class="form-control">
<option <?php if($row['status']=="Present") echo "selected"; ?>>Present</option>
<option <?php if($row['status']=="Absent") echo "selected"; ?>>Absent</option>
</select>
</td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button name="update" class="btn btn-success btn-sm">
<i class="fa fa-pen"></i>
</button>
</td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
<i class="fa fa-trash"></i>
</a>
</td>

</form>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>