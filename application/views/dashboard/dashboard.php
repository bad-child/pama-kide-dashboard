<!DOCTYPE html>
<html lang="en">

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
	<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>
	<nav class="main-header navbar navbar-expand navbar-white navbar-light">
		<ul class="navbar-nav">
			<li class="nav-item">
				<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
			</li>
			<li class="nav-item d-none d-sm-inline-block">
				<a href="index3.html" class="nav-link">Home</a>
			</li>
		</ul>		
	</nav>
	
	<aside class="main-sidebar sidebar-dark-primary elevation-4">
		<a href="index3.html" class="brand-link">
			<img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
			<span class="brand-text font-weight-light">AdminLTE 3</span>
		</a>
		<div class="sidebar">
			<div class="user-panel mt-3 pb-3 mb-3 d-flex">
				<div class="image">
					<img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
				</div>
				<div class="info">
					<a href="#" class="d-block">Admin</a>
				</div>
			</div>
			<div class="form-inline">
				<div class="input-group" data-widget="sidebar-search">
					<input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
					<div class="input-group-append">
						<button class="btn btn-sidebar">
							<i class="fas fa-search fa-fw"></i>
						</button>
					</div>
				</div>
			</div>
		</div>
	</aside>
	
	<div class="content-wrapper">
		<div class="content-header">
			<div class="container-fluid">

			</div>
		</div>
		
		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-3 col-6">
						<div class="small-box bg-info">
							<div class="inner">
								<h5>Total Project = <?php echo $tot; ?></h5>
								<div class="progress progress-mini">
									<div style="width: 100%;" class="progress-bar progress-bar-danger bg-red"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-6">
						<div class="small-box bg-info">
							<div class="inner">
								<h5>Project Completed = <?php echo $lunas; ?></h5>
								<div class="progress progress-mini">
									<div style="width: <?php echo $percentlunas; ?>100%;" class="progress-bar bg-red"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-6">
						<div class="small-box bg-info">
							<div class="inner">
								<h5>Project Not Completed = <?php echo $bllunas; ?></h5>
								<div class="progress progress-mini">
									<div style="width: <?php echo $percentbllunas; ?>%;" class="progress-bar bg-red"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<section class="col-lg-7 connectedSortable">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title">
									<i class="fas fa-chart-pie mr-1"></i>
									Total Project Per departemen
								</h3>
							</div>
							<div class="card-body">
								<div class="tab-content p-0">
									<div class="admin-content analysis-progrebar-ctn res-mg-t-15">
										<div class="row vertical-center-box vertical-center-box-tablet">
											<div style="width: 100%;height: 100%">
											<canvas id="myChart"></canvas>
											<?php
											$nama_bulan= "";
											$jumlah=null;
											foreach($chart as $u)
											{
												$jur=$u->bulan12;
												$nama_bulan .= "'$jur'". ", ";
												$jum=$u->total;
												$jumlah .= "$jum". ", ";
											}
											?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					
					<section class="col-lg-5 connectedSortable">
						<h4 class="text-left text-uppercase"><b>Total Project By Kategori</b></h4>
						<div class="row vertical-center-box vertical-center-box-tablet">
							<div style="width: 100%;height: 100%">
							<canvas id="pie"></canvas>
							<?php
							$departemen= "";
							$jumlah2=null;
							foreach($deptx as $d)
							{
								$dept=$d->departemen;
								$departemen .= "'$dept'". ", ";
								$jum2=$d->total;
								$jumlah2 .= "$jum2". ", ";
							}
							?>
							</div>
						</div>
					</section>
					
					<section class="col-lg-12 connectedSortable">
						<div class="card direct-chat direct-chat-primary">
							<div class="card-header">
								<h3 class="card-title">Project</h3>
								<div class="card-tools">
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
									<button type="button" class="btn btn-tool" data-card-widget="remove">
										<i class="fas fa-times"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<table class="table">
									<thead>
										<tr>
											<th>Project Name</th>
											<th>Departemen</th>
											<th>Start Date</th>
											<th>Finish Date</th>
											<th>% Completed</th>
											<th>Ach. Target</th>
											<th>Actual Benefit</th>
											<th>Cost Plan</th>
											<th>Actual Cost</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($xvarz as $u) :
										?>
										<tr>
											<td><?= $u['project_name'] ?></td>
											<td><?= $u['departemen'] ?></td>
											<td><?= $u['start_date'] ?></td>
											<td><?= $u['finish_date'] ?></td>
											<td><?= $u['completed'] ?></td>
											<td><?= $u['ach_target'] ?></td>
											<td><?= $u['actual_benefit'] ?></td>
											<td><?= $u['cost_plan'] ?></td>
											<td><?= $u['actual_cost'] ?></td>
										</tr>
										<?php
										endforeach;
										?>
									</tbody>
								</table>
							</div>
						</div>
					</section>
				</div>
				<aside class="control-sidebar control-sidebar-dark">

				</aside>
			</div>
		</section>
	</div>
	<script src="plugins/jquery/jquery.min.js"></script>
	<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
	<script>
	$.widget.bridge('uibutton', $.ui.button)
	</script>
	<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="plugins/chart.js/Chart.min.js"></script>
	<script src="plugins/sparklines/sparkline.js"></script>
	<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
	<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
	<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
	<script src="plugins/moment/moment.min.js"></script>
	<script src="plugins/daterangepicker/daterangepicker.js"></script>
	<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
	<script src="plugins/summernote/summernote-bs4.min.js"></script>
	<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
	<script src="dist/js/adminlte.js"></script>
	<script src="dist/js/pages/dashboard.js"></script>
	<script src="<?= base_url() ?>ass/chart/Chart.bundle.js"></script>
    <script src="<?= base_url() ?>ass/chart/Chart.js"></script>

	<script>
        var ctx = document.getElementById("myChart").getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php echo $departemen; ?>],
                datasets: [{
                    label: '',
                    data: [<?php echo $jumlah; ?>],
                    backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                    'rgba(255,99,132,1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true
                        }
                    }]
                }
            }
        });
    </script>
    <script>
        var ctx = document.getElementById("pie").getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [<?php echo $nama_bulan; ?>],
                datasets: [{
                    label: '',
                    data: [<?php echo $jumlah2; ?>],
                    backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                    'rgba(255,99,132,1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero:true
                        }
                    }]
                }
            }
        });
    </script>
</body>
</html>
