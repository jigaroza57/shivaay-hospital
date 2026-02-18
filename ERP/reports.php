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

            <style>
                /* General container styling */
                .container {
                    background-color: #f9f9f9;
                }

                /* Cards and inputs */
                .shadow-sm {
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                }

                .rounded {
                    border-radius: 8px;
                }

                .btn-sm {
                    padding: 5px 15px;
                    border-radius: 20px;
                }

                /* Custom form controls */
                select.form-control-sm {
                    /* padding: 8px; */
                    border-radius: 4px;
                }

                /* Button hover effect */
                .btn-sm:hover {
                    background-color: #394f6b;
                    transition: background-color 0.3s ease;
                }

                /* Responsive alignment */
                @media (max-width: 768px) {
                    .d-flex {
                        flex-direction: column;
                    }

                    button,
                    select {
                        margin-top: 10px;
                    }
                }

                .stl_fnt {
                    color: black;
                    font-size: 24px;
                    letter-spacing: 2px;
                    opacity: 0.6;
                }

                label{
                    font-weight: bold;
                    margin-bottom: 3px;
                }
            </style>


            <div class="container mt-4 p-4 rounded shadow-sm" style="background-color: #f9f9f9;">

                <!-- 1. All Appointment List -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <h4 class="stl_fnt mb-3"><label>1. All Appointment List</label></h4>
                            <form method="post" action="report1.php" class="d-flex align-items-center flex-wrap" style="gap: 45px;">
                                <div class="d-flex flex-column">
                                    <label for="s_date">Start Date</label>
                                    <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 200px;">
                                </div>
                                <div>
                                    <h5 style="margin-top:40px;">To</h5>
                                </div>
                                <div class="d-flex flex-column">
                                    <label for="e_date">End Date</label>
                                    <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 200px;">
                                </div>
                                <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                            </form>
                        </div>
                    </div>

                    <!-- 2. Discharge Patient List -->
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <h4 class="stl_fnt mb-3"><label>2. Discharge Patient List</label></h4>
                            <form method="post" action="report2.php" class="d-flex align-items-center flex-wrap" style="gap: 45px;">
                                <div class="d-flex flex-column">
                                    <label for="s_date">Start Date</label>
                                    <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 200px;">
                                </div>
                                <div>
                                    <h5 style="margin-top:40px;">To</h5>
                                </div>
                                <div class="d-flex flex-column">
                                    <label for="e_date">End Date</label>
                                    <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 200px;">
                                </div>
                                <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- 3. Case Type -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <h4 class="stl_fnt mb-3"><label>3. Case Type</label></h4>
                            <form method="post" action="report3.php" class="d-flex align-items-center flex-wrap" style="gap: 25px;">
                                <div class="d-flex flex-column">
                                    <label for="case_type">Case Type</label>
                                    <select class="form-control form-control-sm" name="case_type" id="case_type" style="max-width: 150px;">
                                        <option value="New Case">New Case</option>
                                        <option value="Old Case">Old Case</option>
                                    </select>
                                </div>
                                <div class="d-flex flex-column">
                                    <label for="s_date">Start Date</label>
                                    <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" required style="max-width: 150px;">
                                </div>
                                <div>
                                    <h5 style="margin-top: 40px;">To</h5>
                                </div>
                                <div class="d-flex flex-column">
                                    <label for="e_date">End Date</label>
                                    <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" required style="max-width: 150px;">
                                </div>
                                <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                            </form>
                        </div>
                    </div>

                    <!-- 4. Doctor Wise Appointment -->
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <h4 class="stl_fnt mb-3"><label>4. Doctor Wise Appointment</label></h4>
                            <form action="report4.php" method="post" class="d-flex align-items-center flex-wrap" style="gap:15px;">
                                <div class="d-flex flex-column">
                                    <label>Dr. Name</label>
                                    <select class="form-control form-control-sm" name="dr_name" style="max-width: 150px;">
                                        <option>Dr. A</option>
                                        <option>Dr. B</option>
                                        <option>Dr. C</option>
                                        <option>Dr. D</option>
                                    </select>
                                </div>
                                <div class="d-flex flex-column">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control form-control-sm" name="s_date" required style="max-width: 150px;">
                                </div>
                                <div>
                                    <h5 style="margin-top:40px;">To</h5>
                                </div>
                                <div class="d-flex flex-column">
                                    <label>End Date</label>
                                    <input type="date" class="form-control form-control-sm" name="e_date" required style="max-width: 150px;">
                                </div>
                                <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- 5. Department Wise Appointment -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded shadow-sm">
                            <h4 class="stl_fnt mb-3"><label>5. Department Wise Appointment</label></h4>
                            <form action="report5.php" method="post" class="d-flex align-items-center flex-wrap" style="gap:25px;">
                                <div class="d-flex flex-column">
                                    <label>Department</label>
                                    <select class="form-control form-control-sm" name="department">
                                        <option>General</option>
                                        <option>Cardiology</option>
                                        <option>Neurology</option>
                                        <option>Orthopedic</option>
                                        <option>Dermatology</option>
                                    </select>
                                </div>
                                <div class="d-flex flex-column">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control form-control-sm" name="s_date" required style="max-width: 150px;">
                                </div>
                                <div>
                                    <h5 style="margin-top:40px;">To</h5>
                                </div>
                                <div class="d-flex flex-column">
                                    <label>End Date</label>
                                    <input type="date" class="form-control form-control-sm" name="e_date" required style="max-width: 150px;">
                                </div>
                                <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>



        </div>



    </div>


    <!-- Footer Start -->
    <?php include 'footer.php'; ?>
    <!-- Footer End -->
    <!-- ========================
			End Page Content
		========================= -->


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