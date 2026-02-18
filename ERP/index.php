
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:06:18 GMT -->
<head>

	<!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Shivaay Children Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="author" content="Dreams Technologies">
	
   <!-- Favicon -->
    <link rel="shortcut icon" href="../img/favicon.png">

    <!-- Theme Config Js -->
    <!-- <script src="assets/js/theme-script.js" type="62436beea706e2a053c94098-text/javascript"></script> -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
    
    <!-- Daterangepikcer CSS -->
	<link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">

    <!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="assets/plugins/simplebar/simplebar.min.css">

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
            <div class="content pb-0">

                <!-- Page Header -->
                <div class="d-flex align-items-sm-center justify-content-between flex-wrap gap-2 mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">Admin Dashboard </h4>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                       <a href="new-appointment.html" class="btn btn-primary d-inline-flex align-items-center"><i class="ti ti-plus me-1"></i>New Appointment</a>
                       <a href="doctor-schedule.html" class="btn btn-outline-white bg-white d-inline-flex align-items-center"><i class="ti ti-calendar-time me-1"></i>Schedule Availability</a>
                    </div>
				</div>
				<!-- End Page Header -->

                <!-- start row -->
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="position-relative border card rounded-2 shadow-sm">
                            <img src="assets/img/bg/bg-01.svg" alt="img" class="position-absolute start-0 top-0">
                           <div class="card-body">
                               <div class="d-flex align-items-center mb-2 justify-content-between">
                                  <span class="avatar bg-primary rounded-circle"><i class="ti ti-calendar-heart fs-24"></i></span>
                                  <div class="text-end">
                                    <span class="badge px-2 py-1 fs-12 fw-medium d-inline-flex mb-1 bg-success">+95%</span>
                                    <p class="fs-13 mb-0">in last 7 Days </p>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between">
                                   <div>
                                     <p class="mb-1">Doctors</p>
                                     <h3 class="fw-bold mb-0">247</h3>
                                   </div>
                                   <div>
                                     <div id="s-col" class="chart-set"></div>
                                   </div>
                               </div>
                           </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-xl-3 col-md-6">
                        <div class="position-relative border card rounded-2 shadow-sm">
                            <img src="assets/img/bg/bg-02.svg" alt="img" class="position-absolute start-0 top-0">
                           <div class="card-body">
                               <div class="d-flex align-items-center mb-2 justify-content-between">
                                  <span class="avatar bg-danger rounded-circle"><i class="ti ti-calendar-heart fs-24"></i></span>
                                  <div class="text-end">
                                    <span class="badge px-2 py-1 fs-12 fw-medium d-inline-flex mb-1 bg-success">+25%</span>
                                    <p class="fs-13 mb-0">in last 7 Days </p>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between">
                                   <div>
                                     <p class="mb-1">Patients</p>
                                     <h3 class="fw-bold mb-0">4178</h3>
                                   </div>
                                   <div>
                                     <div id="s-col-2" class="chart-set"></div>
                                   </div>
                               </div>
                           </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-xl-3 col-md-6">
                        <div class="position-relative border card rounded-2 shadow-sm">
                            <img src="assets/img/bg/bg-03.svg" alt="img" class="position-absolute start-0 top-0">
                           <div class="card-body">
                               <div class="d-flex align-items-center mb-2 justify-content-between">
                                  <span class="avatar bg-info rounded-circle"><i class="ti ti-calendar-heart fs-24"></i></span>
                                  <div class="text-end">
                                    <span class="badge px-2 py-1 fs-12 fw-medium d-inline-flex mb-1 bg-danger">-15%</span>
                                    <p class="fs-13 mb-0">in last 7 Days </p>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between">
                                   <div>
                                     <p class="mb-1">Appointment</p>
                                     <h3 class="fw-bold mb-0">12178</h3>
                                   </div>
                                   <div>
                                     <div id="s-col-3" class="chart-set"></div>
                                   </div>
                               </div>
                           </div>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-xl-3 col-md-6">
                        <div class="position-relative border card rounded-2 shadow-sm">
                            <img src="assets/img/bg/bg-04.svg" alt="img" class="position-absolute start-0 top-0">
                           <div class="card-body">
                               <div class="d-flex align-items-center mb-2 justify-content-between">
                                  <span class="avatar bg-success rounded-circle"><i class="ti ti-calendar-heart fs-24"></i></span>
                                  <div class="text-end">
                                    <span class="badge px-2 py-1 fs-12 fw-medium d-inline-flex mb-1 bg-success">+25%</span>
                                    <p class="fs-13 mb-0">in last 7 Days </p>
                                  </div>
                               </div>
                               <div class="d-flex align-items-center justify-content-between overflow-hidden">
                                   <div>
                                     <p class="mb-1">Revenue</p>
                                     <h3 class="fw-bold mb-0 text-truncate">$55,1240</h3>
                                   </div>
                                   <div>
                                     <div id="s-col-4" class="chart-set"></div>
                                   </div>
                               </div>
                           </div>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->

               

                <!-- start row -->
                <div class="row">
                    <!-- col start -->
                    <div class="col-xl-4 d-flex">
                       <div class="card shadow-sm flex-fill w-100">
                          <div class="card-header d-flex align-items-center justify-content-between">
                             <h5 class="fw-bold mb-0">Top 3 Departments</h5> 
                              <div class="dropdown">
                                  <a href="javascript:void(0);" class="btn btn-sm px-2 border shadow-sm btn-outline-white d-inline-flex align-items-center"  data-bs-toggle="dropdown">
                                      Weekly <i class="ti ti-chevron-down ms-1"></i>
                                  </a>
                                  <ul class="dropdown-menu">
                                      <li>
                                          <a class="dropdown-item" href="#">Monthly</a>
                                      </li>
                                      <li>
                                          <a class="dropdown-item" href="#">Weekly</a>
                                      </li>
                                      <li>
                                          <a class="dropdown-item" href="#">Yearly</a>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                          <div class="card-body">
                              <div id="circle-chart" class="chart-set"></div>  
                              <div class="d-flex align-items-center flex-wrap justify-content-center gap-2 mt-3">
                                  <p class="d-flex align-items-center mb-0 fs-13"><i class="ti ti-circle-filled text-info fs-10 me-1"></i><span class="text-dark fw-semibold me-1">214</span> Cardiology</p>
                                  <p class="d-flex align-items-center mb-0 fs-13"><i class="ti ti-circle-filled text-purple fs-10 me-1"></i><span class="text-dark fw-semibold me-1">150</span> Dental</p>
                                  <p class="d-flex align-items-center mb-0 fs-13"><i class="ti ti-circle-filled text-primary fs-10 me-1"></i><span class="text-dark fw-semibold me-1">121</span> Neurolgy</p>
                              </div>
                          </div>                        
                       </div>
                    </div>
                    <!-- col end -->
  
                    <!-- col start -->
                    <div class="col-xl-4 col-lg-6 d-flex">
                      <div class="card shadow-sm flex-fill w-100">
                          <div class="card-header d-flex align-items-center justify-content-between">
                              <h5 class="fw-bold mb-0">Doctors Schedule</h5> 
                              <a href="doctor-schedule.html" class="btn fw-normal btn-outline-white">View All</a>
                          </div>
                          <div class="card-body">
                              <div class="row g-2 mb-4">
                                  <div class="col d-flex border-end">
                                      <div class="text-center flex-fill">
                                          <p class="mb-1">Available</p>
                                          <h3 class="fw-bold mb-0">48</h3>
                                      </div>
                                  </div>
                                  <div class="col d-flex border-end">
                                      <div class="text-center flex-fill">
                                          <p class="mb-1">Unavailable</p>
                                          <h3 class="fw-bold mb-0">28</h3>
                                      </div>
                                  </div>
                                  <div class="col d-flex">
                                      <div class="text-center flex-fill">
                                          <p class="mb-1">Leave</p>
                                          <h3 class="fw-bold mb-0">12</h3>
                                      </div>
                                  </div>
                              </div>
                              <div class="overflow-auto">
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="d-flex align-items-center flex-shrink-0">
                                          <a href="doctor-details.html" class="avatar flex-shrink-0">
                                              <img src="assets/img/doctors/doctor-02.jpg" class="rounded-circle" alt="img">
                                          </a>
                                          <div class="ms-2 flex-shrink-0">
                                              <div>
                                                  <h6 class="fw-semibold fs-14 text-truncate mb-1"><a href="doctor-details.html">Dr. Sarah Johnson</a></h6>
                                                  <p class="fs-13">Orthopedic Surgeon</p>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="flex-shrink-0 ms-2">
                                        <a href="#" class="btn btn-primary btn-sm py-1 flex-shrink-0">Book Now</a> 
                                      </div>
                                  </div>
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="d-flex align-items-center flex-shrink-0">
                                          <a href="doctor-details.html" class="avatar flex-shrink-0">
                                              <img src="assets/img/doctors/doctor-03.jpg" class="rounded-circle" alt="img">
                                          </a>
                                          <div class="ms-2 flex-shrink-0">
                                              <div>
                                                  <h6 class="fw-semibold fs-14 text-truncate mb-1"><a href="doctor-details.html">Dr. Emily Carter</a></h6>
                                                  <p class="fs-13">Pediatrician</p>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="flex-shrink-0 ms-2">
                                        <a href="#" class="btn btn-primary btn-sm py-1">Book Now</a> 
                                      </div>
                                  </div>
                                  <div class="d-flex justify-content-between align-items-center mb-3">
                                      <div class="d-flex align-items-center flex-shrink-0">
                                          <a href="doctor-details.html" class="avatar flex-shrink-0">
                                              <img src="assets/img/doctors/doctor-04.jpg" class="rounded-circle" alt="img">
                                          </a>
                                          <div class="ms-2 flex-shrink-0">
                                              <div>
                                                  <h6 class="fw-semibold fs-14 text-truncate mb-1"><a href="doctor-details.html">Dr. David Lee</a></h6>
                                                  <p class="fs-13">Gynecologist</p>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="flex-shrink-0 ms-2">
                                        <a href="#" class="btn btn-primary btn-sm py-1">Book Now</a> 
                                      </div>
                                  </div>
                                  <div class="d-flex justify-content-between align-items-center mb-0">
                                      <div class="d-flex align-items-center flex-shrink-0">
                                          <a href="doctor-details.html" class="avatar flex-shrink-0">
                                              <img src="assets/img/doctors/doctor-14.jpg" class="rounded-circle" alt="img">
                                          </a>
                                          <div class="ms-2 flex-shrink-0">
                                              <div>
                                                  <h6 class="fw-semibold fs-14 text-truncate mb-1"><a href="doctor-details.html">Dr. Michael Smith</a></h6>
                                                  <p class="fs-13">Cardiologist</p>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="flex-shrink-0 ms-2">
                                        <a href="#" class="btn btn-primary btn-sm py-1">Book Now</a> 
                                      </div>
                                  </div>
                              </div>                            
                          </div>
                      </div>
                    </div>
                    <!-- col end -->
  
                    <!-- col start -->
                    <div class="col-xl-4 col-lg-6 d-flex">
                      <div class="card shadow-sm flex-fill w-100">
                          <div class="card-header d-flex align-items-center justify-content-between">
                              <h5 class="fw-bold mb-0">Income By Treatment</h5> 
                              <div class="dropdown">
                                  <a href="javascript:void(0);" class="btn btn-sm px-2 border shadow-sm btn-outline-white d-inline-flex align-items-center"  data-bs-toggle="dropdown">
                                      Weekly <i class="ti ti-chevron-down ms-1"></i>
                                  </a>
                                  <ul class="dropdown-menu">
                                      <li>
                                          <a class="dropdown-item" href="#">Monthly</a>
                                      </li>
                                      <li>
                                          <a class="dropdown-item" href="#">Weekly</a>
                                      </li>
                                      <li>
                                          <a class="dropdown-item" href="#">Yearly</a>
                                      </li>
                                  </ul>
                              </div>
                          </div>
                          <div class="card-body">
                              <div class="d-flex align-items-center justify-content-between mb-3">
                                  <div>
                                      <p class="fw-semibold mb-1 text-dark">Cardiology</p>
                                      <p class="mb-0">4,556 Apointments</p>
                                  </div>
                                  <h6 class="fw-bold mb-0">$5,985</h6>
                              </div>
                              <div class="d-flex align-items-center justify-content-between mb-3">
                                  <div>
                                      <p class="fw-semibold mb-1 text-dark">Radiology</p>
                                      <p class="mb-0">4,125 Apointments</p>
                                  </div>
                                  <h6 class="fw-bold mb-0">$5,194</h6>
                              </div>
                              <div class="d-flex align-items-center justify-content-between mb-3">
                                  <div>
                                      <p class="fw-semibold mb-1 text-dark">Dental Surgery</p>
                                      <p class="mb-0">1,796 Apointments</p>
                                  </div>
                                  <h6 class="fw-bold mb-0">$2,716</h6>
                              </div>
                              <div class="d-flex align-items-center justify-content-between mb-3">
                                  <div>
                                      <p class="fw-semibold mb-1 text-dark">Orthopaedics</p>
                                      <p class="mb-0">3,827 Apointments</p>
                                  </div>
                                  <h6 class="fw-bold mb-0">$4,682</h6>
                              </div>
                              <div class="d-flex align-items-center justify-content-between mb-0">
                                  <div>
                                      <p class="fw-semibold mb-1 text-dark">General Medicine</p>
                                      <p class="mb-0">9,894 Apointments</p>
                                  </div>
                                  <h6 class="fw-bold mb-0">$9,450</h6>
                              </div>
                          </div>
                      </div> 
                    </div> 
                    <!-- col end -->     
                </div>
                <!-- end row -->

                <!-- row start -->
                <div class="row">
                    <div class="col-12 d-flex">
                        <div class="card shadow-sm flex-fill w-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0">All Appointments</h5> 
                                <a href="appointments.html" class="btn fw-normal btn-outline-white">View All</a>
                            </div>
                            <div class="card-body">
                                <!-- Table start -->
                                <div class="table-responsive table-nowrap">
                                    <table class="table border">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Doctor</th>
                                                <th>Patient</th>
                                                <th>Date & Time</th>
                                                <th>Mode</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="doctor-details.html" class="avatar me-2">
                                                            <img src="assets/img/doctors/doctor-06.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="doctor-details.html" class="fw-semibold">Dr. John Smith</a></h6>
                                                          <p class="mb-0 fs-13">Neurosurgeon</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="patient-details.html" class="avatar me-2">
                                                            <img src="assets/img/profiles/avatar-02.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="patient-details.html" class="fw-medium">Jesus Adams</a></h6>
                                                          <p class="mb-0 fs-13">+1 41254 45214</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>28 May 2025 - 11:15 AM</td>
                                                <td>Online</td>
                                                <td><span class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Confirmed</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="doctor-details.html" class="avatar me-2">
                                                            <img src="assets/img/doctors/doctor-07.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="doctor-details.html" class="fw-semibold">Dr. Lisa White</a></h6>
                                                          <p class="mb-0 fs-13">Oncologist</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="patient-details.html" class="avatar me-2">
                                                            <img src="assets/img/profiles/avatar-27.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="patient-details.html" class="fw-medium">Ezra Belcher</a></h6>
                                                          <p class="mb-0 fs-13">+1 65895 41247</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>29 May 2025 - 11:30 AM</td>
                                                <td>In-Person</td>
                                                <td><span class="badge fs-13 py-1 badge-soft-danger border border-danger rounded fw-medium">Cancelled</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="doctor-details.html" class="avatar me-2">
                                                            <img src="assets/img/doctors/doctor-10.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="doctor-details.html" class="fw-semibold">Dr. Patricia Brown</a></h6>
                                                          <p class="mb-0 fs-13">Pulmonologist</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="patient-details.html" class="avatar me-2">
                                                            <img src="assets/img/profiles/avatar-20.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="patient-details.html" class="fw-medium">Glen Lentz</a></h6>
                                                          <p class="mb-0 fs-13">+1 62458 45845</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>30 May 2025 - 09:30 AM </td>
                                                <td>Online</td>
                                                <td><span class="badge fs-13 py-1 badge-soft-success border border-success rounded text-success fw-medium">Confirmed</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="doctor-details.html" class="avatar me-2">
                                                            <img src="assets/img/doctors/doctor-11.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="doctor-details.html" class="fw-semibold">Dr. Rachel Green</a></h6>
                                                          <p class="mb-0 fs-13">Urologist</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="patient-details.html" class="avatar me-2">
                                                            <img src="assets/img/profiles/avatar-06.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="patient-details.html" class="fw-medium">Bernard Griffith</a></h6>
                                                          <p class="mb-0 fs-13">+1 61422 45214</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>30 May 2025 - 10:00 AM</td>
                                                <td>Online</td>
                                                <td><span class="badge fs-13 py-1 badge-soft-secondary border border-secondary rounded fw-medium">Checked Out</span></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="doctor-details.html" class="avatar me-2">
                                                            <img src="assets/img/doctors/doctor-14.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="doctor-details.html" class="fw-semibold">Dr. Michael Smith</a></h6>
                                                          <p class="mb-0 fs-13">Cardiologist</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="patient-details.html" class="avatar me-2">
                                                            <img src="assets/img/profiles/avatar-25.jpg" alt="img" class="rounded-circle">
                                                        </a>
                                                        <div>
                                                          <h6 class="fs-14 mb-1"><a href="patient-details.html" class="fw-medium">John Elsass</a></h6>
                                                          <p class="mb-0 fs-13">+1 47851 26371</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>30 May 2025 - 11:00 AM</td>
                                                <td>Online</td>
                                                <td><span class="badge fs-13 py-1 badge-soft-info border border-info rounded fw-medium">Schedule</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- Table end -->
                            </div>
                        </div> 
                    </div> 
                </div>
                <!-- row end -->

               
                                
            </div>
            <!-- End Content -->

            <?php include 'footer.php' ?>

        </div>

        <!-- ========================
			End Page Content
		========================= -->

    </div>
    <!-- End Wrapper -->

    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js" type="62436beea706e2a053c94098-text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js" type="62436beea706e2a053c94098-text/javascript"></script>    

	<!-- Simplebar JS -->
	<script src="assets/plugins/simplebar/simplebar.min.js" type="62436beea706e2a053c94098-text/javascript"></script>

    <!-- Chart JS -->
    <script src="assets/plugins/apexchart/apexcharts.min.js" type="62436beea706e2a053c94098-text/javascript"></script>
    <script src="assets/plugins/apexchart/chart-data.js" type="62436beea706e2a053c94098-text/javascript"></script>
    
	<!-- Daterangepikcer JS -->
	<script src="assets/js/moment.min.js" type="62436beea706e2a053c94098-text/javascript"></script>
	<script src="assets/plugins/daterangepicker/daterangepicker.js" type="62436beea706e2a053c94098-text/javascript"></script>
	<script src="assets/js/bootstrap-datetimepicker.min.js" type="62436beea706e2a053c94098-text/javascript"></script>

    <!-- Main JS -->
    <script src="assets/js/script.js" type="62436beea706e2a053c94098-text/javascript"></script>

<script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="62436beea706e2a053c94098-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:08:04 GMT -->
</html>