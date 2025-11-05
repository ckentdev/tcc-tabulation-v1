<?php
if (isset($_SESSION['judge'])) {
    $judge = $_SESSION['judge'];
} else {
    header('location: ' . base_url('index.php/pageant/judge'));
}
?>
<style type="text/css">
    .male {
        border-color: #2980b9 !important;
    }

    .female {
        border-color: #ccc !important;
    }

    input {
        border: none;
        border-bottom: 1px solid #ccc;
        text-align: center;
    }
</style>
<h3 style="text-transform: uppercase; padding-left: 25px;  font-family: 'Nunito', sans-serif; font-weight: bolder;">
    <img src="<?= base_url('assets/1642423.png') ?>" height="55">
    Criteria for Judging (Linggo Ng Kabataan)
    <button class="btn btn-danger" onclick="hide()" id="hide-score"
        style="float: right; margin-right: 20px; letter-spacing: 2px; text-transform: uppercase">
        <span class="fa fa-eye"></span>
        Hide My Scores
    </button>
</h3>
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
<table class="table table-bordered">
    <tr>
        <td width="50" style="letter-spacing: 2px; text-transform: uppercase; font-weight: 800; color: red">
				<strong style="font-weight: bolder">(Barangay) </strong>
				<br>
				Female Category
        </td>
		<th width="120">
			<center>Q & A <b>(20%)</b></center>
		</th>
		<th width="120">
			<center>LNK Uniform Attire <b>(20%)</b></center>
		</th>
		<th width="120">
			<center>Sports Wear Attire <b>(20%)</b></center>
		</th>
		<th width="120">
			<center>Long Gown / Formal Attire <b>(20%)</b></center>
		</th>
		<th width="120">
			<center>Confidence <b>(15%)</b></center>
		</th>
		<th width="120">
			<center>Beauty and Physique <b>(5%)</b></center>
		</th>
        <th width="50">
            <center>AVERANGE <b>(100%)</b></center>
        </th>
    </tr>
    <tbody>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            if ($i == '') {
                $disable = 'disabled';
            } else {
                $disable = '';
            }
        ?>
            <tr>
                <td style="padding-top: 19px; padding-bottom: 15px; text-transform: uppercase; font-weight: 800; color: #000">
					&ensp;&ensp;
					(#<?= $i ?>). &nbsp;
					<?= $brgy[$i] ?>
                </td>
                <td>
                    <?php
                    $box_1 = $this->db->where('pt_categories', 'Female');
                    $box_1 = $this->db->where('pt_candidate', $i);
                    $box_1 = $this->db->where('pt_criteria', 1);
                    $box_1 = $this->db->where('pt_rounds', 1);
                    $box_1 = $this->db->where('pt_judgeid', $judge);
                    $box_1 = $this->db->get('t_points');
                    $rbox1 = $box_1->row();
                    if ($box_1->num_rows() != 0) {
                        $val1 = $rbox1->pt_points;
                    } else {
                        $val1 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val1 ?>" id="box1_<?= $i ?>"
                        onblur="points('1','<?= $i ?>','1',this.value,'100','box1_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
                </td>
                <td>
                    <?php
                    $box_2 = $this->db->where('pt_categories', 'Female');
                    $box_2 = $this->db->where('pt_candidate', $i);
                    $box_2 = $this->db->where('pt_criteria', 2);
                    $box_2 = $this->db->where('pt_rounds', 1);
                    $box_2 = $this->db->where('pt_judgeid', $judge);
                    $box_2 = $this->db->get('t_points');
                    $rbox2 = $box_2->row();
                    if ($box_2->num_rows() != 0) {
                        $val2 = $rbox2->pt_points;
                    } else {
                        $val2 = '';
                    }
                    ?>
                    <input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>" id="box2_<?= $i ?>"
                        onblur="points('1','<?= $i ?>','2',this.value,'100','box2_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)"  placeholder="Score : 1-100" />
                </td>
                <td>
                    <?php
                    $box_3 = $this->db->where('pt_categories', 'Female');
                    $box_3 = $this->db->where('pt_candidate', $i);
                    $box_3 = $this->db->where('pt_criteria', 3);
                    $box_3 = $this->db->where('pt_rounds', 1);
                    $box_3 = $this->db->where('pt_judgeid', $judge);
                    $box_3 = $this->db->get('t_points');
                    $rbox3 = $box_3->row();
                    if ($box_3->num_rows() != 0) {
                        $val3 = $rbox3->pt_points;
                    } else {
                        $val3 = '';
                    }
                    ?>
                    <input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>" id="box3_<?= $i ?>"
                        onblur="points('1','<?= $i ?>','3',this.value,'100','box3_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
                </td>
				<td>
					<?php
					$box_4 = $this->db->where('pt_categories', 'Female');
					$box_4 = $this->db->where('pt_candidate', $i);
					$box_4 = $this->db->where('pt_criteria', 4);
					$box_4 = $this->db->where('pt_rounds', 1);
					$box_4 = $this->db->where('pt_judgeid', $judge);
					$box_4 = $this->db->get('t_points');
					$rbox4 = $box_4->row();
					if ($box_4->num_rows() != 0) {
						$val4 = $rbox4->pt_points;
					} else {
						$val4 = '';
					}
					?>
					<input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val4 ?>" id="box4_<?= $i ?>"
										   onblur="points('1','<?= $i ?>','4',this.value,'100','box4_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<td>
					<?php
					$box_5 = $this->db->where('pt_categories', 'Female');
					$box_5 = $this->db->where('pt_candidate', $i);
					$box_5 = $this->db->where('pt_criteria', 5);
					$box_5 = $this->db->where('pt_rounds', 1);
					$box_5 = $this->db->where('pt_judgeid', $judge);
					$box_5 = $this->db->get('t_points');
					$rbox5 = $box_5->row();
					if ($box_5->num_rows() != 0) {
						$val5 = $rbox5->pt_points;
					} else {
						$val5 = '';
					}
					?>
					<input <?= $disable ?> pattern="[0-9]*" value="<?= $val5 ?>" id="box5_<?= $i ?>"
										   onblur="points('1','<?= $i ?>','5',this.value,'100','box5_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<td>
					<?php
					$box_6 = $this->db->where('pt_categories', 'Female');
					$box_6 = $this->db->where('pt_candidate', $i);
					$box_6 = $this->db->where('pt_criteria', 6);
					$box_6 = $this->db->where('pt_rounds', 1);
					$box_6 = $this->db->where('pt_judgeid', $judge);
					$box_6 = $this->db->get('t_points');
					$rbox_6 = $box_6->row();
					if ($box_6->num_rows() != 0) {
						$val6 = $rbox_6->pt_points;
					} else {
						$val6 = '';
					}
					?>
					<input <?= $disable ?> pattern="[0-9]*" value="<?= $val6 ?>" id="box6_<?= $i ?>"
										   onblur="points('1','<?= $i ?>','6',this.value,'100','box6_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<?php
				$val1 = (float)($val1 ?? 0);
				$val2 = (float)($val2 ?? 0);
				$val3 = (float)($val3 ?? 0);
				$val4 = (float)($val4 ?? 0);
				$val5 = (float)($val5 ?? 0);
				$val6 = (float)($val6 ?? 0);

				$total_fsum =
					$val1 * 0.20 +
					$val2 * 0.20 +
					$val3 * 0.20 +
					$val4 * 0.20 +
					$val5 * 0.15 +   // 15%
					$val6 * 0.05;    // 5%
				?>
				<td>
					<center>
				<span style="margin:0;font-weight:bolder;">
				  <input
					  type="number"
					  class="form-control"
					  id="total_<?= (int)$i ?>"
					  step="0.01"
						value="<?= number_format($total_fsum, 2, '.', '') ?>"
						readonly
					  >
				</span>
					</center>
				</td>

			</tr>
        <?php
        }
        ?>
        <tr>
			<td width="50" style="letter-spacing: 2px; text-transform: uppercase; font-weight: 800; color: red">
				<center>
					<strong style="font-weight: bolder">(Barangay) </strong>
					<br>
					Male Category
				</center>
			</td>
			<th width="120">
				<center>Q & A <b>(20%)</b></center>
			</th>
			<th width="120">
				<center>LNK Uniform Attire <b>(20%)</b></center>
			</th>
			<th width="120">
				<center>Sports Wear Attire <b>(20%)</b></center>
			</th>
			<th width="120">
				<center>Long Gown / Formal Attire <b>(20%)</b></center>
			</th>
			<th width="120">
				<center>Confidence <b>(15%)</b></center>
			</th>
			<th width="120">
				<center>Beauty and Physique <b>(5%)</b></center>
			</th>
			<th width="50">
				<center>AVERANGE <b>(100%)</b></center>
			</th>
        </tr>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            if ($i == '') {
                $disable = 'disabled';
            } else {
                $disable = '';
            }
        ?>
            <tr>
				<td style="padding-top: 19px; padding-bottom: 15px; text-transform: uppercase; font-weight: 800; color: #000">
					&ensp;&ensp;
					(#<?= $i ?>). &nbsp;
					<?= $brgy[$i] ?>
				</td>
                <td>
                    <?php
                    $box_1 = $this->db->where('pt_categories', 'Male');
                    $box_1 = $this->db->where('pt_candidate', $i);
                    $box_1 = $this->db->where('pt_criteria', 1);
                    $box_1 = $this->db->where('pt_rounds', 1);
                    $box_1 = $this->db->where('pt_judgeid', $judge);
                    $box_1 = $this->db->get('t_points');
                    $rbox1 = $box_1->row();
                    if ($box_1->num_rows() != 0) {
                        $val1 = $rbox1->pt_points;
                    } else {
                        $val1 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val1 ?>" id="mbox1_<?= $i ?>"
                        onblur="points_male('1','<?= $i ?>','1',this.value,'100','mbox1_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
                </td>
                <td>
                    <?php
                    $box_2 = $this->db->where('pt_categories', 'Male');
                    $box_2 = $this->db->where('pt_candidate', $i);
                    $box_2 = $this->db->where('pt_criteria', 2);
                    $box_2 = $this->db->where('pt_rounds', 1);
                    $box_2 = $this->db->where('pt_judgeid', $judge);
                    $box_2 = $this->db->get('t_points');
                    $rbox2 = $box_2->row();
                    if ($box_2->num_rows() != 0) {
                        $val2 = $rbox2->pt_points;
                    } else {
                        $val2 = '';
                    }
                    ?>
                    <input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>" id="mbox2_<?= $i ?>"
                        onblur="points_male('1','<?= $i ?>','2',this.value,'100','mbox2_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
                </td>
                <td>
                    <?php
                    $box_3 = $this->db->where('pt_categories', 'Male');
                    $box_3 = $this->db->where('pt_candidate', $i);
                    $box_3 = $this->db->where('pt_criteria', 3);
                    $box_3 = $this->db->where('pt_rounds', 1);
                    $box_3 = $this->db->where('pt_judgeid', $judge);
                    $box_3 = $this->db->get('t_points');
                    $rbox3 = $box_3->row();
                    if ($box_3->num_rows() != 0) {
                        $val3 = $rbox3->pt_points;
                    } else {
                        $val3 = '';
                    }
                    ?>
                    <input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>" id="mbox3_<?= $i ?>"
                        onblur="points_male('1','<?= $i ?>','3',this.value,'100','mbox3_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
                </td>
				<td>
					<?php
					$box_4 = $this->db->where('pt_categories', 'Male');
					$box_4 = $this->db->where('pt_candidate', $i);
					$box_4 = $this->db->where('pt_criteria', 4);
					$box_4 = $this->db->where('pt_rounds', 1);
					$box_4 = $this->db->where('pt_judgeid', $judge);
					$box_4 = $this->db->get('t_points');
					$rbox4 = $box_4->row();
					if ($box_4->num_rows() != 0) {
						$val4 = $rbox4->pt_points;
					} else {
						$val4 = '';
					}
					?>
					<input readonly <?= $disable ?> pattern="[0-9]*" value="<?= $val4 ?>" id="mbox4_<?= $i ?>"
										   onblur="points_male('1','<?= $i ?>','4',this.value,'100','mbox4_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<td>
					<?php
					$box_5 = $this->db->where('pt_categories', 'Male');
					$box_5 = $this->db->where('pt_candidate', $i);
					$box_5 = $this->db->where('pt_criteria', 5);
					$box_5 = $this->db->where('pt_rounds', 1);
					$box_5 = $this->db->where('pt_judgeid', $judge);
					$box_5 = $this->db->get('t_points');
					$rbox5 = $box_5->row();
					if ($box_5->num_rows() != 0) {
						$val5 = $rbox5->pt_points;
					} else {
						$val5 = '';
					}
					?>
					<input  <?= $disable ?> pattern="[0-9]*" value="<?= $val5 ?>" id="mbox5_<?= $i ?>"
										   onblur="points_male('1','<?= $i ?>','5',this.value,'100','mbox5_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<td>
					<?php
					$box_6 = $this->db->where('pt_categories', 'Male');
					$box_6 = $this->db->where('pt_candidate', $i);
					$box_6 = $this->db->where('pt_criteria', 6);
					$box_6 = $this->db->where('pt_rounds', 1);
					$box_6 = $this->db->where('pt_judgeid', $judge);
					$box_6 = $this->db->get('t_points');
					$rbox6 = $box_6->row();
					if ($box_6->num_rows() != 0) {
						$val6 = $rbox6->pt_points;
					} else {
						$val6 = '';
					}
					?>
					<input <?= $disable ?> pattern="[0-9]*" value="<?= $val6 ?>" id="mbox6_<?= $i ?>"
										   onblur="points_male('1','<?= $i ?>','6',this.value,'100','mbox6_<?= $i ?>')" type="number"
										   class="form-control" oninput="return isNumber(event)" placeholder="Score : 1-100" />
				</td>
				<?php
				$val1 = (float)($val1 ?? 0);
				$val2 = (float)($val2 ?? 0);
				$val3 = (float)($val3 ?? 0);
				$val4 = (float)($val4 ?? 0);
				$val5 = (float)($val5 ?? 0);
				$val6 = (float)($val6 ?? 0);

				$total_msum =
					$val1 * 0.20 +
					$val2 * 0.20 +
					$val3 * 0.20 +
					$val4 * 0.20 +
					$val5 * 0.15 +   // 15%
					$val6 * 0.05;    // 5%
				?>

                <td style="">
                    <center>
                        <span style="margin: 0; font-weight: bolder;">
                            <?php error_reporting(0) ?>
                            <input type="number" class="form-control" id="mtotal_<?= $i ?>"
							   step="0.01"
							   value="<?= number_format($total_msum, 2, '.', '') ?>" readonly>
                        </span>
                    </center>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<!-- <h1>MALE CANDIDATES</h1> -->
<script type="text/javascript">
    function points(round, candidate, criteria, score, maxscore, boxid) {
		const totalEl = document.getElementById('total_' + candidate);

		if (Number(score) > Number(maxscore)) {
			document.getElementById(boxid).value = maxscore;
			score = maxscore;
		}

		// read once
		const box_1 = parseFloat(document.getElementById('box1_' + candidate).value) || 0;
		const box_2 = parseFloat(document.getElementById('box2_' + candidate).value) || 0;
		const box_3 = parseFloat(document.getElementById('box3_' + candidate).value) || 0;
		const box_4 = parseFloat(document.getElementById('box4_' + candidate).value) || 0;
		const box_5 = parseFloat(document.getElementById('box5_' + candidate).value) || 0;
		const box_6 = parseFloat(document.getElementById('box6_' + candidate).value) || 0;

		// 20% + 20% + 20% + 20% + 15% + 5% = 100%
		const itotal =
			(box_1 * 0.20) +
			(box_2 * 0.20) +
			(box_3 * 0.20) +
			(box_4 * 0.20) +
			(box_5 * 0.15) +   // was 0.015
			(box_6 * 0.05);

		totalEl.value = itotal;            // or itotal.toFixed(2)

        document.getElementById(boxid).style.color = '#2ecc71';

        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/points') ?>',
            data: {
                'candidate': candidate,
                'criteria': criteria,
                'round': round,
                'score': score,
                'judge': '<?= $_SESSION['judge'] ?>',
                'category': 'Female'
            },
            success: function(response) {}
        });
    }

    function points_male(round, candidate, criteria, score, maxscore, boxid) {
		const totalEl = document.getElementById('mtotal_' + candidate);

		if (Number(score) > Number(maxscore)) {
			document.getElementById(boxid).value = maxscore;
			score = maxscore;
		}

		// read once
		const mbox_1 = parseFloat(document.getElementById('mbox1_' + candidate).value) || 0;
		const mbox_2 = parseFloat(document.getElementById('mbox2_' + candidate).value) || 0;
		const mbox_3 = parseFloat(document.getElementById('mbox3_' + candidate).value) || 0;
		const mbox_4 = parseFloat(document.getElementById('mbox4_' + candidate).value) || 0;
		const mbox_5 = parseFloat(document.getElementById('mbox5_' + candidate).value) || 0;
		const mbox_6 = parseFloat(document.getElementById('mbox6_' + candidate).value) || 0;

		// 20% + 20% + 20% + 20% + 15% + 5% = 100%
		const itotal =
			(mbox_1 * 0.20) +
			(mbox_2 * 0.20) +
			(mbox_3 * 0.20) +
			(mbox_4 * 0.20) +
			(mbox_5 * 0.15) +   // 15%
			(mbox_6 * 0.05);    // 5%

		totalEl.value = itotal; // or: itotal.toFixed(2)



		document.getElementById(boxid).style.color = '#2ecc71';

        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/points') ?>',
            data: {
                'candidate': candidate,
                'criteria': criteria,
                'round': round,
                'score': score,
                'judge': '<?= $_SESSION['judge'] ?>',
                'category': 'Male'
            },
            success: function(response) {}
        });
    }

    function hide() {
        const inputElements = document.getElementsByTagName('input');
        for (let i = 0; i < inputElements.length; i++) {
            if (inputElements[i].type === 'number') {
                inputElements[i].type = 'password';
                document.getElementById('hide-score').innerHTML = '<span class="fa fa-pencil"></span> Show My Scores';
            } else if (inputElements[i].type === 'password') {
                inputElements[i].type = 'number';
                document.getElementById('hide-score').innerHTML = '<span class="fa fa-eye"></span> Hide My Scores';
            }
        }
    }
</script>
