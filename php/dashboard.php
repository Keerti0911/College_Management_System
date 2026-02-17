<?php
session_start();

// block access if not logged in
if(!isset($_SESSION["user_regno"])){
    header("Location: ../pages/signin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

<link rel="stylesheet" href="../styles/style.css">
<link rel="stylesheet" href="../styles/all.css">

<title>Dashboard</title>
</head>

<body>

<div class="d-flex" id="wrapper">

<!-- Sidebar -->
<div class="bg-white" id="sidebar-wrapper">

<div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold border-bottom">
CMS
</div>

<div class="list-group list-group-flush my-3">

<a href="dashboard.php" class="list-group-item list-group-item-action active">
<i class="fas fa-tachometer-alt me-2"></i>Dashboard
</a>

<a href="../pages/semesterRegistration.html" class="list-group-item list-group-item-action">
<i class="fas fa-file-alt me-2"></i>Registration
</a>

<a href="../pages/noticeBoard.html" class="list-group-item list-group-item-action">
<i class="fas fa-scroll me-2"></i>Notice Board
</a>

<a href="../pages/teacherFeedback.html" class="list-group-item list-group-item-action">
<i class="fas fa-comment me-2"></i>Teacher Feedback
</a>

<a href="../pages/aboutUs.html" class="list-group-item list-group-item-action">
<i class="fas fa-address-card me-2"></i>About Us
</a>

<a href="logout.php" class="list-group-item list-group-item-action text-danger">
<i class="fas fa-power-off me-2"></i>Logout
</a>

</div>
</div>
<!-- End Sidebar -->


<!-- Page Content -->
<div id="page-content-wrapper">

<nav class="navbar navbar-light bg-transparent px-4 mt-3">

<h4>
Welcome,
<?php echo htmlspecialchars($_SESSION["username"]); ?>
</h4>

</nav>


<div class="container-fluid px-4">

<div class="row g-3 my-4">

<div class="col-md-3">
<div class="p-3 bg-white shadow rounded text-center">
<h3>8 LPA</h3>
<p>Highest Package</p>
</div>
</div>

<div class="col-md-3">
<div class="p-3 bg-white shadow rounded text-center">
<h3>90%</h3>
<p>Placements</p>
</div>
</div>

<div class="col-md-3">
<div class="p-3 bg-white shadow rounded text-center">
<h3>A</h3>
<p>NAAC Rating</p>
</div>
</div>

<div class="col-md-3">
<div class="p-3 bg-white shadow rounded text-center">
<h3>2900</h3>
<p>Students</p>
</div>
</div>

</div>


<!-- Welcome Section -->
<div class="text-center mt-5">
<h3>Welcome to Student System</h3>

<img src="../images/college.jpg" style="border-radius:12px; max-width:500px; width:100%;">
</div>

</div>
</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

<script>
var el = document.getElementById("wrapper");
var toggleButton = document.getElementById("menu-toggle");

if(toggleButton){
toggleButton.onclick=function(){
el.classList.toggle("toggled");
}
}
</script>

</body>
</html>
