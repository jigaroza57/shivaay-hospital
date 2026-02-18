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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
            color: var(--text-primary);
            min-height: 100vh;
        }



        /* Patient Header */
        .patient-header {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .patient-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .patient-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.3);
        }

        .patient-details h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .patient-meta {
            display: flex;
            gap: 1.5rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .meta-badge {
            background: var(--light-bg);
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-weight: 500;
        }

        /* Action Tabs */
        .action-tabs {
            background: white;
            margin: 0 2rem 2rem 2rem;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .tab-list {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }

        .tab-item {
            background: var(--light-bg);
            border: 2px solid transparent;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            min-width: 120px;
            text-align: center;
        }

        .tab-item:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
        }

        .tab-item.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--secondary-color);
        }

        .tab-item i {
            font-size: 1.5rem;
        }

        .tab-item span {
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Main Content Area */
        .content-wrapper {
            margin: 0 2rem 2rem 2rem;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        /* Vitals Section */
        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .vital-item {
            background: var(--light-bg);
            padding: 1.2rem;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .vital-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .vital-label {
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .vital-value {
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .vital-input {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.5rem;
            width: 100%;
            text-align: center;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .vital-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Input Groups */
        .input-group-modern {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .input-label {
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .input-field {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Tag Input */
        .tag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.8rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            min-height: 50px;
            transition: border-color 0.3s ease;
        }

        .tag-container:focus-within {
            border-color: var(--primary-color);
        }

        .tag {
            background: var(--primary-color);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .tag-remove {
            cursor: pointer;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .tag-remove:hover {
            opacity: 1;
        }

        .tag-input {
            border: none;
            outline: none;
            flex: 1;
            min-width: 150px;
        }

        /* Medicine Table */
        .medicine-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.5rem;
        }

        .medicine-table th {
            background: var(--light-bg);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .medicine-table td {
            background: white;
            padding: 1rem;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .medicine-table tr td:first-child {
            border-left: 1px solid var(--border-color);
            border-radius: 12px 0 0 12px;
        }

        .medicine-table tr td:last-child {
            border-right: 1px solid var(--border-color);
            border-radius: 0 12px 12px 0;
        }

        /* Action Buttons */
        .action-btn-group {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            background: var(--light-bg);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .action-btn.save {
            background: var(--success-color);
            color: white;
        }

        .action-btn.delete {
            background: var(--danger-color);
            color: white;
        }

        .action-btn.add {
            background: var(--primary-color);
            color: white;
        }

        /* Primary Action Button */
        .btn-primary-action {
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-primary-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        /* Dropdown Menus */
        .dropdown-modern {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            /* background: var(--primary-color); */
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        

        /* Responsive Design */
        @media (max-width: 768px) {
            .patient-header {
                flex-direction: column;
                gap: 1.5rem;
            }

            .patient-info {
                flex-direction: column;
                text-align: center;
            }

            .patient-meta {
                flex-direction: column;
                gap: 0.5rem;
            }

            .vitals-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-actions {
                flex-wrap: wrap;
            }
        }

        /* Loading Animation */
        .loading-spinner {
            border: 3px solid var(--light-bg);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Selection Dropdown */
        .select-modern {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            /* Make select full width in table cells */
        }

        .select-modern:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>

<body>

    <div class="main-wrapper">

        <?php include 'nav.php'; ?>

        <div class="page-wrapper">


            <div class="patient-header">
                <div class="patient-info">
                    <div class="patient-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="patient-details">
                        <h2>John Doe</h2>
                        <div class="patient-meta">
                            <span class="meta-badge"><strong>ID:</strong> 12345</span>
                            <span class="meta-badge"><strong>Age:</strong> 35y</span>
                            <span class="meta-badge"><strong>Gender:</strong> Male</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-wrapper">
                <div class="content-card" id="vitals-section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-heart-pulse"></i>
                            Vitals
                        </div>
                    </div>
                    <div class="vitals-grid">
                        <div class="vital-item">
                            <div class="vital-label">BP</div>
                            <input type="text" class="vital-input" placeholder="120/80" value="120/80">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">Pulse</div>
                            <input type="text" class="vital-input" placeholder="72" value="72">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">Height (cm)</div>
                            <input type="text" class="vital-input" id="height-input" placeholder="175" value="175">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">Weight (kg)</div>
                            <input type="text" class="vital-input" id="weight-input" placeholder="70" value="70">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">Temperature</div>
                            <input type="text" class="vital-input" placeholder="98.6" value="98.6">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">SPO2</div>
                            <input type="text" class="vital-input" placeholder="98%" value="98">
                        </div>
                        <div class="vital-item">
                            <div class="vital-label">BMI</div>
                            <div class="vital-value" id="bmi-value">22.86</div>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-clipboard-list"></i>
                            Complaints
                        </div>
                        <div class="action-btn-group">
                            <button class="action-btn save">
                                <i class="fa-regular fa-floppy-disk"></i>
                            </button>
                            <!-- <button class="action-btn add">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </button> -->
                        </div>
                    </div>
                    <div class="tag-container" id="complaints-container">
                        <div class="tag">
                            Fever
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <div class="tag">
                            Headache
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <input type="text" class="tag-input" id="new-complaint-input" placeholder="Add complaint..." onkeypress="return addTagOnEnter(event, 'complaints-container')">
                    </div>
                </div>

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-stethoscope"></i>
                            Diagnosis
                        </div>
                        <div class="action-btn-group">
                            <button class="action-btn save">
                                <i class="fa-regular fa-floppy-disk"></i>
                            </button>
                            <!-- <button class="action-btn add">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </button> -->
                        </div>
                    </div>
                    <div class="tag-container" id="diagnosis-container">
                        <div class="tag">
                            Viral Infection
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <input type="text" class="tag-input" id="new-diagnosis-input" placeholder="Add diagnosis..." onkeypress="return addTagOnEnter(event, 'diagnosis-container')">
                    </div>
                </div>

                <div class="content-card">
                    <div hidden class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-pills"></i>
                            Prescription
                        </div>
                        <div class="action-btn-group">
                            <button class="dropdown-toggle">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                Load Template
                            </button>
                            <button class="action-btn add" id="add-medicine-row">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="input-label">Medicine Group Name</label>&nbsp;&nbsp;&nbsp;
                                <input type="text" class="input-field" placeholder="Enter group name">
                            </div>
                            <div class="col-md-6">
                                <label class="input-label">Change Duration</label>
                                <input type="text" class="input-field" placeholder="Days">
                            </div>
                            <!-- <div class="col-md-3">
                        <button class="dropdown-toggle w-100" style="margin-top: 28px;">
                            Repeat Prescription
                        </button>
                    </div> -->
                        </div>
                    </div>

                    <table class="medicine-table">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Type</th>
                                <th>Dose</th>
                                <th>Remarks</th>
                                <th>Duration</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="prescription-body">
                            <tr>
                                <td>
                                    <select class="select-modern">
                                        <option>Select Medicine</option>
                                        <option>Paracetamol 500mg</option>
                                        <option>Amoxicillin 250mg</option>
                                        <option>Ibuprofen 400mg</option>
                                    </select>
                                </td>
                                <td>
                                    <select class="select-modern">
                                        <option>Tab</option>
                                        <option>Syp</option>
                                        <option>Inj</option>
                                        <option>Pwd</option>
                                    </select>
                                </td>
                                <td>
                                    <select class="select-modern">
                                        <option>1-1-1</option>
                                        <option>1-0-1</option>
                                        <option>0-1-0</option>
                                        <option>1-0-0</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="input-field" placeholder="After food">
                                </td>
                                <td>
                                    <input type="text" class="input-field" placeholder="7" style="width: 60px;">
                                </td>
                                <td>
                                    <input type="text" class="input-field" placeholder="Notes">
                                </td>
                                <td>
                                    <div class="action-btn-group">
                                        <button class="action-btn delete" onclick="deleteRow(this)">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        <button class="action-btn add" onclick="cloneRow(this)">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end mt-3">
                        <button class="action-btn" style="width: auto; padding: 0.6rem 1.5rem;" onclick="clearPrescription()">
                            <i class="fa-solid fa-broom"></i>
                            Clear
                        </button>
                    </div>
                </div>

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-lightbulb"></i>
                            Advice
                        </div>
                        <div class="action-btn-group">
                            <button class="action-btn save">
                                <i class="fa-regular fa-floppy-disk"></i>
                            </button>
                            <!-- <button class="action-btn add">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </button> -->
                        </div>
                    </div>
                    <div class="tag-container" id="advice-container">
                        <div class="tag">
                            Drink plenty of water
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <div class="tag">
                            Take rest
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <input type="text" class="tag-input" id="new-advice-input" placeholder="Add advice..." onkeypress="return addTagOnEnter(event, 'advice-container')">
                    </div>
                </div>

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-flask-vial"></i>
                            Tests Requested
                        </div>
                        <div class="action-btn-group">
                            <button class="action-btn save">
                                <i class="fa-regular fa-floppy-disk"></i>
                            </button>
                            <!-- <button class="action-btn add">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </button> -->
                        </div>
                    </div>
                    <div class="tag-container" id="tests-container">
                        <div class="tag">
                            CBC
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <div class="tag">
                            Blood Sugar
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <input type="text" class="tag-input" id="new-test-input" placeholder="Add test..." onkeypress="return addTagOnEnter(event, 'tests-container')">
                    </div>
                </div>

                <div class="content-card">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fa-solid fa-calendar-check"></i>
                            Next Visit
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="input-group-modern">
                                <label class="input-label">Days</label>
                                <input type="number" class="input-field" placeholder="Enter days">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group-modern">
                                <label class="input-label">OR Select Date</label>
                                <input type="date" class="input-field">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <button class="btn-primary-action" style="margin-top: 28px; width: 100%;">
                                <i class="fa-regular fa-floppy-disk"></i>
                                SAVE
                            </button>
                        </div>
                    </div>
                </div>

                <div class="content-card mb-4">
                    <div class="section-header p-3 bg-light border-bottom">
                        <div class="section-title h4 mb-0">
                            <i class="fa-solid fa-history me-2"></i>
                            Previous Consultations
                        </div>
                    </div>

                    <div class="container py-4">

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <a href='remarks_english_datewise.php?date=25-09-2025&_id=101' class="text-white text-decoration-none">
                                        Date: &emsp; **25-09-2025**
                                    </a>
                                </h5>
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">Sno</th>
                                                <th scope="col">Medicine Name</th>
                                                <th scope="col">Dose</th>
                                                <th scope="col">Duration</th>
                                                <th scope="col">Note</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>101</td>
                                                <td>Paracetamol</td>
                                                <td>500mg - OD</td>
                                                <td>5 days</td>
                                                <td>Take after food</td>
                                                <td>2025-09-25</td>
                                                <td>
                                                    <a href="delete_med.php?name=Paracetamol&sno=101&id=1" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>101</td>
                                                <td>Amoxicillin</td>
                                                <td>250mg - BD</td>
                                                <td>7 days</td>
                                                <td>For infection</td>
                                                <td>2025-09-25</td>
                                                <td>
                                                    <a href="delete_med.php?name=Amoxicillin&sno=101&id=2" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <a href='remarks_english_datewise.php?date=15-09-2025&_id=101' class="text-white text-decoration-none">
                                        Date: &emsp; **15-09-2025**
                                    </a>
                                </h5>
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">Sno</th>
                                                <th scope="col">Medicine Name</th>
                                                <th scope="col">Dose</th>
                                                <th scope="col">Duration</th>
                                                <th scope="col">Note</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>101</td>
                                                <td>Cetirizine</td>
                                                <td>10mg - HS</td>
                                                <td>3 days</td>
                                                <td>For allergy</td>
                                                <td>2025-09-15</td>
                                                <td>
                                                    <a href="delete_med.php?name=Cetirizine&sno=101&id=3" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

             <!-- Footer Start -->
          <?php include 'footer.php'; ?>
            <!-- Footer End -->


        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Top Tab Functionality ---
            const navTabs = document.querySelectorAll('.top-navbar .tab-item');
            navTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    navTabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    // In a real application, you would load content dynamically here
                    console.log(`Tab clicked: ${tab.getAttribute('data-tab')}`);
                });
            });

            // --- Vitals / BMI Calculation ---
            const heightInput = document.getElementById('height-input');
            const weightInput = document.getElementById('weight-input');
            const bmiValue = document.getElementById('bmi-value');

            const calculateBMI = () => {
                const heightCm = parseFloat(heightInput.value);
                const weightKg = parseFloat(weightInput.value);

                if (heightCm > 0 && weightKg > 0) {
                    const heightM = heightCm / 100;
                    const bmi = weightKg / (heightM * heightM);
                    bmiValue.textContent = bmi.toFixed(2);
                } else {
                    bmiValue.textContent = 'N/A';
                }
            };

            [heightInput, weightInput].forEach(input => {
                input.addEventListener('input', calculateBMI);
            });

            // Calculate BMI on load with static values
            calculateBMI();


            // --- Tag Input Functionality (Complaints, Diagnosis, Advice, Tests) ---
            document.querySelectorAll('.tag-container').forEach(container => {
                container.addEventListener('click', (e) => {
                    if (e.target.closest('.tag-remove')) {
                        e.target.closest('.tag').remove();
                    }
                });
            });

            // Function to add a tag
            window.addTagOnEnter = (event, containerId) => {
                if (event.key === 'Enter' || event.keyCode === 13) {
                    event.preventDefault(); // Prevent form submission
                    const input = event.target;
                    const tagText = input.value.trim();
                    const container = document.getElementById(containerId);

                    if (tagText) {
                        const newTag = document.createElement('div');
                        newTag.classList.add('tag');
                        newTag.innerHTML = `
                            ${tagText}
                            <span class="tag-remove"><i class="fa-solid fa-xmark"></i></span>
                        `;
                        container.insertBefore(newTag, input);
                        input.value = ''; // Clear the input

                        // Re-attach listener for the new tag's remove button
                        newTag.querySelector('.tag-remove').addEventListener('click', (e) => {
                            e.target.closest('.tag').remove();
                        });
                    }
                    return false; // Stop the Enter key from doing anything else
                }
            };


            // --- Prescription Table Functionality ---
            const prescriptionBody = document.getElementById('prescription-body');
            const addMedicineBtn = document.getElementById('add-medicine-row');

            const getNewRowHtml = () => {
                return `
                    <tr>
                        <td>
                            <select class="select-modern">
                                <option>Select Medicine</option>
                                <option>Paracetamol 500mg</option>
                                <option>Amoxicillin 250mg</option>
                                <option>Ibuprofen 400mg</option>
                            </select>
                        </td>
                        <td>
                            <select class="select-modern">
                                <option>Tab</option>
                                <option>Syp</option>
                                <option>Inj</option>
                                <option>Pwd</option>
                            </select>
                        </td>
                        <td>
                            <select class="select-modern">
                                <option>1-1-1</option>
                                <option>1-0-1</option>
                                <option>0-1-0</option>
                                <option>1-0-0</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="input-field" placeholder="Remarks">
                        </td>
                        <td>
                            <input type="text" class="input-field" placeholder="Days" style="width: 60px;">
                        </td>
                        <td>
                            <input type="text" class="input-field" placeholder="Notes">
                        </td>
                        <td>
                            <div class="action-btn-group">
                                <button class="action-btn delete" onclick="deleteRow(this)">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                <button class="action-btn add" onclick="cloneRow(this)">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            };

            addMedicineBtn.addEventListener('click', () => {
                prescriptionBody.insertAdjacentHTML('beforeend', getNewRowHtml());
            });

            window.deleteRow = (button) => {
                const row = button.closest('tr');
                if (prescriptionBody.rows.length > 1) { // Prevent deleting the very last row if you want to keep at least one
                    row.remove();
                } else {
                    // Optional: clear the content instead of removing the last row
                    row.querySelectorAll('input, select').forEach(el => {
                        if (el.tagName === 'INPUT') el.value = '';
                        if (el.tagName === 'SELECT') el.selectedIndex = 0;
                    });
                }
            };

            window.cloneRow = (button) => {
                const row = button.closest('tr');
                const newRow = row.cloneNode(true);

                // Clear inputs in the new row to make it ready for new entry
                newRow.querySelectorAll('input').forEach(input => input.value = '');
                newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

                prescriptionBody.insertBefore(newRow, row.nextSibling);
            };

            window.clearPrescription = () => {
                prescriptionBody.innerHTML = getNewRowHtml(); // Reset to one empty row
            };
        });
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

</html>