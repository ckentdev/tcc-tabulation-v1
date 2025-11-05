<!DOCTYPE html>
<html>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Tagoloan Community College</title>
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('assets') ?>images/site-content/admin/favicon.png"/>
    <link href="<?= base_url('assets') ?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets') ?>/vendor/metisMenu/metisMenu.min.css" rel="stylesheet">
    <link href="<?= base_url('assets') ?>/dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="<?= base_url('assets') ?>/vendor/morrisjs/morris.css" rel="stylesheet">
    <link href="<?= base_url('assets') ?>/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <style type="text/css">
    	.btn-kent:hover {
        	background-color: #D52818 !important;
        	border-bottom: 5px solid #97180D !important;
        }

	    @import url('https://fonts.googleapis.com/css?family=Montserrat');

	    #kiao:hover {background-color: transparent;}
	    a {color: #000; font-family: 'Nunito', sans-serif;}
	    a:active {background-color: transparent;}

	    body{
	    	font-family: 'Nunito', sans-serif;
	    	background-color: #fff;  
	    }
	    @media only screen and (max-width: 600px) {
	        .fontz{ font-size: 14px !important;}
	        .imagez{ height: 32px !important; width: 32px !important; position: relative; top: 5px; }
	    }
	    @media only screen and (max-width: 400px) {
	        .fontzz{ font-size: 11px !important;}
	        .imagezz{ height: 22px !important; width: 22px !important; position: relative; top: 5px; }
	    }
        th { font-family: 'Nunito', sans-serif !important; vertical-align: middle !important    ; }
        .td { font-family: 'Nunito', sans-serif !important; text-align: center; vertical-align: middle !important    ; }
    </style>
</head>
<body>
<?php 
date_default_timezone_set('Asia/Manila');
$data = array(
	'PRELIMENARY RESULT',
	'Criteria for Best in Swimwear / Trunks',
	'Criteria for Best in Barong Tagalog & Modern Filipiana',
	'Preliminary Question and Answer',
	'Final Question and Answer',
);
$round = $_GET['id'] + 1;
?>
<?php
$brgy = [
	1 => 'Natumolan',
	2 => 'Rosario',
	3 => 'Casinglot',
	4 => 'Sugbongcogon',
	5 => 'Baluarte',
	6 => 'Sta. Ana',
	7 => 'Santa Cruz',
	8 => 'Gracia',
	9 => 'Poblacion',
	10 => 'Mohon',
];
?>

<br>
<center>
<img src="<?= base_url('assets/bsit.png') ?>" height="55">
<img src="<?= base_url('assets/tcc_seal.png') ?>" height="55">
<img src="<?= base_url('assets/logo-3.png') ?>" height="55">
<img src="<?= base_url('assets/lnk-logo.png') ?>" height="55">
	<!-- 
	Question and Answer
	LNK Uniform Attire
	Sports Wear Attire
	Long Gown / Formal Attire
	Confidence
	Beauty and Physique
	-->
	<!-- <h3><b>Long Gown / Formal Attire</b></h3> -->

	<h3><b><?= $data[$_GET['id']] ?></b></h3>
	<p>Result as of <?= date('F d, Y - h:i:s A') ?></p>	
	<h4>(<b><?= $_GET['gender'] ?> Category</b>)</h4>
	<br>
</center>
<div class="row">
	<div class="container">
		<div class="table-responsive">
			<table class="table table-bordered">
				<tr>
					<th width="120"><center>CANDIDATES</center></th>
					<!-- <th>DEPARTMENTS</th> -->
					<th width="120" class="td">JUDGE #1</th>
					<th width="120" class="td">JUDGE #2</th>
					<th width="120" class="td">JUDGE #3</th>
					<th width="120" class="td">JUDGE #4</th>
					<th width="120" class="td">JUDGE #5</th> 
					<th width="100" class="td">AVERAGE</th>
				</tr>
				<tbody>
					<?php 
					$total_dummy = 0;
					$total_points = 0;
					$label_number = '';
					$label_candidate = '';
					for($i = 1; $i <= 10; $i++){

					?>
					<tr>
						<td>
							&ensp;
							(#<?= $i ?>). &nbsp;
							<?= $brgy[$i] ?>
						</td>
						<?php 
						$candidate = $this->db->where('ct_number', $i);
						$candidate = $this->db->where('ct_gender', $_GET['gender']);
						$candidate = $this->db->get('t_candidates');
						$crw = $candidate->row();
						?>
						<!-- <td><?= $crw->ct_name ?></td> -->
						<?php 
						// AND pt_criteria = '1'

						$sql_1 = "SELECT sum(pt_points) as pt_points FROM `t_points` where pt_rounds = '$round' and pt_judgeid = '1' and pt_categories = '".$_GET['gender']."' and pt_candidate = '$i'";
						$judge_1 = $this->db->query($sql_1);
						$jrdrw_1 = $judge_1->row();
						?>
						<td class="td"><b><?= number_format(($jrdrw_1->pt_points / 600) * 100, 2) ?>%</b></td>
						<?php 
						$sql_2 = "SELECT sum(pt_points) as pt_points FROM `t_points` where pt_rounds = '$round' and pt_judgeid = '2' and pt_categories = '".$_GET['gender']."' and pt_candidate = '$i'";
						$judge_2 = $this->db->query($sql_2);
						$jrdrw_2 = $judge_2->row();
						?>
						<td class="td"><b><?= number_format(($jrdrw_2->pt_points / 600) * 100, 2) ?>%</b></td>
						<?php 
						$sql_3 = "SELECT sum(pt_points) as pt_points FROM `t_points` where pt_rounds = '$round' and pt_judgeid = '3' and pt_categories = '".$_GET['gender']."' and pt_candidate = '$i'";
						$judge_3 = $this->db->query($sql_3);
						$jrdrw_3 = $judge_3->row();
						?>
						<td class="td"><b><?= number_format(($jrdrw_3->pt_points / 600) * 100, 2) ?>%</b></td>
						<?php 
						$sql_4 = "SELECT sum(pt_points) as pt_points FROM `t_points` where pt_rounds = '$round' and pt_judgeid = '4' and pt_categories = '".$_GET['gender']."' and pt_candidate = '$i'";
						$judge_4 = $this->db->query($sql_4);
						$jrdrw_4 = $judge_4->row();
						?>

						<td class="td"><b><?= number_format(($jrdrw_4->pt_points / 600) * 100, 2) ?>%</b></td>
						<?php 
						$sql_5 = "SELECT sum(pt_points) as pt_points FROM `t_points` where pt_rounds = '$round' and pt_judgeid = '5' and pt_categories = '".$_GET['gender']."' and pt_candidate = '$i'";
						$judge_5 = $this->db->query($sql_5);
						$jrdrw_5 = $judge_5->row();
						?>
						<td class="td"><b><?= number_format(($jrdrw_5->pt_points / 600) * 100, 2) ?>%</b></td>
						<?php

						$judges = [($jrdrw_1->pt_points / 600) * 100, ($jrdrw_2->pt_points / 600) * 100, ($jrdrw_3->pt_points / 600) * 100, ($jrdrw_4->pt_points / 600) * 100, ($jrdrw_5->pt_points / 600) * 100];
						$avg = array_sum($judges) / count($judges);

						//	$total_points = ($jrdrw_1->pt_points + $jrdrw_2->pt_points + $jrdrw_3->pt_points  + $jrdrw_4->pt_points  + $jrdrw_5->pt_points);
						$pt = function ($x) {
							if (is_object($x) && isset($x->pt_points)) return (float)$x->pt_points;
							if (is_array($x)  && isset($x['pt_points'])) return (float)$x['pt_points'];
							return 0.0;
						};

						$total_points =
							$pt($jrdrw_1) * 0.20 +
							$pt($jrdrw_2) * 0.20 +
							$pt($jrdrw_3) * 0.20 +
							$pt($jrdrw_4) * 0.20 +
							$pt($jrdrw_5) * 0.20;   // 5 items @ 20% each = 100%

						if($total_points >= $total_dummy){
							$total_dummy = $total_points;
							$label_candidate = $crw->ct_name;
							$label_number = $i;
						}
						?>
						<td class="td" style="color: red !important;"><b><?= number_format($avg, 2) . '%' ?></b></td>
					</tr>
					<?php $total_points = 0; } ?>
				</tbody>
			</table>
			<hr>
			<center>
				<i>****** Nothing to follow ******</i>
			</center><br>
			<p><b>WINNER : </b> <span class="label label-danger"><?= $label_number ?></span> <u style="text-transform: uppercase;">
				
			</u></p>
			<br><br>

			<u style="text-transform: uppercase; margin-right: 35px;">________________________</u>
			<u style="text-transform: uppercase; margin-right: 45px;">________________________</u>
			<u style="text-transform: uppercase; margin-right: 45px;">________________________</u>
			<!-- <u style="text-transform: uppercase; margin-right: 25px;">_______________________________</u>
			<u style="text-transform: uppercase;">_______________________________</u> -->
			<br>
			<small><i style="margin-right: 85px; ">Signature Over Printed Name</i></small>
			<small><i style="margin-right: 75px;">Signature Over Printed Name</i></small>
			<small><i style="margin-right: 45px;">Signature Over Printed Name</i></small>
			<!-- <small><i style="margin-right: 30px;">Signature Over Printed Name</i></small> 
			<small><i>Signature Over Printed Name</i></small> -->
			<br>
			<small><i style="margin-right: 200px; margin-left: 35px;">CHAIRMAN </i></small>
			<!-- <small><i style="margin-right: 230px;">JUDGE</i></small>
			<small><i style="margin-right: 200px;">JUDGE</i></small>  -->
			<!-- <small><i style="margin-right: 130px;">JUDGE</i></small> 
			<small><i>JUDGE</i></small>  -->
			<br><br><br>

			<u style="text-transform: uppercase; margin-right: 35px;">________________________</u>
			<u style="text-transform: uppercase; margin-right: 45px;">________________________</u>
			<br>
			<small><i style="margin-right: 85px;">Signature Over Printed Name</i></small>
			<small><i style="margin-right: 100px;">Signature Over Printed Name</i></small>
			<hr>
			<center>
				<a href="#" style="letter-spacing: 1px;">www.tcc.edu.ph</a>
				<small>
					<p style="color: gray">
					`Computer Generate Result`
					<br>
					Tabulation was developed by: College of Information Teachnology<br>
					For Any Computerized Software Inquiry <br>
					Contact Me +(63) 9758669139 | cwrkent@gmail.com
					</p>	
				</small>
			</center>
		</div>
	</div>
</div>
</body>
</html>
