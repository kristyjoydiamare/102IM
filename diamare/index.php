<?php
include 'config.php';

if(isset($_POST['add_student'])){

    $name = $_POST['name'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    $insert = "INSERT INTO students(name, course, year)
               VALUES('$name','$course','$year')";

    mysqli_query($conn, $insert);
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:40px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:10px;
            text-align:center;
        }

        form{
            margin-top:20px;
        }

        input{
            padding:8px;
            margin:5px;
        }

        button{
            padding:8px 15px;
        }
    </style>
</head>
<body>

<h2>Students List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['course']; ?></td>
        <td><?php echo $row['year']; ?></td>
    </tr>
    <?php } ?>
</table>

<h2>Add New Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>

    <input type="text" name="course" placeholder="Enter Course" required>

    <input type="number" name="year" placeholder="Year Level" required>

    <button type="submit" name="add_student">
        Add Student
    </button>
</form>

</body>
</html>