<?php

session_start();

if (!isset($_SESSION['biodata'])) {
    echo "No biodata found!";
    exit();
}

$data = $_SESSION['biodata'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata</title>
</head>
<body>

    <h2>STUDENT BIODATA DETAILS</h2>

    <table border="1" cellpadding="10">

        <tr>
            <td>Full Name</td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
        </tr>

        <tr>
            <td>Student ID</td>
            <td><?php echo htmlspecialchars($data['id']); ?></td>
        </tr>

        <tr>
            <td>Age</td>
            <td><?php echo htmlspecialchars($data['umur']); ?></td>
        </tr>

        <tr>
            <td>Gender</td>
            <td><?php echo htmlspecialchars($data['jantina']); ?></td>
        </tr>

        <tr>
            <td>Course</td>
            <td><?php echo htmlspecialchars($data['kursus']); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo htmlspecialchars($data['email']); ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
        </tr>

    </table>

    <br>

    <a href="index.php">Back to Form</a>

</body>
</html>