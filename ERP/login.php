<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/login-basic.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:12:00 GMT -->

<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Shivaay Children Hospital</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Favicon -->
	<link rel="shortcut icon" href="../img/favicon.png">


	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.min.css">

	<!-- Simplebar CSS -->
	<link rel="stylesheet" href="assets/plugins/simplebar/simplebar.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="assets/css/style.css" id="app-style">

</head>

<body>

	<!-- Begin Wrapper -->
	<div class="main-wrapper auth-bg position-relative overflow-hidden">

		<!-- Start Content -->
		<div class="container-fuild position-relative z-1">
			<div class="w-100 overflow-hidden position-relative flex-wrap d-block vh-100">

				<!-- start row -->
				<div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap py-3">
					<div class="col-lg-4 mx-auto">
						<form action="#" class="d-flex justify-content-center align-items-center">
							<div class="d-flex flex-column justify-content-lg-center p-4 p-lg-0 pb-0 flex-fill">

								<div class="card border-1 p-lg-3 shadow-md rounded-3 mb-4">
									<div class="card-body">
										<div class=" mx-auto mb-4 text-center">
											<img src="../img/favicon.png" style="width: 15vh;" class="img-fluid" alt="Logo">
										</div>
										<div class="text-center mb-3">
											<h5 class="mb-1 fs-20 fw-bold">Login</h5>
											<p class="mb-0">Please enter below details to access the dashboard</p>
										</div>
										<div class="mb-3">
											<label class="form-label">Email Address</label>
											<div class="input-group">
												<span class="input-group-text border-end-0 bg-white">
													<i class="ti ti-mail fs-14 text-dark"></i>
												</span>
												<input type="text" value="" class="form-control border-start-0 ps-0" placeholder="Enter Email Address">
											</div>
										</div>
										<div class="mb-3">
											<label class="form-label">Password</label>
											<div class="position-relative">
												<div class="pass-group input-group position-relative border rounded">
													<span class="input-group-text bg-white border-0">
														<i class="ti ti-lock text-dark fs-14"></i>
													</span>
													<input type="password" class="pass-input form-control ps-0 border-0" placeholder="****************">
													<span class="input-group-text bg-white border-0">
														<i class="ti toggle-password ti-eye-off text-dark fs-14"></i>
													</span>
												</div>
											</div>
										</div>
									
										<div class="mb-2">
											<button type="submit" class="btn bg-primary text-white w-100">Login</button>
										</div>

										<div class="text-center">
											<h6 class="fw-normal fs-14 text-dark mb-0">Don’t have an account yet?
												<a href="register.php" class="hover-a"> Register</a>
											</h6>
										</div>
									</div><!-- end card body -->
								</div><!-- end card -->
							</div>
						</form>
						<!-- <p class="text-dark text-center">Copyright &copy; 2025 - Preclinic.</p> -->
					</div><!-- end col -->
				</div>
				<!-- end row -->
			</div>
		</div>
		<!-- End Content -->

		<!-- Start Bg Content -->

		<img src="assets/img/auth/auth-bg-top.png" alt="" class="img-fluid element-01">
		<img src="assets/img/auth/auth-bg-bot.png" alt="" class="img-fluid element-02">
		<!-- End Bg Content -->

	</div>
	<!-- End Wrapper -->

	<script>
		const togglePassword = document.querySelector(".toggle-password");
		const passwordInput = document.querySelector(".pass-input");

		togglePassword.addEventListener("click", function() {
			if (passwordInput.type === "password") {
				passwordInput.type = "text";
				this.classList.remove("ti-eye-off");
				this.classList.add("ti-eye");
			} else {
				passwordInput.type = "password";
				this.classList.remove("ti-eye");
				this.classList.add("ti-eye-off");
			}
		});
	</script>

	<!-- jQuery -->
	<script src="assets/js/jquery-3.7.1.min.js" type="c8ccf910fe2c12d86ea66de3-text/javascript"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/bootstrap.bundle.min.js" type="c8ccf910fe2c12d86ea66de3-text/javascript"></script>

	<!-- Main JS -->
	<script src="assets/js/script.js" type="c8ccf910fe2c12d86ea66de3-text/javascript"></script>

	<script src="../../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="c8ccf910fe2c12d86ea66de3-|49" defer></script>
	<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"3ca157e612a14eccbb30cf6db6691c29","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>


<!-- Mirrored from preclinic.dreamstechnologies.com/html/template/login-basic.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 20 Nov 2025 06:12:03 GMT -->

</html>