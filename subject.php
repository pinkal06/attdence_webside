<?php
$conn = mysqli_connect("localhost","root","","rp_manag");

// ADD
if(isset($_POST['add'])){
    $sid = $_POST['subject_id'];
    $name = $_POST['subject_name'];
    $class = $_POST['class'];
    $faculty = $_POST['faculty'];

    mysqli_query($conn,"INSERT INTO subjects(subject_id,subject_name,class,faculty)
    VALUES('$sid','$name','$class','$faculty')");
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM subjects WHERE id=$id");
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $sid = $_POST['subject_id'];
    $name = $_POST['subject_name'];
    $class = $_POST['class'];
    $faculty = $_POST['faculty'];

    mysqli_query($conn,"UPDATE subjects SET 
    subject_id='$sid',
    subject_name='$name',
    class='$class',
    faculty='$faculty'
    WHERE id=$id");
}

// FETCH
$data = mysqli_query($conn,"SELECT * FROM subjects");
?>

<!DOCTYPE html>
<html>
<head>
<title>Subject Management</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    
        font-family: 'Segoe UI', sans-serif;
         background: linear-gradient(135deg,#f8c6c6,#f4978e);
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

.box{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.btn-red{
    background:#ff1a1a;
    color:white;
}

.btn-red:hover{
    background:#cc0000;
}

table{
    animation: fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

tr:hover{
    background:#ffe6e6;
    transition:0.3s;
}

.icon-btn{
    border:none;
    background:none;
    font-size:18px;
}

</style>

</head>

<body>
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

<h4><i class="fa fa-book"></i> Subject Management</h4>

<!-- ADD FORM -->
<form method="POST" class="row g-2 mb-4">

    <div class="col-md-2">
        <input type="text" name="subject_id" placeholder="Subject ID" class="form-control" required>
    </div>

    <div class="col-md-3">
        <input type="text" name="subject_name" placeholder="Subject Name" class="form-control" required>
    </div>

    <div class="col-md-2">
        <input type="text" name="class" placeholder="Class" class="form-control" required>
    </div>

    <div class="col-md-3">
        <input type="text" name="faculty" placeholder="Faculty Name" class="form-control" required>
    </div>

    <div class="col-md-2">
        <button name="add" class="btn btn-red w-100">
            <i class="fa fa-plus"></i> Add
        </button>
    </div>

</form>

<!-- TABLE -->
<table class="table table-bordered text-center align-middle">

<tr>
    <th>ID</th>
    <th>Subject ID</th>
    <th>Name</th>
    <th>Class</th>
    <th>Faculty</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>

<td>
<input type="text" name="subject_id" value="<?php echo $row['subject_id']; ?>" class="form-control">
</td>

<td>
<input type="text" name="subject_name" value="<?php echo $row['subject_name']; ?>" class="form-control">
</td>

<td>
<input type="text" name="class" value="<?php echo $row['class']; ?>" class="form-control">
</td>

<td>
<input type="text" name="faculty" value="<?php echo $row['faculty']; ?>" class="form-control">
</td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button name="update" class="icon-btn text-success">
    <i class="fa fa-pen"></i>
</button>
</td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" class="text-danger">
    <i class="fa fa-trash"></i>
</a>
</td>

</form>
</tr>

<?php } ?>

</table>

</div>
</div>

<!-- JS Animation -->
<script>

// Row Animation
document.querySelectorAll("tr").forEach((row, i) => {
    row.style.opacity = 0;
    setTimeout(() => {
        row.style.transition = "0.5s";
        row.style.opacity = 1;
    }, i * 100);
});

// Confirm Delete
document.querySelectorAll("a.text-danger").forEach(btn => {
    btn.addEventListener("click", function(e){
        if(!confirm("Delete this subject?")){
            e.preventDefault();
        }
    });
});

</script>

</body>
</html>