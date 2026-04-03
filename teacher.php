<?php
$conn = mysqli_connect("localhost","root","","rp_manag");

// ADD
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['dept'];

    mysqli_query($conn,"INSERT INTO faculty(name,email,department)
    VALUES('$name','$email','$dept')");
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM faculty WHERE id=$id");
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $dept = $_POST['dept'];

    mysqli_query($conn,"UPDATE faculty SET 
    name='$name', email='$email', department='$dept'
    WHERE id=$id");
}

// FETCH
$data = mysqli_query($conn,"SELECT * FROM faculty");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  
        font-family: 'Segoe UI', sans-serif;
}
/* Body */
body {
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
    padding:20px;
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
    animation: fadeIn 1s;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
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

<h4>User Management</h4>

<!-- ADD FORM -->
<form method="POST" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="name" placeholder="Name" class="form-control" required>
    </div>

    <div class="col-md-3">
        <input type="email" name="email" placeholder="Email" class="form-control" required>
    </div>

    <div class="col-md-3">
        <input type="text" name="dept" placeholder="Department" class="form-control" required>
    </div>

    <div class="col-md-3">
        <button name="add" class="btn btn-red w-100">+ Add</button>
    </div>
</form>

<!-- TABLE -->
<table class="table table-bordered text-center">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<tr>
<form method="POST">

<td><?php echo $row['id']; ?></td>

<td>
<input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control">
</td>

<td>
<input type="text" name="email" value="<?php echo $row['email']; ?>" class="form-control">
</td>

<td>
<input type="text" name="dept" value="<?php echo $row['department']; ?>" class="form-control">
</td>

<td>
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<button name="update" class="btn btn-success">Update</button>
</td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
</td>

</form>
</tr>

<?php } ?>

</table>

</div>
</div>

<!-- Animation JS -->
<script>
document.querySelectorAll("tr").forEach((row, i) => {
    row.style.opacity = 0;
    setTimeout(() => {
        row.style.transition = "0.5s";
        row.style.opacity = 1;
    }, i * 100);
});
</script>

</body>
</html>