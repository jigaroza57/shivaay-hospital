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
                body {
                    background: #eef2f7;
                    font-family: 'Segoe UI', sans-serif;
                }

                .page-title {
                    text-align: center;
                    font-size: 32px;
                    font-weight: 700;
                    margin-bottom: 30px;
                    color: #2c2c2c;
                }

                .section-title {
                    font-size: 26px;
                    font-weight: 700;
                    margin: 25px 0 20px;
                    color: #3d3d3d;
                    text-align: center;
                }

                /* 🔥 Modern Room Box */
                .room-box {
                    background: white;
                    padding: 30px 20px;
                    border-radius: 18px;
                    min-height: 150px;
                    border: none !important;

                    /* Professional Shadow */
                    box-shadow:
                        0 4px 15px rgba(0, 0, 0, 0.07),
                        0 2px 6px rgba(0, 0, 0, 0.05);

                    transition: 0.25s ease-in-out;
                    position: relative;
                }

                /* Hover Effect */
                .room-box:hover {
                    transform: translateY(-6px);
                    box-shadow:
                        0 8px 25px rgba(0, 0, 0, 0.12),
                        0 4px 12px rgba(0, 0, 0, 0.08);
                }

                .room-number {
                    font-size: 26px;
                    font-weight: 800;
                    color: #0d6efd;
                }

                .patient-name {
                    font-size: 15px;
                    font-weight: 600;
                    color: #444;
                    margin-top: 10px;
                    line-height: 20px;
                }

                .checkbox-pos {
                    position: absolute;
                    bottom: 12px;
                    right: 14px;
                    transform: scale(1.3);
                }
            </style>


            <div class="p-4 ">

                <div class="page-title">Edit Admit Patient</div>

                <!-- Form Section -->
                <div class="card shadow-sm p-4 mb-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Select ID</label>
                            <select class="form-select">
                                <option>Select Old Patient ID</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Dr Name</label>
                            <input type="text" class="form-control" placeholder="Doctor Name">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Patient Name</label>
                            <input type="text" class="form-control" placeholder="Patient Name">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select">
                                <option>General Room</option>
                                <option>I.C.U</option>
                                <option>N.I.C.U</option>
                                <option>Special Room</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Room No</label>
                            <input type="number" class="form-control" placeholder="Room No">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Room Price</label>
                            <input type="number" class="form-control" placeholder="Room Price">
                        </div>
                    </div>
                </div>

                <!-- General Room Section -->
                <div class="section-title">General Room</div>
                <div class="row g-3">
                    <!-- Example of an occupied room -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">1</div>
                            <div class="patient-name">DILIPBHAI MAKWANA</div>
                            <input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>

                    <!-- More rooms -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">2</div>
                            <div class="patient-name">DAXBHAI DABHI</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">3</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">4</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">5</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="room-box">
                            <div class="room-number">6</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>

                    <!-- Add more as needed -->
                </div>

                <!-- ICU -->
                <div class="section-title">I.C.U Room</div>
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">1</div>
                            <div class="patient-name">DILIPBHAI MAKWANA</div>
                            <input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">2</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">3</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                </div>

                <!-- NICU -->
                <div class="section-title">N.I.C.U Room</div>
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">1</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">2</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="room-box">
                            <div class="room-number">3</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                </div>

                <!-- Special Room -->
                <div class="section-title">Special Room</div>
                <div class="row g-3">
                    <!-- 8 Rooms -->
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">1</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">2</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">3</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">4</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">5</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">6</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">7</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="room-box">
                            <div class="room-number">8</div><input type="checkbox" class="checkbox-pos">
                        </div>
                    </div>
                </div>

                <!-- Date & Time -->
                <div class="card shadow-sm p-4 mt-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" value="2025-12-10">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Time</label>
                            <input type="time" class="form-control" value="13:40">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </div>

            </div>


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