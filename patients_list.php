<?php
include("db.php");

$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search_text'];
}

if ($search == "") {
    $sql = "SELECT patients.*, doctors.name AS doctor_name FROM patients 
            JOIN doctors ON patients.doctor_id = doctors.id order by patients.id";
} else {
    $sql = "SELECT patients.*, doctors.name AS doctor_name FROM patients 
            JOIN doctors ON patients.doctor_id = doctors.id 
            WHERE patients.name LIKE '%$search%' OR doctors.name LIKE '%$search%' order by patients.id";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients List</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
        background-image: url('images/patientss.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
    }

    .container {
        background-color: rgba(255, 255, 255, 0.85);
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    </style>
</head>
<body>
<header>
    <div style="display:flex;align-items:center;">
        <img src="images/image.jpg" alt="Logo">
        <h1>Patients List</h1>
    </div>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="doctors_list.php">Doctors</a>
    </nav>
</header>

<div class="container">
    <h2>All Patients</h2>

    <form method="post" action="">
        <input type="text" name="search_text" placeholder="Search patient or doctor" value="<?php echo $search; ?>">
        <input type="submit" name="search" value="Search">
        <a href="appointment_form.php" class='green-btn' style="margin-left:10px;">New Appointment</a>
    </form><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Contact</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Reason</th>
            <th>Fee</th>
            <th>Actions</th>
        </tr>
        <?php
        $found = false;
        while ($row = $result->fetch_assoc()) {
            $found = true;
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['contact']."</td>
                    <td>".$row['doctor_name']."</td>
                    <td>".$row['appointment_date']."</td>
                    <td>".$row['reason']."</td>
                    <td>".$row['fee']."</td>
                    <td>
                        <a href='edit_patient.php?id=".$row['id']."' class='blue-btn'>Edit</a>  
                        <a href='delete_patient.php?id=".$row['id']."' class='red-btn' onclick=\"return confirm('Are you sure?')\">Delete</a>
                    </td>
                </tr>";
        }
        if (!$found) {
            echo "<tr><td colspan='9'>No records found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
