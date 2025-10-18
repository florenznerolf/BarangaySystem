<?php 
error_reporting(E_ALL ^ E_WARNING);
if(!isset($_SESSION)) { 
    $showdate = date("Y-m-d"); 
    date_default_timezone_set('Asia/Manila'); 
    $showtime = date("h:i:a"); 
    $_SESSION['storedate'] = $showdate; 
    $_SESSION['storetime'] = $showdate; 
    session_start(); 
} 
require('classes/main.class.php'); 
$bmis->login(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BARANGAY INFORMATION AND SERVICE MANAGEMENT SYSTEM</title>
    <link href="../BarangaySystem/css/index.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
    <script src="../BarangaySystem/customjs/main.js" type="text/javascript"></script>

    <style>
        body {
            background-color: #00405B !important;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: Arial, sans-serif;
        }

        /* ✅ Responsive full background image */
        .full-bg-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* keeps aspect ratio */
            object-position: center; /* centers image */
            z-index: -1;
        }

        .main-heading h3 {
            font-size: 2rem;
            color: black;
            font-weight: bold;
        }

        .main-heading p1 {
            color: black;
            font-size: 1.2rem;
        }

        .move-right {
            margin-left: 30%;
            margin-top: 120px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 20px;
        }

        .input-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .icon {
            padding: 10px;
            background: #00405B;
            color: white;
            border-radius: 5px;
            min-width: 50px;
            text-align: center;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            outline: none;
            border: 2px solid #cccccc;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .input-field:focus {
            border-color: #00405B;
        }

        .btn {
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
            width: 100%;
            background-color: #00405B;
            border-radius: 5px;
            transition: opacity 0.3s ease-in-out;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .custom-control-label {
            font-size: 1rem;
        }

        .registration-section p1 {
            font-size: 1rem;
            font-weight: bold;
            color: #00405B;
        }

        /* ✅ RESPONSIVE DESIGN */
        @media (max-width: 1200px) {
            .move-right {
                margin-left: 20%;
                margin-top: 100px;
            }
        }

        @media (max-width: 992px) {
            .move-right {
                margin-left: 10%;
                margin-top: 80px;
            }

            .main-heading h3 {
                font-size: 1.8rem;
            }

            .main-heading p1 {
                font-size: 1rem;
            }
        }

        @media (max-width: 768px) {
            .move-right {
                margin-left: 0;
                margin-top: 60px;
                padding: 0 15px;
            }

            .main-heading {
                text-align: center;
                margin-top: 30px;
            }

            .main-heading h3 {
                font-size: 1.5rem;
            }

            .main-heading p1 {
                font-size: 0.95rem;
            }

            .card-body {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .main-heading h3 {
                font-size: 1.3rem;
            }

            .main-heading p1 {
                font-size: 0.9rem;
            }

            .card {
                width: 100%;
                margin: 0 auto;
            }

            .registration-section p1 {
                font-size: 0.9rem;
            }

            .btn {
                padding: 10px 15px;
            }

            .icon {
                min-width: 40px;
                font-size: 14px;
            }

            /* ✅ Make background behave like cover on very small screens */
            .full-bg-img {
                object-fit: cover;
                width: 100%;
                height: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- ✅ Background now fully responsive -->
    <img src="background.jpg" alt="Background Image" class="full-bg-img" />

    <section class="main-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm"></div>
                <div class="col-sm main-heading text-center">
                    <h3>BARANGAY INFORMATION AND SERVICE MANAGEMENT SYSTEM</h3>
                    <p1>Designed for accessibility, now available in your Barangay 8.</p1>
                </div>
                <div class="col-sm"></div>
            </div>

            <div class="row">
                <div class="col-sm"></div>
                <div class="col-sm move-right">
                    <div class="card">
                        <div class="card-body">
                            <form method="post">
                                <label for="email">Email</label>
                                <div class="input-container">
                                    <i class="fa fa-envelope icon bg-success"></i>
                                    <input class="input-field" type="email" placeholder="Enter Email" name="email" id="email" required>
                                </div>

                                <label for="password">Password</label>
                                <div class="input-container">
                                    <i class="fa fa-key icon bg-success"></i>
                                    <input class="input-field" type="password" placeholder="Enter Password" id="myInput" name="password" required>
                                </div>
                                <br>

                                <div class="custom-control custom-switch">
                                    <input type="checkbox" onclick="myFunction()" class="custom-control-input bg-success" id="switch1">
                                    <label class="custom-control-label" for="switch1">Show Password</label>
                                </div>
                                <br>

                                <button class="btn bg-success" type="submit" name="login">Log-in</button>
                            </form>

                            <hr>
                            <div class="registration-section">
                                <p1>Haven't registered yet?</p1>
                                <br><br>
                                <button class="btn bg-success" onclick="trying();">Create Account</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm"></div>
            </div>
        </div>
    </section>

    <script>
        function myFunction() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        function trying() {
            window.location.href = "resident_registration.php";
        }
    </script>
</body>
</html>
