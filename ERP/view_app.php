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
                .content {
                    padding: 20px;
                }

                .card {
                    border-radius: 12px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
                    border: none;
                }

                .card-body {
                    padding: 25px;
                }

                .row {
                    margin-bottom: 18px !important;
                }

                label {
                    font-weight: 600;
                    margin-bottom: 6px;
                    display: block;
                }

                .form-section-heading {
                    font-size: 16px;
                    font-weight: 700;
                    color: #4e89ff;
                    border-bottom: 2px solid #e0e0e0;
                    padding-bottom: 5px;
                    margin-bottom: 20px;
                    margin-top: 10px;
                }

                .form-control-sm {
                    padding: 10px;
                    border-radius: 8px;
                    border: 1px solid #d9e2ec;
                    background: #fff;
                    font-size: 14px;
                }

                .form-control-sm:focus {
                    border-color: #4e89ff;
                    box-shadow: 0 0 4px rgba(78, 137, 255, 0.4);
                }

                .btn-primary,
                .btn-success {
                    padding: 10px 20px;
                    border-radius: 8px;
                    font-size: 14px;
                }

                .btn-primary {
                    background: #4e89ff;
                    border: none;
                }

                .btn-success {
                    background: #22c55e;
                    border: none;
                }

                .card-footer {
                    background: #f9fafb;
                    padding: 15px 20px;
                    border-radius: 0 0 12px 12px;
                }
            </style>

            <div class="content">
                <div class="card">
                    <div class="card-body">
                        <form action="update_app.php" method="post" id="appointmentForm">

                            <div class="form-section-heading">Hospital & Doctor Details</div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Doctor Name:</label>
                                    <input type="text" name="doctor_name" class="form-control form-control-sm" value="Dr. [Name] - MD Pediatric Specialist" readonly>
                                </div>
                                <div class="col-md-4">
                                    <label>Visit Date:</label>
                                    <input type="date" name="visit_date" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label>Visit Time:</label>
                                    <input type="time" name="visit_time" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label>Visit Type:</label>
                                    <select name="visit_type" class="form-control form-control-sm">
                                        <option>New Patient</option>
                                        <option>Follow-up</option>
                                        <option>Vaccination</option>
                                        <option>Neonatal Check-up</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Appointment Status:</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option>PENDING</option>
                                        <option>CONFIRMED</option>
                                        <option>ARRIVED</option>
                                        <option>SEEN</option>
                                        <option>CANCELLED</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Referred By:</label>
                                    <input type="text" name="referred_by" class="form-control form-control-sm" placeholder="Self / Doctor Name">
                                </div>
                            </div>

                            <div class="form-section-heading">Patient (Child) Details</div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Child Name:</label>
                                    <input type="text" name="child_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Date of Birth:</label>
                                    <input type="date" name="dob" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Age:</label>
                                    <input type="text" name="age" class="form-control form-control-sm" placeholder="e.g. 2 Years 6 Months">
                                </div>
                                <div class="col-md-3">
                                    <label>Gender:</label>
                                    <select name="gender" class="form-control form-control-sm">
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-section-heading">Parent / Guardian Contact Details</div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Father's Name:</label>
                                    <input type="text" name="father_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Mother's Name:</label>
                                    <input type="text" name="mother_name" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Mobile Number:</label>
                                    <input type="text" name="mobile" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>City / Village:</label>
                                    <input type="text" name="city" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Full Address:</label>
                                    <input type="text" name="address" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="form-section-heading">Basic Examination & Complaints</div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Weight (kg):</label>
                                    <input type="text" name="weight" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Temperature:</label>
                                    <input type="text" name="temperature" class="form-control form-control-sm" placeholder="°F / °C">
                                </div>
                                <div class="col-md-3">
                                    <label>SPO2 (%):</label>
                                    <input type="text" name="spo2" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Chief Complaint:</label>
                                    <input type="text" name="complaint" class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label>Symptoms / Medical History:</label>
                                    <textarea name="history" class="form-control form-control-sm" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Diagnosis:</label>
                                    <textarea name="diagnosis" class="form-control form-control-sm" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="form-section-heading">Treatment & Follow-up</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Medicines:</label>
                                    <textarea name="medicines" class="form-control form-control-sm" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label>Advice / Notes:</label>
                                    <textarea name="advice" class="form-control form-control-sm" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <label>Next Review After (Days):</label>
                                    <input type="number" name="review_days" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Next Visit Date:</label>
                                    <input type="date" name="next_visit" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Consultation Fees:</label>
                                    <input type="text" name="fees" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label>Paid Amount:</label>
                                    <input type="text" name="paid" class="form-control form-control-sm">
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" onclick="document.getElementById('appointmentForm').submit();">Update / Save</button>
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

    <script>
        // -------------------------
        // GENERIC DROPDOWN FUNCTION
        // -------------------------
        function initDropdown(id) {
            const box = document.querySelector(id);
            const input = box.querySelector("input");
            const list = box.querySelector(".dropdown-list");

            input.addEventListener("click", () => {
                list.style.display = list.style.display === "block" ? "none" : "block";
            });

            list.querySelectorAll("li").forEach(li => {
                li.addEventListener("click", () => {
                    input.value = li.textContent;
                    list.style.display = "none";
                });
            });

            // click outside close
            document.addEventListener("click", function(e) {
                if (!box.contains(e.target)) {
                    list.style.display = "none";
                }
            });
        }

        // Initialize dropdowns
        initDropdown("#dd_dr");
        initDropdown("#dd_language");


        // -----------------------------------
        // LMP + EDD + WEEKS CALCULATOR
        // -----------------------------------
        function calculateLMP() {
            const oldDateInput = document.getElementById("oldDate").value;

            if (!oldDateInput) {
                alert("Please select L.M.P date");
                return;
            }

            const oldDate = new Date(oldDateInput);
            const today = new Date();

            // Weeks difference
            const diff = today - oldDate;
            const weeks = Math.floor(diff / (7 * 24 * 60 * 60 * 1000));
            const days = Math.floor((diff % (7 * 24 * 60 * 60 * 1000)) / (24 * 60 * 60 * 1000));

            document.getElementById("weeksFromCurrentDate").value =
                `${weeks} weeks ${days} days`;

            // EDD calculation (280 days)
            const lmpAdd = new Date(oldDate);
            lmpAdd.setDate(lmpAdd.getDate() + 280);

            const formatted = lmpAdd.toISOString().split("T")[0];
            document.getElementById("lmpDate").value = formatted;
        }
    </script>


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