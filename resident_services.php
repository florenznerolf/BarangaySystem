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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../BarangaySystem/customcss/pagestyle.css" rel="stylesheet" type="text/css">
    <link href="../BarangaySystem/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
    <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-image: url('icons/registerr.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Header bar */
        .header-bar {
            background-color: #d2691e;
            padding: 10px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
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

        /* Page title */
        .page-title {
            text-align: center;
            margin: 50px 0;
            font-size: 50px;
            font-weight: bold;
            color: white;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 10px;
            transition: transform 0.2s ease-in-out;
            margin-bottom: 15px;
            background: #fff;
        }
        .card:hover { transform: scale(1.05); }
        .card img {
            height: 120px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .card h4 { color: #333; font-weight: 600; }

        .top-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007bff;
            border-radius: 50%;
            padding: 15px;
            display: none;
            cursor: pointer;
        }
        .top-link svg { fill: white; }

        /* ========== RESPONSIVE DESIGN ADDED ========== */
        @media (max-width: 1200px) {
            .header-bar .nav-links {
                margin-left: 0;
            }
            .header-bar {
                flex-direction: column;
                text-align: center;
            }
            .header-bar .left-logos img {
                height: 60px;
            }
            .header-bar .dropdown {
                margin-top: 10px;
            }
        }

        @media (max-width: 992px) {
            .page-title {
                font-size: 36px;
            }
            .card img {
                height: 100px;
            }
            .card {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .header-bar {
                padding: 15px;
                flex-direction: column;
            }
            .header-bar .nav-links {
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            .header-bar .nav-links a {
                margin: 8px 0;
                font-size: 18px;
            }
            .page-title {
                font-size: 28px;
                margin: 30px 0;
            }
            .col-md-4 {
                width: 80%;
                margin: 0 auto 20px;
            }
        }

        @media (max-width: 576px) {
            .header-bar .left-logos img {
                height: 50px;
            }
            .header-bar .dropdown button {
                font-size: 14px;
                padding: 5px 10px;
            }
            .card img {
                height: 80px;
            }
            .page-title {
                font-size: 24px;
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

    <!-- Page Title -->
    <div class="page-title">Barangay Services</div>
    <br><br>

    <!-- Services Grid -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <a href="services_business.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/busper.png" alt="Business Permit">
                        <h4>Business Permit</h4>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="services_brgyid.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/brgyid.png" alt="Barangay ID">
                        <h4>Barangay ID</h4>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="services_certofindigency.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/indigency.png" alt="Certificate of Indigency">
                        <h4>Certificate of Indigency</h4>
                    </div>
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-4">
                <a href="services_certofres.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/residency.png" alt="Certificate of Residency">
                        <h4>Certificate of Residency</h4>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="services_brgyclearance.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/clearance.png" alt="Barangay Clearance">
                        <h4>Barangay Clearance</h4>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="services_blotter.php?id_resident=<?= $userdetails['id_resident'];?>">
                    <div class="card text-center">
                        <img src="../BarangaySystem/icons/ResidentHomepage/complain.png" alt="Peace and Order">
                        <h4>Incident Report</h4>
                    </div>
                </a>
            </div>
        </div>
    </div>  

    <!-- Back to Top Button -->
    <a href="#" class="top-link" id="js-top" title="Back to Top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 6"><path d="M12 6H0l6-6z"/></svg>
    </a>

    <script>
        const scrollToTopButton = document.getElementById('js-top');
        window.addEventListener("scroll", () => {
            scrollToTopButton.style.display = window.scrollY > 100 ? "block" : "none";
        });
        scrollToTopButton.onclick = function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>
