<?php
include("db.php");

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM patients WHERE id=$id");
if ($res->num_rows == 0) {
    echo "Patient not found.";
    exit;
}
$row = $res->fetch_assoc();

$message = "";

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $contact = $_POST['contact'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $reason = $_POST['reason'];

    $dres = $conn->query("SELECT doctorfee, hospitalfee FROM doctors WHERE id=$doctor_id");
    if ($dres->num_rows > 0) {
        $drow = $dres->fetch_assoc();
        $doctorfee = $drow['doctorfee'];
        $hospitalfee = $drow['hospitalfee'];
        $fee = $doctorfee + $hospitalfee;
    } else {
        $fee = 0;
    }

    $sql = "UPDATE patients SET name='$name', age='$age', contact='$contact', doctor_id='$doctor_id',
              appointment_date='$date', reason='$reason', fee='$fee' WHERE id=$id";
    $update = $conn->query($sql);

    if ($update) {
        $message = "Patient updated successfully!";
    } else {
        $message = "Error updating record!";
    }

    $res = $conn->query("SELECT * FROM patients WHERE id=$id");
    $row = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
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
            text-align: center;
        }
        .error-message {
            color: red;
            font-weight: bold;
            margin-top: 10px;
            text-align: center;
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
    <h2>Edit Patient Information</h2>

    <?php
    if ($message != "") {
        if ($message == "Patient updated successfully!") {
            echo "<p class='message'>$message</p>";
        } else {
            echo "<p class='error-message'>$message</p>";
        }
    }
    ?>

    <form method="post">
        <label>Full Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Age:</label>
        <input type="number" name="age" value="<?php echo $row['age']; ?>" required>

        <label>Contact:</label>
        <input type="text" name="contact" value="<?php echo $row['contact']; ?>" required>

        <label>Doctor:</label>
        <select name="doctor_id" required>
            <?php
            $doctors = $conn->query("SELECT * FROM doctors");
            while ($d = $doctors->fetch_assoc()) {
                if ($d['id'] == $row['doctor_id']) {
                    echo "<option value='".$d['id']."' selected>".$d['name']." (".$d['specialization'].")</option>";
                } else {
                    echo "<option value='".$d['id']."'>".$d['name']." (".$d['specialization'].")</option>";
                }
            }
            ?>
        </select>

        <label>Appointment Date:</label>
        <input type="date" name="date" value="<?php echo $row['appointment_date']; ?>" required>

        <label>Reason for Visit:</label>
        <textarea name="reason" required><?php echo $row['reason']; ?></textarea>

        <br><br>
        <input type="submit" name="update" value="Update Patient">
    </form>
</div>
</body>
</html>
