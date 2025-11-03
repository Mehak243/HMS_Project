<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Hospital Management System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-image: url('images/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }
        .overlay {
            background-color: rgba(0,0,0,0.55);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        header {
            width: 100%;
            padding: 15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-sizing: border-box;
        }
        header img { width:60px; height:60px; border-radius:50%; }
        header h1 { margin:0; font-size:22px; color:#fff; }
        .welcome {
            margin-top: 60px;
            text-align: center;
            max-width: 900px;
            width: 90%;
            background: rgba(255,255,255,0.06);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.5);
        }
        .options { margin-top: 20px; display:flex; gap:18px; justify-content:center; flex-wrap:wrap; }
        .card {
            background: rgba(255,255,255,0.12);
            padding: 18px 28px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            min-width: 220px;
            text-align:center;
            transition: transform .12s ease;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .card:hover { transform: translateY(-6px); background: rgba(255,255,255,0.14); }
        .card small { display:block; margin-top:8px; color:#f3f3f3cc; font-size:13px; }
        footer { margin-top:40px; padding:14px; color:#fff; opacity:0.9; }
    </style>
</head>
<body>
<div class="overlay">
    <header>
        <div style="display:flex;align-items:center;gap:12px;">
            <img src="images/image.jpg" alt="Logo">
            <h1 style="font-family: 'Arial Black', Gadget, sans-serif;">Hospital Management System</h1>
        </div>
    </header>

    <div class="welcome">
        <h2 font="Brush Script">Welcome, Mehak</h2>
        <p>Use the links below to manage appointments, patients and doctors.</p>

        <div class="options">
            <a class="card" href="appointment_form.php">
                <strong>Book Appointment</strong>
                <small>Book a patient appointment</small>
            </a>

            <a class="card" href="patients_list.php">
                <strong>View / Manage Patients</strong>
                <small>List, search, edit or delete patient appointments</small>
            </a>

            <a class="card" href="doctors_list.php">
                <strong>View Doctors</strong>
                <small>See doctors and patients assigned to each doctor</small>
            </a>
</div>
</body>
</html>
