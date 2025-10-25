<?php
    error_reporting(E_ALL ^ E_WARNING);
    ini_set('display_errors', 0);
    require('classes/resident.class.php');

    $userdetails = $residentbmis->get_userdata();
    $residentbmis->validate_admin();

    $residents = $residentbmis->view_pending_residents();

    if (isset($_GET['approve'])) {
        $residentbmis->approve_resident($_GET['approve']);
        echo "<script>alert('Resident Approved!'); window.location='admn_staff_residentapproval.php';</script>";
    }

    if (isset($_GET['reject'])) {
        $residentbmis->reject_resident($_GET['reject']);
        echo "<script>alert('Resident Rejected and Removed!'); window.location='admn_staff_residentapproval.php';</script>";
    }
?>

<?php include('dashboard_sidebar_start.php'); ?>

<style>
    .input-icons i {
        position: absolute;
        color: #007bff;
    }

    .input-icons {
        width: 30%;
        margin-bottom: 10px;
        margin-left: 34%;
    }

    .icon {
        padding: 10px;
        min-width: 40px;
        text-align: center;
    }

    .form-control {
        text-align: center;
        border-radius: 30px;
    }

    .btn {
        border-radius: 30px;
        font-size: 17px;
    }

    h1 {
        font-weight: 600;
        color: #212529;
    }

    .table {
        background-color: #fff;
        border-radius: 15px;
        overflow: hidden;
        text-align: center;
    }

    .table th {
        background-color: #e0f3ff;
        color: #004085;
    }

    .btn-success, .btn-danger {
        border-radius: 20px;
        padding: 5px 12px;
    }

    .badge {
        font-size: 0.9rem;
        padding: 6px 10px;
        border-radius: 10px;
    }

    .no-data {
        color: gray;
        font-style: italic;
    }
</style>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row"> 
        <div class="col text-center"> 
            <h1>Resident Approvals</h1>
        </div>
    </div>

    <hr>
    <br><br>

    <div class="row">
        <div class="col">
            <form method="POST">
                <div class="input-icons">
                    <i class="fa fa-search icon"></i>
                    <input type="search" class="form-control" name="keyword" placeholder="Search resident..." required="">
                </div>
                <button class="btn btn-success" name="search_resident" style="width: 90px; margin-left:41.5%;">Search</button>
                <a href="admn_staff_residentapproval.php" class="btn btn-info" style="width: 90px;">Reload</a>
            </form>
            <br>
        </div>
    </div>

    <br>

    <div class="row"> 
        <div class="col-md-12"> 
            <table class="table table-bordered table-hover shadow-sm align-middle">
                <thead class="table-info">
                    <tr>
                        <th>Action</th>
                        <th>Resident ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Barangay</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($residents)) { ?>
                        <?php foreach($residents as $row) { ?>
                            <tr>
                                <td>
                                    <a href="?approve=<?php echo $row['id_resident_pending']; ?>" class="btn btn-success btn-sm">Approve</a>
                                    <a href="?reject=<?php echo $row['id_resident_pending']; ?>" class="btn btn-danger btn-sm">Reject</a>
                                </td>
                                <td><?php echo $row['id_resident_pending']; ?></td>
                                <td><?php echo $row['lname'].", ".$row['fname']." ".$row['mi']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['brgy']; ?></td>
                                <td><span class="badge bg-warning"><?php echo $row['approval_status']; ?></span></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="6" class="no-data">No pending residents found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- End of Main Content -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
<script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>

<?php include('dashboard_sidebar_end.php'); ?>
