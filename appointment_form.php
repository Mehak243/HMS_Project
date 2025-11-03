<?php
include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    
    $dres = $conn->query("SELECT doctorfee, hospitalfee FROM doctors WHERE id = $doctor_id");
    if ($dres->num_rows > 0) {
        $drow = $dres->fetch_assoc();
        $doctorfee = $drow['doctorfee'];
        $hospitalfee = $drow['hospitalfee'];
        $fee = $doctorfee + $hospitalfee;
    } else {
        $fee = 0;
    }

    
    $sql = "INSERT INTO patients (name, age, contact, doctor_id, appointment_date, reason, fee) 
              VALUES ('$name', '$age', '$contact', '$doctor_id', '$appointment_date', '$reason', '$fee')";

    if ($conn->query($sql)) {
        $message = "Appointment booked successfully! Total fee: " . $fee;
    } else {
        $message = "Error booking appointment!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('images/hospital.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        .form-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type=text], input[type=number], input[type=date], select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            box-sizing: border-box;
        }
        .message {
            color: green;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>
<header> 
    <div style="display:flex;align-items:center;">
        <img src="images/image.jpg" alt="Logo">
    </div>   
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="doctors_list.php">Doctors</a>
        <a href="patients_list.php">Patients</a>
    </nav>
</header>
<body>
<div class="form-box">
    <h2>Book an Appointment</h2>

    <?php
    if ($message != "") {
        echo "<p class='message'>$message</p>";
    }
    ?>

    <form method="post" action="">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Age:</label>
        <input type="number" name="age" required>

        <label>Contact:</label>
        <input type="text" name="contact" required>

        <label>Select Doctor:</label>
        <select name="doctor_id" required>
            <option value="">Select Doctor:</option>
            <?php
            $result = $conn->query("SELECT * FROM doctors");
            while ($row = $result->fetch_assoc()) {
                $total_fee = $row['doctorfee'] + $row['hospitalfee'];
                echo "<option value='".$row['id']."'>".$row['name']." (".$row['specialization'].") - Fee: ".$total_fee."</option>";
            }
            ?>
        </select>

        <label>Appointment Date:</label>
        <input type="date" name="appointment_date" required>

        <label>Reason for Visit:</label>
        <textarea name="reason" required></textarea>

        <br><br>
        <input type="submit" value="Book Appointment">
    </form>
</div>
</body>
</html>