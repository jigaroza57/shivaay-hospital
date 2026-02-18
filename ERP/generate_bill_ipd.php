<!DOCTYPE html>
<html lang="en">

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


    <link rel="shortcut icon" href="../img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background: #eef2f7;
            font-family: 'Inter', sans-serif;
        }

        .layout-wrapper {
            background: white;
            max-width: 1100px;
            margin: 40px auto;
            padding: 35px 45px;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.10);
        }

        .main-title {
            font-size: 40px;
            font-weight: 700;
            color: #23374d;
            margin-bottom: 30px;
            text-align: center;
        }

        .field-label {
            font-weight: 600;
            color: #23374d;
            margin-bottom: 6px;
            font-size: 15px;
        }

        .input-field,
        .select-field {
            height: 44px;
            border-radius: 10px;
            border: 1px solid #d4dce7;
            padding-left: 14px;
            font-size: 15px;
            transition: 0.2s;
            width: 100%;
        }

        .input-field:focus,
        .select-field:focus {
            border-color: #4a6fa1;
            box-shadow: 0 0 6px rgba(74, 111, 161, 0.2);
            outline: none;
        }

        .styled-section {
            margin-top: 35px;
            border-radius: 16px;
            border: 1px solid #e1e6ef;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        }

        .section-box {
            padding: 25px;
        }

        .field-row {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            align-items: center;
        }

        .action-btn-main {
            background: linear-gradient(to right, #4a6fa1, #34527c);
            border: none;
            color: white;
            font-size: 18px;
            padding: 12px 30px;
            border-radius: 10px;
            margin-top: 20px;
            float: right;
            transition: 0.3s;
        }

        .action-btn-main:hover {
            background: linear-gradient(to right, #3a5a85, #2c4568);
            transform: translateY(-2px);
        }

        .btn-add,
        .btn-remove {
            padding: 8px 14px;
            font-size: 15px;
            border-radius: 8px;
            border: none;
        }

        .btn-add {
            background-color: #23374d;
            color: white;
        }

        .btn-remove {
            background-color: #e84848;
            color: white;
        }

        .btn-add:hover {
            background-color: #409943;
        }

        .btn-remove:hover {
            background-color: #d73737;
        }

        .section-heading {
            font-size: 22px;
            font-weight: 700;
            color: #23374d;
            margin-bottom: 15px;
        }

        .flex-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .flex-grid>div {
            flex: 1;
            min-width: 250px;
        }
    </style>
</head>

<body>

    <div class="main-wrapper">


        <?php include 'nav.php'; ?>

        <div class="page-wrapper">
            <div class="layout-wrapper">
                <h2 class="main-title">Discharge Bill</h2>

                <form>
                    <div class="flex-grid">
                        <div>
                            <label class="field-label">Patient ID</label>
                            <input type="text" class="input-field" readonly value="P001">
                        </div>

                        <div>
                            <label class="field-label">Patient Name</label>
                            <input type="text" class="input-field" readonly value="John Doe">
                        </div>

                        <div>
                            <label class="field-label">Bill No.</label>
                            <input type="text" class="input-field" readonly value="BILL-1001">
                        </div>

                        <div>
                            <label class="field-label">Bed Charge</label>
                            <input type="text" class="input-field" readonly value="1500">
                        </div>

                        <div>
                            <label class="field-label">Discharge Date</label>
                            <input type="date" class="input-field" value="2025-01-01">
                        </div>
                    </div>

                    <div class="styled-section">
                        <div class="section-box">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <h4 class="section-heading">Extra Charges</h4>
                                <button type="button" class="btn-add add-custom mb-4">+ Custom Charge</button>
                            </div>

                            <div id="chargeList">
                                <div class="field-row">
                                    <select class="select-field" name="charge-name[0]">
                                        <option>Doctor Fees</option>
                                        <option>Procedure Charge</option>
                                        <option>O2 Charge</option>
                                        <option>RBS Charge</option>
                                        <option>ECG Charge</option>
                                        <option>Monitor Charge</option>
                                        <option>Ventilator Charge</option>
                                        <option>Nebulizer Charge</option>
                                        <option>Nursing Staff</option>
                                        <option>Doctor Charge</option>
                                        <option>Dressing Charge</option>
                                    </select>

                                    <input type="number" class="input-field" name="charge-price[0]" placeholder="Enter Charge Price">

                                    <button type="button" class="btn-add add-more">+</button>
                                </div>
                            </div>

                            <div id="customRow"></div>
                        </div>
                    </div>

                    <button type="submit" class="action-btn-main">Save</button>
                </form>

                <br><br>
            </div>
        </div>

        <script>
            $(document).ready(function() {
                let index = 1;

                $(document).on('click', '.add-more', function() {
                    $('#chargeList').append(`
                    <div class="field-row">
                        <select class="select-field" name="charge-name[${index}]">
                            <option>Doctor Fees</option>
                            <option>Procedure Charge</option>
                            <option>O2 Charge</option>
                            <option>RBS Charge</option>
                            <option>ECG Charge</option>
                            <option>Monitor Charge</option>
                            <option>Ventilator Charge</option>
                            <option>Nebulizer Charge</option>
                            <option>Nursing Staff</option>
                            <option>Doctor Charge</option>
                            <option>Dressing Charge</option>
                        </select>

                        <input type="number" class="input-field" name="charge-price[${index}]" placeholder="Enter Charge Price">

                        <button type="button" class="btn-remove remove-row">X</button>
                    </div>
                `);
                    index++;
                });

                $('.add-custom').click(function() {
                    $('#customRow').append(`
                    <div class="field-row">
                        <input type="text" class="input-field" name="charge-name[${index}]" placeholder="Custom Charge Name">
                        <input type="number" class="input-field" name="charge-price[${index}]" placeholder="Enter Charge Price">
                        <button type="button" class="btn-remove remove-custom">X</button>
                    </div>
                `);
                    index++;
                });

                $(document).on('click', '.remove-row', function() {
                    $(this).closest('.field-row').remove();
                });

                $(document).on('click', '.remove-custom', function() {
                    $(this).closest('.field-row').remove();
                });
            });
        </script>

    </div>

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