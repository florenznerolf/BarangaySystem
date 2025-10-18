<?php  
error_reporting(E_ALL ^ E_WARNING);
ini_set('display_errors', 0);
require('classes/resident.class.php');
$userdetails = $bmis->get_userdata();
$bmis->validate_admin();

// Handle Announcement Creation with Image Upload
if (isset($_POST['create_announce'])) {
    $event = $_POST['event'];
    $start_date = $_POST['start_date'];
    $addedby = $_POST['addedby'];

    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg','jpeg','png','gif');
        if (in_array(strtolower($fileType), $allowTypes)) {
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
        } else {
            $imageName = "";
        }
    }

    // Insert Announcement (with image)
    $bmis->create_announcement($event, $imageName, $start_date, $addedby);
}

$bmis->delete_announcement();
$view = $bmis->view_announcement();
$announcementcount = $bmis->count_announcement();

$dt = new DateTime("now", new DateTimeZone('Asia/Manila'));
$tm = new DateTime("now", new DateTimeZone('Asia/Manila'));
$cdate = $dt->format('Y/m/d');   
$ctime = $tm->format('H');
?>

<?php include('dashboard_sidebar_start.php'); ?>

<style>
.container { max-width: 1100px; }
.card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.card-header { font-weight: 600; font-size: 20px; }
.btn { border-radius: 10px; transition: all 0.3s ease; }
.btn:hover { transform: scale(1.05); }
textarea.form-control { border-radius: 10px; resize: none; }
.alert { border-radius: 20px; }
.announcement-image { max-width: 100%; height: auto; border-radius: 10px; margin-top: 10px; }
.announcement-card { background: linear-gradient(135deg, #e0f7fa, #f1f8e9); border-radius: 15px; padding: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
th { background-color: #17a2b8 !important; color: white; }
td { vertical-align: middle !important; }
</style>

<!-- Begin Page Content -->
<div class="container">
    <div class="row"> 
        <div class="col-md-12"> 
            <h1 class="mb-4 text-center text-primary"><i class="fas fa-bullhorn"></i> Event Announcement Page</h1>
        </div>
    </div>

    <hr>

    <div class="text-center mb-4">
        <form method="post">
            <button type="submit" name="send_notification" class="btn btn-warning btn-lg">
                <i class="fas fa-bell"></i> Notify Residents (Email)
            </button>
        </form>
    </div>

    <!-- ✅ EMAIL NOTIFICATION SECTION -->
    <?php
    if (isset($_POST['send_notification'])) {
        require __DIR__ . '/PHPMailer/src/Exception.php';
        require __DIR__ . '/PHPMailer/src/PHPMailer.php';
        require __DIR__ . '/PHPMailer/src/SMTP.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        // Fetch residents' emails
       $residents = $bmis->view_resident_with_email(); 

        // Get the latest announcement
        $latestAnnouncement = null;
        if (is_array($view) && count($view) > 0) {
            $latestAnnouncement = end($view);
        }

        if ($latestAnnouncement && $residents) {
            $subject = "Barangay Announcement Update";
            $messageBody = "📢 Barangay Announcement\n\n";
            $messageBody .= $latestAnnouncement['event'] . "\n\n";
            $messageBody .= "Posted by: " . $latestAnnouncement['addedby'] . "\n";
            $messageBody .= "Date: " . $latestAnnouncement['start_date'] . "\n\n";
            $messageBody .= "This message is automatically sent by your Barangay System.";

            foreach ($residents as $res) {
                $email = $res['email'] ?? '';
                if (!empty($email)) {
                    try {
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'florenzlicupdeonila@gmail.com';
                        $mail->Password = 'hewl mwan eqvp iblp'; // App password
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;

                        $mail->setFrom('florenzlicupdeonila@gmail.com', 'Barangay Announcement');
                        $mail->addAddress($email);
                        $mail->Subject = $subject;
                        $mail->Body = $messageBody;

                        $mail->send();
                        $mail->clearAddresses();
                    } catch (Exception $e) {
                        echo "<p style='color:red;text-align:center;'>⚠️ Could not send to $email: {$mail->ErrorInfo}</p>";
                    }
                }
            }
            echo '<div class="alert alert-success text-center" role="alert">✅ All registered residents have been notified via email!</div>';
        } else {
            echo '<div class="alert alert-danger text-center" role="alert">❌ No announcements or residents found.</div>';
        }
    }
    ?>
    <!-- ✅ END EMAIL NOTIFICATION SECTION -->

    <div class="row">
        <!-- Form Section -->
        <div class="col-md-6 mb-4">
            <div class="card border-0">
                <div class="card-header bg-primary text-white">Event Announcement Form</div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label><i class="fas fa-bullhorn"></i> Announcement Message</label>
                            <textarea name="event" class="form-control" rows="5" placeholder="Enter your announcement..."></textarea>
                        </div>

                        <input type="hidden" name="start_date" value="<?= $cdate ?>">
                        <input name="addedby" type="hidden" value="<?= $userdetails['surname']?>, <?= $userdetails['firstname']?>">

                        <div class="text-center mt-4">
                            <button type="submit" name="create_announce" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i> Submit Entry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Announcement Table -->
        <div class="col-md-6 mb-4">
            <div class="card border-0">
                <div class="card-header bg-info text-white">Current Announcement Posted</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered text-center">
                            <thead> 
                                <tr>
                                    <th>Actions</th>
                                    <th>Announcement</th>
                                    <th>Date</th>
                                    <th>Added By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (is_array($view)) { ?>
                                    <?php foreach ($view as $v) { ?>
                                        <tr>
                                            <td>
                                                <form action="" method="post">
                                                    <input type="hidden" name="id_announcement" value="<?= $v['id_announcement']; ?>">
                                                    <button class="btn btn-danger btn-sm" type="submit" name="delete_announcement">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td><?= htmlspecialchars($v['event']); ?></td>
                                            <td><?= htmlspecialchars($v['start_date']); ?></td>
                                            <td><?= htmlspecialchars($v['addedby']); ?></td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Display Announcement Output -->
    <div class="row">
        <div class="col">
            <div class="card border-0 mt-3">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-broadcast-tower"></i> Current Announcement Output
                </div>
                <div class="card-body text-center">
                    <?php if (is_array($view)) { ?>
                        <?php foreach ($view as $v) { ?>
                            <div class="announcement-card mb-4 p-3">
                                <h4 class="text-primary"><i class="fas fa-bullhorn"></i> <?= htmlspecialchars($v['event']); ?></h4>
                                <?php if (!empty($v['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($v['image']); ?>" class="announcement-image">
                                <?php endif; ?>
                                <p class="text-muted mb-0">
                                    Posted on <?= htmlspecialchars($v['start_date']); ?> by <strong><?= htmlspecialchars($v['addedby']); ?></strong>
                                </p>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
<script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
<script src="../BarangaySystem/bootstrap/js/bootstrap.bundle.js"></script>

<?php include('dashboard_sidebar_end.php'); ?>
