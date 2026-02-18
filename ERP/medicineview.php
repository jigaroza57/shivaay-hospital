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

            <div class="content">
                <div class="container mt-4">

                    <!-- Table Card -->
                    <div class="table-responsive shadow-sm rounded bg-white p-4">
                        <h4 class="mb-3">View All Medicine</h4>

                        <table class="table table-striped table-bordered table-hover datatable" id="medicineTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Type</th>
                                    <th>Medicine Name</th>
                                    <th>Doses</th>
                                    <th>DAYS</th>
                                    <th>Remarks English</th>
                                    <th>Remarks Gujarati</th>
                                    <th>Remarks Hindi</th>
                                    <th>Contains</th>
                                    <th class="text-center">Edit</th>
                                    <th class="text-center">Delete</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>001</td>
                                    <td>Tablet</td>
                                    <td>Paracetamol</td>
                                    <td>500mg</td>
                                    <td>5</td>
                                    <td>Use for fever</td>
                                    <td>તાવ માટે</td>
                                    <td>बुखार के लिये</td>
                                    <td>Acetaminophen</td>

                                    <td class="text-center">
                                        <button class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                            style="background:#fff8e1; color:#f9a825; width:38px; height:38px;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editDoctorModal"
                                            onclick="editMedicine('001','Tablet','Paracetamol','500mg','5','Use for fever','તાવ માટે','बुखार के लिये','Acetaminophen')">
                                            <i class="ti ti-pencil"></i>
                                        </button>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                            style="background:#ffebee; color:#d32f2f; width:38px; height:38px;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#delete_modal"
                                            onclick="deleteMedicine('001')">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </td>

                                </tr>

                                <!-- More rows here dynamically -->
                            </tbody>
                        </table>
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

    <!-- Edit Medicine Modal -->
    <div class="modal fade" id="editDoctorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Medicine</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="editMedicineForm">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">ID</label>
                                <input type="text" id="medId" class="form-control" readonly>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Type</label>
                                <input type="text" id="medType" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Name</label>
                                <input type="text" id="medName" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Doses</label>
                                <input type="text" id="medDoses" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Days</label>
                                <input type="number" id="medDays" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Contains</label>
                                <input type="text" id="medContains" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Remarks English</label>
                                <input type="text" id="remarkEn" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Remarks Gujarati</label>
                                <input type="text" id="remarkGu" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Remarks Hindi</label>
                                <input type="text" id="remarkHi" class="form-control">
                            </div>

                        </div>

                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" onclick="saveEditedMedicine()">Save Changes</button>
                </div>

            </div>
        </div>
    </div>



    <script>
        function editMedicine(id, type, name, doses, days, remarkEn, remarkGu, remarkHi, contains) {

            document.getElementById("medId").value = id;
            document.getElementById("medType").value = type;
            document.getElementById("medName").value = name;
            document.getElementById("medDoses").value = doses;
            document.getElementById("medDays").value = days;
            document.getElementById("remarkEn").value = remarkEn;
            document.getElementById("remarkGu").value = remarkGu;
            document.getElementById("remarkHi").value = remarkHi;
            document.getElementById("medContains").value = contains;

            // modal opens automatically because you used data-bs-toggle="modal"
        }
    </script>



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