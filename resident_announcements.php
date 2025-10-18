<?php 
error_reporting(E_ALL ^ E_WARNING);
include('classes/resident.class.php');
$userdetails = $bmis->get_userdata();

$dt = new DateTime("now", new DateTimeZone('Asia/Manila'));
$tm = new DateTime("now", new DateTimeZone('Asia/Manila'));
$cdate = $dt->format('Y/m/d');
$ctime = $tm->format('H');
?>

<!DOCTYPE html> 
<html>
<head> 
    <title>WEB-BASED BARANGAY INFORMATION AND SERVICE MANAGEMENT SYSTEM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../BarangaySystem/customcss/pagestyle.css" rel="stylesheet" type="text/css">
    <link href="../BarangaySystem/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
    <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-image: url('icons/registerr.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-bar {
            background-color: #d2691e;
            padding: 10px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-bar .left-logos img {
            height: 80px;
            margin-right: 8px;
        }
        .header-bar .nav-links {
            flex-grow: 1;
            text-align: center;
            margin-left: 485px;
        }
        .header-bar .nav-links a {
            color: white;
            margin: 0 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 20px;
        }
        .header-bar .nav-links a:hover {
            text-decoration: underline;
        }
        .header-bar .dropdown button {
            background-color: #28a745;
            color: #fff;
            font-weight: bold;
        }
        .announcement-section {
            width: 85%;
            margin: 5% auto;
            text-align: center;
        }
        .announcement-main {
            background: linear-gradient(135deg, #28a745, #218838);
            color: #fff;
            border-radius: 20px;
            padding: 40px 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
            margin-bottom: 50px;
            transition: transform 0.3s ease;
        }
        .announcement-main:hover {
            transform: translateY(-5px);
        }
        .announcement-main h3 {
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        .announcement-main p {
            font-size: 1.5rem;
            margin-top: 10px;
        }
        .recent-header {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        .announcement-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }
        .announcement-card {
            background: #f4f8f4;
            color: #1f3b1f;
            border-radius: 15px;
            padding: 20px 25px;
            width: 300px;
            text-align: left;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .announcement-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }
        .announcement-card h5 {
            font-weight: 700;
            font-size: 1.2rem;
            color: #198754;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .announcement-card p {
            margin-top: 5px;
            font-size: 1rem;
            color: #444;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .announcement-image {
            width: 100%;
            border-radius: 10px;
            margin-top: 10px;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .announcement-card {
                width: 90%;
            }
        }
    </style>
</head>
<body>

   <!-- Header Bar -->
    <div class="header-bar">
        <div class="left-logos d-flex align-items-center">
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
            <button class="btn btn-success dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <?= $userdetails['surname']; ?>, <?= $userdetails['firstname']; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="resident_profile.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="resident_changepass.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-lock me-2"></i>Change Password</a></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Announcements -->
    <div class="announcement-section">
        <?php 
        $view = $bmis->view_announcement();
        if($view > 0 && is_array($view)) { 
            $latest = $view[0];
        ?>
        <div class="announcement-main">
            <h3>❗📢 ANNOUNCEMENT!</h3>
            <hr style="border-top: 1px solid rgba(255,255,255,0.4); width: 80%; margin: 10px auto;">
            <p><?= htmlspecialchars($latest['event']); ?></p>

            <?php if (!empty($latest['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($latest['image']); ?>" alt="Announcement Image" class="announcement-image">
            <?php endif; ?>
        </div>

        <div class="recent-header">
            <i class="fas fa-clock"></i> Recent Announcements
        </div>

        <div class="announcement-list">
            <?php 
            foreach($view as $key => $ann) {
                if($key == 0) continue;
            ?>
            <div class="announcement-card">
                <h5><i class="fas fa-bullhorn"></i> <?= htmlspecialchars($ann['event']); ?></h5>
                <p><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($ann['date_created'] ?? 'No date'); ?></p>
                <?php if (!empty($ann['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($ann['image']); ?>" alt="Announcement Image" class="announcement-image">
                <?php endif; ?>
            </div>
            <?php } ?>
        </div>
        <?php } else { ?>
            <div class="announcement-main">
                <h3>📢 ANNOUNCEMENT!</h3>
                <p>No announcements at the moment.</p>
            </div>
        <?php } ?>
    </div>

    <br><br><br><br><br><br><br><br><br><br>

    <!-- Feedback and Suggestions Section -->
    <div class="feedback-section" style="width:85%;margin:50px auto;background:#fff;border-radius:20px;padding:30px;box-shadow:0 5px 15px rgba(0,0,0,0.2);">
        <h2 style="text-align:center;color:#198754;margin-bottom:20px;">
            💬 Feedback & Suggestions
        </h2>
        <form method="POST" style="display:flex;flex-direction:column;gap:15px;">
            <input type="text" name="fullname" placeholder="Your Name" required 
                style="padding:12px;border:1px solid #ccc;border-radius:8px;font-size:16px;">
            <input type="email" name="email" placeholder="Your Email" required 
                style="padding:12px;border:1px solid #ccc;border-radius:8px;font-size:16px;">
            <textarea name="message" placeholder="Write your feedback or suggestion here..." required 
                rows="5" style="padding:12px;border:1px solid #ccc;border-radius:8px;font-size:16px;resize:none;"></textarea>
            <button type="submit" name="send_feedback" 
                style="background:#198754;color:#fff;font-weight:bold;padding:12px;border:none;border-radius:8px;font-size:18px;cursor:pointer;">
                Send Feedback
            </button>
        </form>

        <?php
        if(isset($_POST['send_feedback'])){
            $fullname = htmlspecialchars($_POST['fullname']);
            $email = htmlspecialchars($_POST['email']);
            $message = htmlspecialchars($_POST['message']);

            // Import PHPMailer classes safely
            require __DIR__ . '/PHPMailer/src/Exception.php';
            require __DIR__ . '/PHPMailer/src/PHPMailer.php';
            require __DIR__ . '/PHPMailer/src/SMTP.php';


    
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'florenzlicupdeonila@gmail.com'; // replace with your Gmail
                $mail->Password   = 'hewl mwan eqvp iblp';   // Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;
    
                $mail->setFrom($email, $fullname);
                $mail->addAddress('florenzlicupdeonila@gmail.com'); // recipient Gmail
                $mail->Subject = "New Feedback from Barangay Website";
                $mail->Body    = "Name: $fullname\nEmail: $email\n\nMessage:\n$message";
    
                if($mail->send()){
                    echo "<p style='color:green;text-align:center;margin-top:15px;'>✅ Thank you! Your feedback has been sent successfully.</p>";
                } else {
                    echo "<p style='color:red;text-align:center;margin-top:15px;'>❌ Sorry, something went wrong. Please try again later.</p>";
                }
    
            } catch (\PHPMailer\PHPMailer\Exception $e) {
                echo "<p style='color:red;text-align:center;margin-top:15px;'>❌ Message could not be sent. Error: {$e->getMessage()}</p>";
            }
        }
        ?>
    </div>

</body>
</html>
