<?php
    error_reporting(E_ALL ^ E_WARNING);
    include('classes/staff.class.php');
    include('classes/resident.class.php');

    $userdetails = $bmis->get_userdata();
    $bmis->validate_admin();

    $rescount = $residentbmis->count_resident();
    $rescountm = $residentbmis->count_male_resident();
    $rescountf = $residentbmis->count_female_resident();
    $rescountfh = $residentbmis->count_head_resident();
    $rescountfm = $residentbmis->count_member_resident();
    $rescountvoter = $residentbmis->count_voters();
    $rescountsenior = $residentbmis->count_resident_senior();

    $staffcount = $staffbmis->count_staff();
    $staffcountm = $staffbmis->count_mstaff();
    $staffcountf = $staffbmis->count_fstaff();
?>

<style>
.card-upper-space { margin-top: 35px; }
.card-row-gap { margin-top: 3em; }

.chart-container .card {
    border-radius: 10px;
    overflow: hidden;
}
.chart-container .card-header {
    font-weight: bold;  
    font-size: 16px;
    color: white;
}
.bg-primary { background-color: #007bff !important; }
.bg-danger { background-color: #dc3545 !important; }
.bg-success { background-color: #28a745 !important; }

.chart-status-box {
    padding: 1.5rem;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    font-size: 1.3rem;
}

.bg-warning { background-color: #f6c23e !important; }
.bg-info { background-color: #36b9cc !important; }
</style>

<?php include('dashboard_sidebar_start.php'); ?>

<div class="container-fluid">
    <!-- RESIDENT DATA -->
    <div class="row">
        <div class="col-md-4">
            <h4>Barangay Residents Data</h4>
            <br>
            <div class="card border-left-primary shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Barangay Residents</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescount ?></div>
                            <br><a href="admn_table_totalres.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-user-friends fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4"><br>
            <div class="card border-left-primary shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Household Count</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescountfh ?></div>
                            <br><a href="admn_table_totalhouse.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-home fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4"><br>
            <div class="card border-left-primary shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Registered Voters</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescountvoter ?></div>
                            <br><a href="admn_table_voters.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-user-tie fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MALE/FEMALE/SENIOR -->
    <div class="row">
        <div class="col-md-4">
            <div class="card border-left-primary shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Male Residents</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescountm ?></div>
                            <br><a href="admn_table_maleres.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-male fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-primary shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Female Residents</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescountf ?></div>
                            <br><a href="admn_table_femaleres.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-female fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-primary shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Senior Residents</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $rescountsenior ?></div>
                            <br><a href="admn_table_senior.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-blind fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- STAFF DATA -->
    <br><hr><br>
    <div class="row">
        <div class="col-md-4">
            <h4>Barangay Staff Data</h4><br>
            <div class="card border-left-info shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Barangay Staffs</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $staffcount ?></div>
                            <br><a href="admn_table_totalstaff.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-user-friends fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4"><br>
            <div class="card border-left-info shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Barangay Male Staff</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $staffcountm ?></div>
                            <br><a href="admn_table_malestaff.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-male fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4"><br>
            <div class="card border-left-info shadow card-upper-space">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Barangay Female Staffs</div>
                            <div class="h5 mb-0 font-weight-bold text-dark"><?= $staffcountf ?></div>
                            <br><a href="admn_table_femalestaff.php">View Records</a>
                        </div>
                        <div class="col-auto"><i class="fas fa-female fa-2x text-dark"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>      
        <br><br>
           <br><br>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Chart 1: Residents vs Households
    new Chart(document.getElementById('resHouseChart'), {
        type: 'line',
        data: {
            labels: ['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            datasets: [
                {
                    label: 'Residents',
                    data: [25, 30, 45, 40, 35, 48, 55],
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Households',
                    data: [12, 16, 20, 18, 24, 22, 28],
                    borderColor: '#20c997',
                    backgroundColor: 'rgba(32, 201, 151, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        }
    });

    // Chart 2: Incident Reports
    new Chart(document.getElementById('incidentChart'), {
        type: 'bar',
        data: {
            labels: ['Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            datasets: [{
                label: 'Incidents',
                data: [9, 7, 11, 5, 8, 6, 10],
                backgroundColor: 'rgba(255, 99, 132, 0.6)'
            }]
        }
    });
</script>
<!-- Include Bootstrap and FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include('dashboard_sidebar_end.php'); ?>
