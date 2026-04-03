<?php
$conn = mysqli_connect("localhost","root","","rp_manag");

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM attendance WHERE id=$id");
}

// FILTER
$where = "";
if(isset($_POST['filter'])){
    $roll = $_POST['roll_no'];
    if($roll != ""){
        $where = "WHERE roll_no='$roll'";
    }
}

// FETCH DATA
$data = mysqli_query($conn,"SELECT * FROM attendance $where");

// SUMMARY
$total = 0;
$present = 0;
$absent = 0;

$records = [];

while($row = mysqli_fetch_assoc($data)){
    $total++;
    if($row['status']=="Present"){
        $present++;
    } else {
        $absent++;
    }
    $records[] = $row;
}

$percent = ($total>0)? ($present/$total)*100 : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family: 'Segoe UI';
     background: linear-gradient(135deg,#f8c6c6,#f4978e);

}

/* Box */
.box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    animation: fadeIn 1s;
}

/* Cards */
.card-box{
    background:#fff;
    padding:15px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    transition:0.3s;
}
.card-box:hover{
    transform:scale(1.08);
}

/* Table */
table{
    animation: slideUp 1s;
}

/* Status */
.present{
    color:green;
    font-weight:bold;
}
.absent{
    color:red;
    font-weight:bold;
}

/* Animations */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1;}
}

@keyframes slideUp{
    from{opacity:0; transform:translateY(50px);}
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

<h2 class="text-center mb-4">📊 Attendance Report</h2>

<!-- FILTER -->
<form method="POST" class="row mb-4">

<div class="col-md-4">
<input type="text" name="roll_no" class="form-control" placeholder="Enter Roll No">
</div>

<div class="col-md-2">
<button name="filter" class="btn btn-primary">Filter</button>
</div>

<div class="col-md-2">
<a href="report.php" class="btn btn-secondary">Reset</a>
</div>

</form>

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
<h4><?php echo $present; ?></h4>
<p>Present</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h4><?php echo $absent; ?></h4>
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

<!-- TABLE -->
<table class="table table-bordered text-center">

<tr>
<th>ID</th>
<th>Course</th>
<th>Date</th>
<th>Roll</th>
<th>Status</th>
<th>Delete</th>
</tr>

<?php foreach($records as $row){ ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['course_name'] ?></td>
<td><?= $row['enroll_date'] ?></td>
<td><?= $row['roll_no'] ?></td>

<td class="<?= ($row['status']=="Present") ? 'present':'absent' ?>">
<?= $row['status'] ?>
</td>

<td>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete record?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

<script>

// Row animation
document.querySelectorAll("tr").forEach((row,i)=>{
    row.style.opacity=0;
    setTimeout(()=>{
        row.style.transition="0.5s";
        row.style.opacity=1;
    },i*100);
});

</script>

</body>
</html>