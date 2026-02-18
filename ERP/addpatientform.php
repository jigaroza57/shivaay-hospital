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
                        <h6 class="fw-bold mb-0 d-flex align-items-center"><a href="javascript:void(0);" class=""><i class="ti ti-chevron-left me-1 fs-14"></i>New Case</a></h6>
                    </div>
                </div>
                <!-- End Page Header -->

                <div class="card">
                    <div class="card-body">
                        <form>

                            <div class="row">

                                <div class="col-md-2">
                                    <label class="form-label">S. No.</label>
                                    <input type="text" class="form-control" readonly>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Choose Department</label>
                                    <select class="form-control">
                                        <option>Select Department</option>
                                        <option>General Pediatrics</option>
                                        <option>Neonatology (NICU)</option>
                                        <option>Pediatric Intensive Care (PICU)</option>
                                        <option>Pediatric Surgery</option>
                                        <option>Pediatric Orthopedics</option>
                                        <option>Pediatric Neurology</option>
                                        <option>Pediatric Cardiology</option>
                                        <option>Pediatric Gastroenterology</option>
                                        <option>Pediatric Nephrology</option>
                                        <option>Pediatric Endocrinology</option>
                                        <option>Pediatric Pulmonology</option>
                                        <option>Pediatric Dermatology</option>
                                        <option>Pediatric Hematology</option>
                                        <option>Pediatric Oncology</option>
                                        <option>Pediatric Immunology</option>
                                        <option>Pediatric Infectious Diseases</option>
                                        <option>Child Development Clinic</option>
                                        <option>Child Psychology / Behavioral Clinic</option>
                                        <option>Vaccination / Immunization Clinic</option>
                                        <option>Newborn Follow-up Clinic</option>
                                        <option>Growth & Nutrition Clinic</option>
                                        <option>Radiology / Imaging</option>
                                        <option>Pathology / Laboratory</option>
                                        <option>Physiotherapy</option>
                                        <option>Emergency / Casualty</option>
                                    </select>


                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Dr. Name</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Select Date</label>
                                    <input type="date" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Select Time</label>
                                    <input type="time" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Patient Name</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">Husband / Father Name</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">D.O.B</label>
                                    <input type="date" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">Age</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Gender</label><br>
                                    <input type="radio" name="gender"> Male
                                    <input type="radio" name="gender" checked> Female
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Whatsapp No</label>
                                    <input type="text" class="form-control" maxlength="10">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Other No</label>
                                    <input type="text" class="form-control" maxlength="10">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Height (cm)</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Temperature</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Pulse</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">RR</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">BP</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-2 mt-3">
                                    <label class="form-label">SPO2</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Refering Dr</label>
                                    <input type="text" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Case Type</label>
                                    <select class="form-control">
                                        <option>New Case</option>
                                        <option>Old Case</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Fees</label>
                                    <input type="number" class="form-control">
                                </div>

                                <div class="col-md-3 mt-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-control">
                                        <option>ARRIVED</option>
                                        <option>BOOKED</option>
                                        <option>SEEN</option>
                                        <option>CANCELLED</option>
                                    </select>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <label class="form-label">Full Address</label>
                                    <textarea class="form-control" rows="2"></textarea>
                                </div>

                            </div>

                        </form>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-light">Cancel</button>
                            <button class="btn btn-primary">Add Patient / Appointment</button>
                        </div>
                    </div>
                </div>


            </div>
            <!-- End Content -->

            <!-- Footer Start -->

            <!-- Footer End -->

        </div>


        <!-- ========================
			End Page Content
		========================= -->

    </div>
    <!-- End Wrapper -->

    <?php include 'footer.php'; ?>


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