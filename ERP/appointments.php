<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/appointments.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:10:25 GMT -->

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Shivaay Children Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="shortcut icon" href="../img/favicon.png">

    <!-- Theme Config Js -->
    <!-- <script src="assets/js/theme-script.js" type="4fdaa36b82e18e72ce9b0c70-text/javascript"></script> -->

    <!-- Font Awosome Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="assets/plugins/simplebar/simplebar.min.css">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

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

                <!-- ========================= -->
                <!--   PAGE HEADER             -->
                <!-- ========================= -->
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                    <!-- <h4 class="fw-semibold mb-0">Appointment</h4> -->

                    <div class="d-flex align-items-center gap-2 " >

                        <!-- Export Dropdown -->
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="btn btn-md bg-white border rounded"
                                data-bs-toggle="dropdown">
                                Export <i class="ti ti-chevron-down ms-2"></i>
                            </a>
                            <ul class="dropdown-menu p-2">
                                <li><a class="dropdown-item" href="#">Download as PDF</a></li>
                                <li><a class="dropdown-item" href="#">Download as Excel</a></li>
                            </ul>
                        </div>

                        <!-- List / Calendar Buttons -->
                        <div class="bg-white border shadow-sm rounded px-1 d-flex align-items-center">
                            <a href="appointments.php" class="bg-light rounded p-1 d-flex align-items-center justify-content-center">
                                <i class="ti ti-list fs-14 text-body"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ========================= -->
                <!--   TABS HEADER             -->
                <!-- ========================= -->
                <ul class="nav nav-tabs nav-fill fancy-tabs mb-4">
                    <li class="nav-item">
                        <button class="nav-link active" style="font-weight: bold;" data-bs-toggle="tab" data-bs-target="#pending">
                            <i class="ti ti-clock text-warning me-1" style="font-size: 20px; justify-content: center;"></i> Pending Appointments
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" style="font-weight: bold;" data-bs-toggle="tab" data-bs-target="#completed">
                            <i class="ti ti-check text-success me-1" style="font-size: 20px; justify-content: center;"></i> Completed Appointments
                        </button>
                    </li>
                </ul>

                <!-- ========================= -->
                <!--   SEARCH & DATE FILTER    -->
                <!-- ========================= -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                    <h5 class="fw-semibold mb-0">Appointments</h5>

                    <div class="d-flex align-items-center gap-3">

                        <!-- Search Box -->
                        <div class="input-group rounded shadow-sm" style="width:260px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="ti ti-search"></i>
                            </span>
                            <input type="text" id="globalSearch" class="form-control border-start-0" placeholder="Search appointments...">
                        </div>

                        <!-- Date Range Picker -->
                        <div id="reportrange"
                            class="reportrange-picker d-flex align-items-center px-3 py-2 rounded shadow-sm"
                            style="border:1px solid #ddd; cursor:pointer; background:#fff;">
                            <i class="ti ti-calendar text-primary fs-5 me-2"></i>
                            <span class="fw-semibold">16 Apr 25 - 16 Apr 25</span>
                        </div>

                    </div>
                </div>

                <!-- ========================= -->
                <!--   TAB CONTENT             -->
                <!-- ========================= -->
                <div class="tab-content">

                    <!-- ========================= -->
                    <!--   PENDING TABLE           -->
                    <!-- ========================= -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">

                        <div class="table-responsive shadow-sm rounded bg-white p-2">
                            <table class="table datatable table-nowrap" id="pendingTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Case Type</th>
                                        <th>Patient Name</th>
                                        <th>Doctor Name</th>
                                        <th>Mo. No.</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>OPD Receipt</th>
                                        <th>Print</th>
                                        <th>View</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <!-- Your existing row unchanged -->
                                    <tr>
                                        <td>001</td>
                                        <td>New</td>
                                        <td><span class="fw-semibold text-dark">Alberto Ripley</span></td>
                                        <td>Dr. Mick Thompson</td>
                                        <td>+1 56556 54565</td>
                                        <td>09:30 AM</td>
                                        <td><span class="badge badge-soft-warning text-warning">Pending</span></td>

                                        <td style="display:flex; gap:6px;">
                                            <a href="invoices-details.php" class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                                style="background:#e3f2fd; color:#0d6efd; width:38px; height:38px;">
                                                <i class="ti ti-printer"></i>
                                            </a>
                                            <a href="edit-invoices.php" class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                                style="background:#fff8e1; color:#f9a825; width:38px; height:38px;">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                        </td>

                                        <td>
                                            <a href="prescription.php" target="_blank" class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                                style="background:#e3f2fd; color:#0d6efd; width:38px; height:38px;">
                                                <i class="ti ti-printer"></i>
                                            </a>
                                        </td>

                                        <td>
                                            <a href="view_app.php" class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                                style="background:#e8f5e9; color:#2e7d32; width:38px; height:38px;">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>

                                        <td>
                                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                                style="background:#ffebee; color:#d32f2f; width:38px; height:38px;">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <!-- ========================= -->
                    <!--   COMPLETED TABLE         -->
                    <!-- ========================= -->
                    <div class="tab-pane fade" id="completed" role="tabpanel">

                        <div class="table-responsive shadow-sm rounded bg-white p-2">
                            <table class="table datatable table-nowrap" id="completedTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Case Type</th>
                                        <th>Patient Name</th>
                                        <th>Doctor Name</th>
                                        <th>Mo. No.</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th>OPD Receipt</th>
                                        <th>Print</th>
                                        <th>View</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <!-- Your existing row unchanged -->
                                    <tr>
                                        <td>002</td>
                                        <td>Old</td>
                                        <td><span class="fw-semibold text-dark">John Carter</span></td>
                                        <td>Dr. Mick Thompson</td>
                                        <td>+1 25466 89574</td>
                                        <td>11:00 AM</td>
                                        <td><span class="badge badge-soft-info text-info">Completed</span></td>
                                        <td style="display:flex; gap:6px;">
                                            <a href="invoices-details.php" class="btn btn-sm rounded-circle"
                                                style="background:#e3f2fd; color:#0d6efd; width:38px; height:38px;">
                                                <i class="ti ti-printer"></i>
                                            </a>
                                            <a href="edit-invoices.php" class="btn btn-sm rounded-circle"
                                                style="background:#fff8e1; color:#f9a825; width:38px; height:38px;">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="prescription.php" target="_blank" class="btn btn-sm rounded-circle"
                                                style="background:#e3f2fd; color:#0d6efd; width:38px; height:38px;">
                                                <i class="ti ti-printer"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="view_app.php" class="btn btn-sm rounded-circle"
                                                style="background:#e8f5e9; color:#2e7d32; width:38px; height:38px;">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                                class="btn btn-sm rounded-circle"
                                                style="background:#ffebee; color:#d32f2f; width:38px; height:38px;">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Additional Styling -->
            <style>
                .input-group-text i {
                    font-size: 25px;
                    color: green;
                }

                #reportrange:hover {
                    border-color: #0d6efd;
                    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.2);
                }

                #globalSearch:focus {
                    border-color: #0d6efd;
                    box-shadow: none;
                }

                #pendingTable_filter,
                #completedTable_filter {
                    display: none;
                }
            </style>

            <!-- Global Search Script -->
            <script>
                document.getElementById("globalSearch").addEventListener("keyup", function() {
                    let value = this.value.toLowerCase();
                    ["pendingTable", "completedTable"].forEach(id => {
                        document.querySelectorAll(`#${id} tbody tr`).forEach(row => {
                            row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
                        });
                    });
                });
            </script>


            <!-- Footer Start -->
          <?php include 'footer.php'; ?>
            <!-- Footer End -->

        </div>

        <!-- ========================
			End Page Content
		========================= -->

    </div>
    <!-- End Wrapper -->



    <!-- Start View Details -->
    <div class="offcanvas offcanvas-offset offcanvas-end" tabindex="-1" id="view_details">
        <div class="offcanvas-header d-block pb-0 px-0">
            <div class="border-bottom d-flex align-items-center justify-content-between pb-3 px-3">
                <h5 class="offcanvas-title fs-18 fw-bold">Appointment Details <span class="badge badge-soft-primary border pt-1 px-2 border-primary fw-medium ms-2">#AP544658</span></h5>
                <button type="button" class="btn-close custom-btn-close opacity-100" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
        </div>
        <div class="offcanvas-body pt-0 px-0">
            <h6 class="bg-light py-2 px-3 fw-bold"> When & Where </h6>
            <div class="px-3 my-4">
                <div class="bg-light p-3 mb-3 border rounded-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <a href="javascript:void(0);" class="avatar avatar-md me-2">
                            <img src="assets/img/doctors/doctor-03.jpg" alt="product" class="rounded-circle">
                        </a>
                        <a href="javascript:void(0);" class="text-dark fw-semibold">Dr. Emily Carter <span class="text-body fs-13 fw-normal d-block">Pediatrician </span> </a>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="javascript:void(0);" class="btn btn-outline-white bg-white fs-14 d-inline-flex border rounded-2 p-1 me-1">
                            <i class="ti ti-brand-hipchat"></i>
                        </a>
                        <a href="javascript:void(0);" class="btn btn-outline-white bg-white shadow-sm fs-14 d-inline-flex border rounded-2 p-1 me-1">
                            <i class="ti ti-video"></i>
                        </a>
                    </div>
                </div>
                <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between"> Appointment On <span class="text-body fw-normal"> Saturday, 25 Apr 2025 </span> </p>
                <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between"> Time <span class="text-body fw-normal"> 09:00 AM - 11:00 AM </span> </p>
                <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between"> Location <span class="text-body fw-normal">Newyork , USA </span> </p>
                <p class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between"> Appointment Type <span class="text-body fw-normal"> Online Consultation </span> </p>
                <div class="text-dark mb-3 fw-semibold d-flex align-items-center justify-content-between"> Patient Details
                    <div class="text-body fw-normal d-flex align-items-center">
                        <div class="avatar avatar-xs flex-shrink-0">
                            <img src="assets/img/users/avatar-2.jpg" alt="" class="rounded-circle me-1 flex-shrink-0">
                        </div>
                        James Adrian
                    </div>
                </div>
            </div>
            <h6 class="bg-light py-2 px-3 text-dark fw-bold"> Appointment Details </h6>
            <div class="px-3 my-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        Telehealth
                        <label class="d-flex align-items-center form-switch ps-1">
                            <input class="form-check-input m-0 me-2" type="checkbox" checked>
                        </label>
                    </div>
                    <div> <a href="appointment-consultations.html" class="btn-primary btn btn-sm rounded d-flex align-items-center"> <i class="ti ti-video me-1"></i> Start </a></div>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6">
                        <p class="text-dark"> Status </p>
                    </div>

                    <div class="col-lg-6 col-md-6">
                        <div class="mb-3">
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle form-control rounded d-flex align-items-center justify-content-between border" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="true">
                                    Pending
                                </a>
                                <div class="dropdown-menu shadow-lg w-100 dropdown-info">
                                    <div class="mb-3">
                                        <div class="input-icon-start position-relative">
                                            <span class="input-icon-addon fs-12">
                                                <i class="ti ti-search"></i>
                                            </span>
                                            <input type="text" class="form-control form-control-sm" placeholder="Select">
                                        </div>
                                    </div>
                                    <ul class="mb-0 list-style-none">
                                        <li>
                                            <label class="dropdown-item px-2 d-flex align-items-center text-dark">
                                                <input class="form-check-input m-0 me-2" type="checkbox">
                                                Checked Out
                                            </label>
                                        </li>
                                        <li>
                                            <label class="dropdown-item px-2 d-flex align-items-center text-dark">
                                                <input class="form-check-input m-0 me-2" type="checkbox" checked>
                                                Checked In
                                            </label>
                                        </li>
                                        <li>
                                            <label class="dropdown-item px-2 d-flex align-items-center text-dark">
                                                <input class="form-check-input m-0 me-2" type="checkbox">
                                                Cancelled
                                            </label>
                                        </li>
                                        <li>
                                            <label class="dropdown-item px-2 d-flex align-items-center text-dark">
                                                <input class="form-check-input m-0 me-2" type="checkbox">
                                                Scheduled
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- End Add New Appointment-->

    <!-- Start Delete Modal  -->
    <!-- Start Delete Modal  -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center position-relative">
                    <img src="assets/img/bg/delete-modal-bg-01.png" alt="" class="img-fluid position-absolute top-0 start-0 z-0">
                    <img src="assets/img/bg/delete-modal-bg-02.png" alt="" class="img-fluid position-absolute bottom-0 end-0 z-0">
                    <div class="mb-3 position-relative z-1">
                        <span class="avatar avatar-lg bg-danger text-white"><i class="ti ti-trash fs-24"></i></span>
                    </div>
                    <h5 class="fw-bold mb-1 position-relative z-1">Delete Confirmation</h5>
                    <p class="mb-3 position-relative z-1">Are you sure want to delete?</p>
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btn btn-light position-relative z-1 me-3" data-bs-dismiss="modal">Cancel</a>
                        <a href="#" class="btn btn-danger position-relative z-1" data-bs-dismiss="modal">Yes, Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Delete Modal  -->

    <!-- End Delete Modal  -->

    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Simplebar JS -->
    <script src="assets/plugins/simplebar/simplebar.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Select2 JS -->
    <script src="assets/plugins/select2/js/select2.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Daterangepikcer JS -->
    <script src="assets/js/moment.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>
    <script src="assets/plugins/daterangepicker/daterangepicker.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Rangeslider JS -->
    <script src="assets/plugins/ion-rangeslider/js/ion.rangeSlider.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>
    <script src="assets/plugins/ion-rangeslider/js/custom-rangeslider.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>
    <script src="assets/plugins/ion-rangeslider/js/ion.rangeSlider.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Datatable JS -->
    <script src="assets/js/jquery.dataTables.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <!-- Main JS -->
    <script src="assets/js/script.js" type="fc46b31f0a280e6f6aadf700-text/javascript"></script>

    <script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="fc46b31f0a280e6f6aadf700-|49" defer></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>




<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/appointments.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:10:25 GMT -->

</html>