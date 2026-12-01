<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata Form</title>
</head>
<body>

    <h2>STUDENT BIODATA FORM</h2>

    <form action="proses.php" method="POST">

        <label>Full Name:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Student ID:</label><br>
        <input type="text" name="id" required><br><br>

        <label>Age:</label><br>
        <input type="number" name="umur" required><br><br>

        <label>Gender:</label><br>
        <input type="radio" name="jantina" value="Male" required> Male
        <input type="radio" name="jantina" value="Female"> Female
        <br><br>

        <label>Course:</label><br>
        <input type="text" name="kursus" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Address:</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <input type="submit" value="Submit">
        <input type="reset" value="Reset">

    </form>

</body>
</html>