<?php

include 'db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM students"
);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<h2 align="center">
    Student Dashboard
</h2>

<table border="1" width="80%" align="center">

<tr>

    <th>ID</th>
    <th>Name</th>
    <th>Roll No</th>
    <th>Email</th>
    <th>Department</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['rollno']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['department']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>