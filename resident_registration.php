<?php 
    require('classes/resident.class.php');
    $residentbmis->create_resident();
?>

<!DOCTYPE html>
<html> 
    <head> 
        <title>Barangay Management System</title>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-modal/2.2.6/js/bootstrap-modalmanager.min.js" integrity="sha512-/HL24m2nmyI2+ccX+dSHphAHqLw60Oj5sK8jf59VWtFWZi9vx7jzoxbZmcBeeTeCUc7z1mTs3LfyXGuBU32t+w==" crossorigin="anonymous"></script>
        <!-- responsive tags for screen compatibility -->
        <meta name="viewport" content="width=device-width, initial-scale=1 shrink-to-fit=no">
        <!-- bootstrap css --> 
        <link href="../BarangaySystem/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css"> 
        <!-- fontawesome icons -->
        <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
    </head>

    <style>
        body {
        background-image: url('icons/registerr.jpg'); /* Replace with your image URL */
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        }
        .field-icon {
        margin-left: 93%;
        position: absolute;
        z-index: 2;
        }

        .mtop {
            margin-top: 10px;
        }

        .mbottom {
            margin-bottom: 3em;
        }

        .container-fluid {
            margin-top: 3em;
        }

        .navbar {
            border-bottom: 0px solid #fff;
        }

        .card-body {
            padding: 3em;
        }

        .col-sm-6 {
            margin-bottom: 1em;
        }

        .form-group {
            margin-bottom: 1.5em;
        }

        .btn {
            margin-top: 1.5em;
        }
    </style>
    
    <body>

        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="text-center"  >Registration Form</h1>
                    <br>
                </div>
            </div>

            <div class="row">
                <div class="col-sm"></div>

                <div class="col-sm-8">
                    <div class="card mbottom">
                        <div class="card-body">
                            <form method="post" enctype='multipart/form-data' class="was-validated">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Last Name</label>
                                        <input type="text" class="form-control" name="lname" placeholder="Enter Last Name" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                    
                                    <div class="form-group col-md-4">
                                        <label>First Name</label>
                                        <input type="text" class="form-control" name="fname" placeholder="Enter First Name" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Middle Name</label>
                                        <input type="text" class="form-control" name="mi" placeholder="Enter Middle Name" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Contact Number</label>
                                        <input type="tel" class="form-control" name="contact" maxlength="11" pattern="[0-9]{11}" placeholder="Enter Contact Number" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                    
                                    <div class="form-group col-md-4">
                                        <label>Password</label>
                                        <input type="password" class="form-control" id="password-field" name="password" placeholder="Enter Password" required>
                                        <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>House No</label>
                                        <input type="text" class="form-control" name="houseno" placeholder="Enter House No." required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Street</label>
                                        <input type="text" class="form-control" name="street" placeholder="Enter Street" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Barangay</label>
                                        <input type="text" class="form-control" name="brgy" placeholder="Enter Barangay" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Municipality</label>
                                        <input type="text" class="form-control" name="municipal" placeholder="Enter Municipality" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Birth Date</label>
                                        <input type="date" class="form-control" name="bdate" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Birth Place</label>
                                        <input type="text" class="form-control" name="bplace" placeholder="Enter Birth Place" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Nationality</label>
                                        <input type="text" class="form-control" name="nationality" placeholder="Enter Nationality" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Status</label>
                                        <select class="form-control" name="status" required>
                                            <option value="">Choose your Status</option>
                                            <option value="Single">Single</option>
                                            <option value="Married">Married</option>
                                            <option value="Widowed">Widowed</option>
                                            <option value="Divorced">Divorced</option>
                                        </select>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Age</label>
                                        <input type="number" class="form-control" name="age" placeholder="Enter Age" required>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Sex</label>
                                        <select class="form-control" name="sex" required>
                                            <option value="">Choose your Sex</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Are you a registered voter?</label>
                                        <select class="form-control" name="voter" required>
                                            <option value="">...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label>Are you head of the family?</label>
                                        <select class="form-control" name="family_role" required>
                                            <option value="">...</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                        <div class="valid-feedback">Valid.</div>
                                        <div class="invalid-feedback">Please fill out this field.</div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Upload of Any Proof That You Live In Barangay 8 (Image or PDF)</label>
                                    <input type="file" class="form-control" name="residency_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <div class="valid-feedback">Valid.</div>
                                    <div class="invalid-feedback">Please upload proof of resident in Barangay.</div>
                                </div>

                                <br>
                                <input type="hidden" name="role" value="resident">
                                <a style="width: 130px; margin-left:35%;" class="btn btn-danger" href="index.php">Back to Login</a>
                                <button style="width: 130px;" class="btn btn-success" type="submit" name="add_resident">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-sm"></div>
            </div>
        </div>

        <footer id="footer" class="bg-primary text-white d-flex-column text-center">
        </footer>

        <script>
            $(".toggle-password").click(function() {
                $(this).toggleClass("fa-eye fa-eye-slash");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });
        </script>

        <script src="../BarangaySystem/bootstrap/js/bootstrap.bundle.js" type="text/javascript"></script>
    </body>
</html>
