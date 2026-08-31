<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>
<style>
body{font-family:Arial;background:#f2f2f2;padding:20px}
.box{background:white;padding:20px;border-radius:10px;max-width:800px;margin:auto;box-shadow:0 0 10px #ccc}
input{padding:10px;margin:5px;border:1px solid #ccc;border-radius:5px}
table{width:100%;margin-top:20px;border-collapse:collapse}
th,td{padding:10px;border:1px solid #ddd;text-align:left}
th{background:#007BFF;color:white}
.btn{background:#007BFF;color:white;border:none;padding:10px 15px;border-radius:5px;cursor:pointer}
.btn:hover{background:#0056b3}
.del{color:red;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<div class="box">
<h2>Student Management System</h2>
<form method="POST">
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="text" name="course" placeholder="Enter Course" required>
<input type="submit" name="add" value="Add Student" class="btn">
</form>

<?php
if(isset($_POST['add'])){
 $name = $_POST['name'];
 $email = $_POST['email'];
 $course = $_POST['course'];
 mysqli_query($conn,"INSERT INTO students(name,email,course) VALUES('$name','$email','$course')");
 header("Location: index.php");
}
if(isset($_GET['delete'])){
 $id = $_GET['delete'];
 mysqli_query($conn,"DELETE FROM students WHERE id=$id");
 header("Location: index.php");
}
$result = mysqli_query($conn,"SELECT * FROM students");
?>

<h3>Student List</h3>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th></tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><a href="?delete=<?php echo $row['id']; ?>" class="del">Delete</a></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>