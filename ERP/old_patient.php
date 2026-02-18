<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/edit-invoices.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:13:52 GMT -->

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Shivaay Children Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="shortcut icon" href="../img/favicon.png">

    <!-- Apple Icon -->
    <link rel="apple-touch-icon" href="assets/img/apple-icon.png">

    <!-- Theme Config Js -->
    <!-- <script src="assets/js/theme-script.js" type="78ff537d77ac69c6d451173d-text/javascript"></script> -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="assets/plugins/simplebar/simplebar.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css" id="app-style">

</head>

<body>

    <!-- Begin Wrapper -->
    <div class="main-wrapper">

        <?php include 'nav.php'; ?>

        <!-- ========================
			Start Page Content
		========================= -->

        <div class="page-wrapper">

            <!-- Start Content -->
            <div class="content">

                <!-- Start Page Header -->
                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-3">
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-0 d-flex align-items-center"><a href="javascript:void(0);" class=""><i class="ti ti-chevron-left me-1 fs-14"></i>Old Case</a></h6>
                    </div>
                </div>
                <!-- End Page Header -->

                <div class="card">


                    <div class="card-body">
                        <form action="addpatient.php" method="post" class="mt-4">

                            <div class="row">

                                <!-- OLD PATIENT ID -->
                                <div class="col-lg-2 col-md-2">
                                    <label class="form-label mt">S. No.</label>
                                    <select id="sno" name="no" class="form-control form-control-sm">
                                        <option value="">Select OLD Patient ID</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                    </select>
                                </div>

                                <!-- DEPARTMENT -->
                                <div class="col-lg-2 col-md-2">
                                    <label class="form-label mt">Choose Department :</label>
                                    <select class="form-control form-control-sm" id="dept_name" name="dept_name">
                                        <option value="">Select Department</option>
                                        <option value="General">General</option>
                                        <option value="Gynaecology">Gynaecology</option>
                                        <option value="ENT">ENT</option>
                                        <option value="Dental">Dental</option>
                                    </select>
                                </div>

                                <!-- DOCTOR NAME -->
                                <div class="col-lg-2 col-md-2">
                                    <label class="form-label mt">Dr. Name :</label>
                                    <input type="text" class="form-control form-control-sm" id="dept_drname" name="dept_drname">
                                </div>

                                <!-- DATE -->
                                <div class="col-lg-3 col-md-3">
                                    <label class="form-label mt">Select Date :</label>
                                    <input type="date" name="date" class="form-control form-control-sm">
                                </div>

                                <!-- TIME -->
                                <div class="col-lg-3 col-md-3">
                                    <label class="form-label mt">Select Time :</label>
                                    <input type="time" name="time" class="form-control form-control-sm">
                                </div>
                            </div>


                            <!-- PATIENT DETAILS -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label">Patient Name :</label>
                                    <input type="text" name="pname" required class="form-control form-control-sm">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Husband / Father Name :</label>
                                    <input type="text" name="lname" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-2">
                                    <label>D.O.B :</label>
                                    <input type="date" class="form-control form-control-sm" name="dob">
                                </div>

                                <div class="col-md-2">
                                    <label>Age :</label>
                                    <input type="text" class="form-control form-control-sm" name="age">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Gender :</label>
                                    <select name="gender" class="form-control form-control-sm">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>

                            <!-- CONTACT DETAILS -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label">Whatsapp No :</label>
                                    <input type="text" name="wno" maxlength="10" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Other No :</label>
                                    <input type="text" name="ono" maxlength="10" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Height (cm) :</label>
                                    <input type="text" name="height" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Weight (kg) :</label>
                                    <input type="text" name="weight" class="form-control form-control-sm">
                                </div>
                            </div>

                            <!-- VITALS -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label">Temperature :</label>
                                    <input type="text" name="temp" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Pulse :</label>
                                    <input type="text" name="pulse" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">RR :</label>
                                    <input type="text" name="rr" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">BP :</label>
                                    <input type="text" name="bp" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">SPO2 :</label>
                                    <input type="text" name="spo2" class="form-control form-control-sm">
                                </div>
                            </div>

                            <!-- EXTRA INFO -->
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <label class="form-label">Refering Dr :</label>
                                    <input type="text" name="ref_dr" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Case Type :</label>
                                    <select name="case_type" class="form-control form-control-sm">
                                        <option value="New Case">New Case</option>
                                        <option value="Old Case">Old Case</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Fees :</label>
                                    <input type="number" name="fees" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Status :</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="ARRIVED">ARRIVED</option>
                                        <option value="BOOKED">BOOKED</option>
                                        <option value="SEEN">SEEN</option>
                                        <option value="CANCELLED">CANCELLED</option>
                                    </select>
                                </div>
                            </div>

                            <!-- ADDRESS -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <label class="form-label">Full Address :</label>
                                    <textarea class="form-control" name="address" rows="2"></textarea>
                                </div>
                            </div>

                            <br>

                            <!-- SUBMIT BUTTON -->
                            <div class="row">
                                <center>
                                    <button
                                        style="width: 290px; background-color:#546E93; color:white; border: solid #bb9042; font-size:15px"
                                        type="submit" name="submit" class="btn btn-primary btn-sm">
                                        <b>Add Patient / Appointment</b>
                                    </button>
                                </center>
                            </div>

                        </form>

                    </div> <!-- end card-body -->
                  
                </div> <!-- end card -->

            </div>
            <!-- End Content -->

            <!-- Footer Start -->
          <?php include 'footer.php'; ?>
            <!-- Footer End -->

        </div>

        <!-- ========================
			End Page Content
		========================= -->

    </div>
    <!-- End Wrapper -->


    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Simplebar JS -->
    <script src="assets/plugins/simplebar/simplebar.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="assets/plugins/select2/js/select2.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script src="assets/js/moment.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>
    <script src="assets/plugins/daterangepicker/daterangepicker.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="assets/js/jquery.dataTables.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <!-- Main JS -->
    <script src="assets/js/script.js" type="78ff537d77ac69c6d451173d-text/javascript"></script>

    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="78ff537d77ac69c6d451173d-|49" defer></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/edit-invoices.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:13:52 GMT -->

</html>