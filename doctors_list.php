<?php
include("db.php");

$search = "";

if (isset($_POST['search'])) {
    $search = $_POST['search_text'];
}

if ($search == "") {
    $sql = "SELECT * FROM doctors ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM doctors WHERE name LIKE '%$search%' OR specialization LIKE '%$search%' ORDER BY id ASC";
}

$result = $conn->query($sql); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctors List</title>
    <link rel="stylesheet" href="style.css">
    <style>
    body {
        background-image: url('images/doctorss.jpg');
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
        <h1>Doctors List</h1>
    </div>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="patients_list.php">Patients</a>
    </nav>
</header>

<div class="container">
    <h2>All Doctors</h2>

    <form method="post" action="">
        <input type="text" name="search_text" placeholder="Search doctor" value="<?php echo $search; ?>">
        <input type="submit" name="search" value="Search">
    </form><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Doctor Fee</th>
            <th>Hospital Fee</th>
            <th>View Patients</th>
        </tr>
        <?php
        $found = false;
        while ($row = $result->fetch_assoc()) {
            $found = true;
            echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['specialization']."</td>
                <td>".$row['doctorfee']."</td>
                <td>".$row['hospitalfee']."</td>
                <td><a href='doctor_patients.php?doctor_id=".$row['id']."' class='blue-btn'>View Patients</a></td>
            </tr>";
        }
        if (!$found) {
            echo "<tr><td colspan='7'>No doctors found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
