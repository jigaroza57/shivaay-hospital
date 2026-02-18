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
                        <h6 class="fw-bold mb-0 d-flex align-items-center"><a href="appointments.php" class=""><i class="ti ti-chevron-left me-1 fs-14"></i>Appointment</a></h6>
                    </div>
                </div>
                <!-- End Page Header -->

                <div class="card">
                    <div class="card-header">
                        <h5 class="fw-bold m-0"> Edit OPD Receipt </h5>
                    </div> <!-- end card-header -->

                    <div class="card-body">
                        <form action="#">

                            <!-- start row -->
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label mb-1 text-dark fs-14 fw-medium">Patient Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="Bernardo James">
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-lg-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label mb-1 text-dark fs-14 fw-medium">Email <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" value="bernando@example.com">
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                              

                               
                                <div class="col-lg-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label mb-1 text-dark fs-14 fw-medium">Invoice Date <span class="text-danger">*</span></label>
                                        <div class="input-icon-end position-relative">
                                            <input type="text" class="form-control datetimepicker" placeholder="20/Jan/2025">
                                            <span class="input-icon-addon">
                                                <i class="ti ti-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-lg-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label mb-1 text-dark fs-14 fw-medium">Due Date <span class="text-danger">*</span></label>
                                        <div class="input-icon-end position-relative">
                                            <input type="text" class="form-control datetimepicker" placeholder="20/Feb/2025">
                                            <span class="input-icon-addon">
                                                <i class="ti ti-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div> <!-- end col -->

                              
                                                 

                                <div class="col-lg-12 col-md-12">

                                    <div class="mb-3">
                                        <table class="table invoice-table border">
                                            <thead>
                                                <tr>
                                                    <th>Item</th>
                                                    <th>Description</th>
                                                    <th>Unit Cost</th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                    <th></th>
                                                </tr>
                                            </thead>

                                            <tbody class="invoices-list">
                                                <tr class="invoices-list-item">
                                                    <td><input type="text" class="form-control" value="Full Body Checkup"></td>
                                                    <td><input type="text" class="form-control" value="Complete health screening covering all major systems"></td>
                                                    <td><input type="number" class="form-control" value="155"></td>
                                                    <td><input type="number" class="form-control" value="1"></td>
                                                    <td><input type="text" class="form-control" readonly value="$150"></td>
                                                    <td><button class="btn remove-invoices btn-sm border shadow-sm p-2 d-flex align-items-center justify-content-center rounded fs-14"> <i class="ti ti-trash"></i> </button></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="btn add-invoices border-0 text-dark d-felx align-items-center fs-14"> <i class="ti ti-circle-plus text-primary me-1"></i> Add New</a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div> <!-- end col -->

                                <div class="col-lg-8 col-md-8"></div> <!-- end col -->

                               
                                <div class="col-lg-12 col-md-12">
                                    <div class="mb-0">
                                        <label class="form-label mb-1 text-dark fs-14 fw-medium">Other Information <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <textarea rows="4" class="form-control "></textarea>
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            </div>
                            <!-- end row -->
                        </form>
                    </div> <!-- end card-body -->
                    <div class="card-footer">
                        <div class="d-flex gap-2 align-items-center justify-content-end mb-0">
                            <a href="javascript:void(0);" class="btn btn-md btn-light text-dark fs-13 fw-medium rounded"> Cancel </a>
                            <a href="javascript:void(0);" class="btn btn-md btn-primary fs-13 fw-medium rounded"> Complete Appointment </a>
                        </div>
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