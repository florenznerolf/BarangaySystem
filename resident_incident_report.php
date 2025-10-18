<?php 
    error_reporting(E_ALL ^ E_WARNING);
    include('classes/resident.class.php');
    $userdetails = $bmis->get_userdata();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incident Report System | Barangay 8</title>
    <link href="../BarangaySystem/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #f3f3f3;
        }

        .header-bar {
            background-color: #d2691e;
            padding: 10px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-bar .left-logos img {
            height: 70px;
            margin-right: 8px;
        }

        .header-bar .nav-links {
            flex-grow: 1;
            text-align: center;
            margin-left: 400px;
        }

        .header-bar .nav-links a {
            color: white;
            margin: 0 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
        }

        .header-bar .nav-links a:hover {
            text-decoration: underline;
        }

        .header-bar .dropdown button {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }

        .content {
            padding: 100px 20px;
            text-align: center;
        }

        h1 {
            color: #d2691e;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .diagram {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            background: white;
            border-radius: 10px;
            padding: 50px 20px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .diagram-box {
            border: 2px solid #d2691e;
            padding: 15px 25px;
            border-radius: 8px;
            width: 80%;
            background: #fff7f0;
            font-weight: 600;
            color: #333;
        }

        .diagram-box:first-child {
            background: #d2691e;
            color: white;
        }

        .footer {
            background: #022b3a;
            color: #ccc;
            text-align: center;
            padding: 40px 10px;
            margin-top: 100px;
        }

        .footer p {
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .header-bar {
                flex-direction: column;
                text-align: center;
            }

            .header-bar .nav-links {
                margin-left: 0;
                margin-top: 10px;
            }

            .diagram-box {
                width: 90%;
                font-size: 14px;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

    <div class="header-bar">
        <div class="left-logos">
            <img src="../BarangaySystem/icons/logo1.png" alt="Logo 1">
            <img src="../BarangaySystem/icons/logo2.png" alt="Logo 2">
            <img src="../BarangaySystem/icons/logo3.png" alt="Logo 3">
        </div>

        <div class="nav-links">
            <a href="resident_homepage.php">Home</a>
            <a href="resident_announcements.php">Community Announcements</a>
            <a href="resident_services.php">Barangay Services</a>
        </div>

        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= $userdetails['surname']; ?>, <?= $userdetails['firstname']; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="resident_profile.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="resident_changepass.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-lock me-2"></i>Change Password</a></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="content">
        <h1>Incident Report System</h1>
        <p style="font-size:18px;color:#333;">An organized system for managing community incidents efficiently and securely.</p>

        <div class="diagram">
            <div class="diagram-box">Incident Report System</div>
            <div class="diagram-box">Incident Documentation</div>
            <div class="diagram-box">Case Management</div>
            <div class="diagram-box">Blotter Integration</div>
            <div class="diagram-box">Evidence & Report Storage</div>
            <div class="diagram-box">Monitoring & Analytics</div>
            <div class="diagram-box">Automated Alert</div>
        </div>
    </div>

    <div class="footer">
        <p>© 2025 Bagong Barangay 8 | Incident Report System</p>
    </div>

</body>
</html>
