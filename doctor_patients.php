<?php
include("db.php");

if (!isset($_GET['doctor_id'])) {
    echo "Invalid request!";
    exit;
}

$doctor_id = $_GET['doctor_id'];

$doctor_res = $conn->query("SELECT * FROM doctors WHERE id=$doctor_id");
if ($doctor_res->num_rows == 0) {
    echo "Doctor not found.";
    exit;
}
$doctor = $doctor_res->fetch_assoc();

$patients = $conn->query("SELECT * FROM patients WHERE doctor_id=$doctor_id order by patients.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients of <?php echo $doctor['name']; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
        background-image: url('images/patientdoctor.jpg');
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
        <h1>Doctor: <?php echo $doctor['name']; ?> (<?php echo $doctor['specialization']; ?>)</h1>
    </div>
    <nav>
        <a href="doctors_list.php">Back to Doctors</a>
        <a href="index.php">Dashboard</a>
    </nav>
</header>

<div class="container">
    <h2>Patients Assigned to <?php echo $doctor['name']; ?></h2>

    <table>
        <tr>
            <th>Patient ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Contact</th>
            <th>Appointment Date</th>
            <th>Reason</th>
            <th>Fee</th>
        </tr>
        <?php
        $found = false;
        while ($row = $patients->fetch_assoc()) {
            $found = true;
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['contact']."</td>
                    <td>".$row['appointment_date']."</td>
                    <td>".$row['reason']."</td>
                    <td>".$row['fee']."</td>
                </tr>";
        }
        if (!$found) {
            echo "<tr><td colspan='7'>No patients booked with this doctor yet.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
