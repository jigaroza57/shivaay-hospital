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


    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs5.min.css" rel="stylesheet" />

    <style>
        label{
            font-weight: bold !important;
        }
    </style>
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
                .page-title {
                    background: #3a4f7a;
                    color: #fff;
                    padding: 12px 20px;
                    font-size: 22px;
                    border-radius: 10px;
                    margin-bottom: 25px;
                    text-align: center;
                    letter-spacing: .5px;
                }

                .section-box {
                    background: #fff;
                    padding: 20px;
                    border-radius: 12px;
                    margin-bottom: 25px;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                    border-left: 6px solid #3a4f7a;
                }

                label {
                    font-weight: 600;
                    margin-bottom: 6px;
                    color: #333;
                }
            </style>

            <div class="page-title">Edit Discharge Summary Form</div>

            <div class="container-fluid">

                <!-- Patient Information -->
                <div class="section-box">
                    <h5 class="mb-3">Patient Information</h5>
                    <div class="row g-3">
                        <div class="col-md-3"><label>Select ID</label><input type="text" class="form-control"></div>
                        <div class="col-md-3"><label>Doctor Name</label><input type="text" class="form-control"></div>
                        <div class="col-md-3"><label>Patient Name</label><input type="text" class="form-control"></div>
                        <div class="col-md-3"><label>Age</label><input type="number" class="form-control"></div>

                        <div class="col-md-3"><label>Admitted Date</label><input type="date" class="form-control"></div>
                        <div class="col-md-3"><label>Admitted Time</label><input type="time" class="form-control"></div>
                        <div class="col-md-3"><label>Discharge Date</label><input type="date" class="form-control"></div>
                        <div class="col-md-3"><label>Discharge Time</label><input type="time" class="form-control"></div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-lg-6">
                        <!-- Dynamic Summernote Fields -->
                        <div class="section-box">
                            <label>Provisional Diagnosis At Time Of Admission:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Clinical History & Examination:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>


                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>History Of Alcohlism Tobacco OR Substance If Any:</label>
                            <textarea class="summernote"></textarea>
                        </div>
                    </div>

                    <div class="col-lg-6">


                        <div class="section-box">
                            <label>Course During Hospital Stay:</label>
                            <textarea class="summernote"></textarea>
                        </div>
                    </div>

                    <div class="col-lg-6">


                        <div class="section-box">
                            <label>Treatment Given:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Condition On Discharge:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Diet Advice:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Final Diagnosis:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Significant Past Medical / Surgical / Family History:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Investigation-Rodiology-Blood-Biochamical:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Opration / Procedure:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Treatment On Discharge:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Advice On Discharge:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="section-box">
                            <label>Treating DR:</label>
                            <textarea class="summernote"></textarea>
                        </div>

                    </div>



                </div>


                <!-- Bootstrap 5 -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

                <!-- jQuery (Required for Summernote) -->
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                <!-- Summernote -->
                <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

                <script>
                    $(document).ready(function() {
                        $('.summernote').summernote({
                            placeholder: 'Type Description Here',
                            height: 200,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['font', ['strikethrough', 'superscript', 'subscript']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']],
                                ['insert', ['link', 'picture', 'video']],
                                ['view', ['fullscreen', 'codeview', 'help']]
                            ]
                        });
                    });
                </script>


                <!-- <div class="row">
                    <div class="col-md-12">
                        <label for="description" class="form-label">Product Description</label>
                        <textarea id="description" name="description" class="form-control" required></textarea>
                    </div>
                </div><br> -->


                <!-- <div class="section-box"><label>Final Diagnosis</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Clinical History & Examination</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Significant Past Medical / Surgical / Family History</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>History Of Alcoholism / Tobacco / Substance</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Investigation - Radiology / Blood / Biochemical</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Course During Hospital Stay</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Operation / Procedure</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Treatment Given</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Treatment On Discharge</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Condition On Discharge</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Advice On Discharge</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Diet Advice</label><textarea class="summernote"></textarea></div>
                <div class="section-box"><label>Treating Doctor</label><textarea class="summernote"></textarea></div> -->

                <!-- Follow-up Section -->
                <div class="section-box">
                    <h5 class="mb-3">Follow-Up</h5>
                    <div class="row g-3">
                        <div class="col-md-3"><label>Next Visit (Days)</label><input type="number" class="form-control"></div>
                        <div class="col-md-3"><label>OR Date</label><input type="date" class="form-control"></div>
                        <div class="col-md-3"><label>Follow-Up Time</label><input type="time" class="form-control"></div>
                    </div>
                </div>


                <div class="text-center mb-5">
                    <button class="btn btn-primary px-5 py-2">Save</button>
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
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#description').summernote({
                placeholder: 'Type Description Here',
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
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