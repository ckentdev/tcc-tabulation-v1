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
    <img src="<?= base_url('assets/133421.jpg') ?>" height="55">
    Criteria for Best in Barong Tagalog & Modern Filipiana
    <button class="btn btn-danger" onclick="hide()" id="hide-score"
        style="float: right; margin-right: 20px; letter-spacing: 2px; text-transform: uppercase">
        <span class="fa fa-eye"></span>
        Hide My Scores
    </button>
</h3>
<table class="table table-bordered">
    <tr>
        <td width="50" style="letter-spacing: 2px; text-transform: uppercase; font-weight: 800; color: red">
            <center>No. of Female Category</center>
        </td>
        <th width="120">
            <center>Deisgn and Fitting<b>(30%)</b></center>
        </th>
        <th width="120">
            <center>Stage Deportment <b>(40%)</b></center>
        </th>
        <th width="120">
            <center>Poise and Bearning <b>(30%)</b></center>
        </th>
        <th width="50">
            <center>AVERANGE <b>(100%)</b></center>
        </th>
    </tr>
    <tbody>
        <?php
        for ($i = 1; $i <= 9; $i++) {
            if ($i == '') {
                $disable = 'disabled';
            } else {
                $disable = '';
            }
        ?>
            <tr>
                <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        Female Candidate #
                        <?= $i ?>
                    </center>
                </td>
                <td>
                    <?php
                    $box_1 = $this->db->where('pt_categories', 'Female');
                    $box_1 = $this->db->where('pt_candidate', $i);
                    $box_1 = $this->db->where('pt_criteria', 1);
                    $box_1 = $this->db->where('pt_rounds', 3);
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
                        onblur="points('3','<?= $i ?>','1',this.value,'30','box1_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td>
                    <?php
                    $box_2 = $this->db->where('pt_categories', 'Female');
                    $box_2 = $this->db->where('pt_candidate', $i);
                    $box_2 = $this->db->where('pt_criteria', 2);
                    $box_2 = $this->db->where('pt_rounds', 3);
                    $box_2 = $this->db->where('pt_judgeid', $judge);
                    $box_2 = $this->db->get('t_points');
                    $rbox2 = $box_2->row();
                    if ($box_2->num_rows() != 0) {
                        $val2 = $rbox2->pt_points;
                    } else {
                        $val2 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>" id="box2_<?= $i ?>"
                        onblur="points('3','<?= $i ?>','2',this.value,'40','box2_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td>
                    <?php
                    $box_3 = $this->db->where('pt_categories', 'Female');
                    $box_3 = $this->db->where('pt_candidate', $i);
                    $box_3 = $this->db->where('pt_criteria', 3);
                    $box_3 = $this->db->where('pt_rounds', 3);
                    $box_3 = $this->db->where('pt_judgeid', $judge);
                    $box_3 = $this->db->get('t_points');
                    $rbox3 = $box_3->row();
                    if ($box_3->num_rows() != 0) {
                        $val3 = $rbox3->pt_points;
                    } else {
                        $val3 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>" id="box3_<?= $i ?>"
                        onblur="points('3','<?= $i ?>','3',this.value,'30','box3_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td style="">
                    <center>
                        <span style="margin: 0; font-weight: bolder;">
                            <?php error_reporting(0) ?>
                            <input type="number" class="form-control" id="total_<?= $i ?>"
                                value="<?= $val1 + $val2 + $val3 ?>" readonly>
                        </span>
                    </center>
                </td>
            </tr>
        <?php
        }
        ?>
        <tr>
            <td style="letter-spacing: 2px; text-transform: uppercase; font-weight: 800; color: red">
                <center>No. Of Male Category</center>
            </td>
            <th width="120">
                <center>Deisgn and Fitting<b>(30%)</b></center>
            </th>
            <th width="120">
                <center>Stage Deportment <b>(40%)</b></center>
            </th>
            <th width="120">
                <center>Poise and Bearning <b>(30%)</b></center>
            </th>
            <th width="50">
                <center>AVERANGE <b>(100%)</b></center>
            </th>
        </tr>
        <?php
        for ($i = 1; $i <= 9; $i++) {
            if ($i == '') {
                $disable = 'disabled';
            } else {
                $disable = '';
            }
        ?>
            <tr>
                <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        Male Candidate #
                        <?= $i ?>
                    </center>
                </td>
                <td>
                    <?php
                    $box_1 = $this->db->where('pt_categories', 'Male');
                    $box_1 = $this->db->where('pt_candidate', $i);
                    $box_1 = $this->db->where('pt_criteria', 1);
                    $box_1 = $this->db->where('pt_rounds', 3);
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
                        onblur="points_male('3','<?= $i ?>','1',this.value,'30','mbox1_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td>
                    <?php
                    $box_2 = $this->db->where('pt_categories', 'Male');
                    $box_2 = $this->db->where('pt_candidate', $i);
                    $box_2 = $this->db->where('pt_criteria', 2);
                    $box_2 = $this->db->where('pt_rounds', 3);
                    $box_2 = $this->db->where('pt_judgeid', $judge);
                    $box_2 = $this->db->get('t_points');
                    $rbox2 = $box_2->row();
                    if ($box_2->num_rows() != 0) {
                        $val2 = $rbox2->pt_points;
                    } else {
                        $val2 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>" id="mbox2_<?= $i ?>"
                        onblur="points_male('3','<?= $i ?>','2',this.value,'40','mbox2_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td>
                    <?php
                    $box_3 = $this->db->where('pt_categories', 'Male');
                    $box_3 = $this->db->where('pt_candidate', $i);
                    $box_3 = $this->db->where('pt_criteria', 3);
                    $box_3 = $this->db->where('pt_rounds', 3);
                    $box_3 = $this->db->where('pt_judgeid', $judge);
                    $box_3 = $this->db->get('t_points');
                    $rbox3 = $box_3->row();
                    if ($box_3->num_rows() != 0) {
                        $val3 = $rbox3->pt_points;
                    } else {
                        $val3 = '';
                    }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>" id="mbox3_<?= $i ?>"
                        onblur="points_male('3','<?= $i ?>','3',this.value,'30','mbox3_<?= $i ?>')" type="number"
                        class="form-control" oninput="return isNumber(event)" placeholder="0" />
                </td>
                <td style="">
                    <center>
                        <span style="margin: 0; font-weight: bolder;">
                            <?php error_reporting(0) ?>
                            <input type="number" class="form-control" id="mtotal_<?= $i ?>"
                                value="<?= $val1 + $val2 + $val3 ?>" readonly>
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
        total = document.getElementById('total_' + candidate);
        if (Number(score) > Number(maxscore)) {

            document.getElementById(boxid).value = maxscore;

            var box_1 = document.getElementById('box1_' + candidate).value;
            var box_2 = document.getElementById('box2_' + candidate).value;
            var box_3 = document.getElementById('box3_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3));
            total.value = itotal;
            score = maxscore;
        } else {

            var box_1 = document.getElementById('box1_' + candidate).value;
            var box_2 = document.getElementById('box2_' + candidate).value;
            var box_3 = document.getElementById('box3_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3));
            total.value = itotal;
        }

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
        total = document.getElementById('mtotal_' + candidate);
        if (Number(score) > Number(maxscore)) {

            document.getElementById(boxid).value = maxscore;

            var box_1 = document.getElementById('mbox1_' + candidate).value;
            var box_2 = document.getElementById('mbox2_' + candidate).value;
            var box_3 = document.getElementById('mbox3_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3));
            total.value = itotal;
            score = maxscore;
        } else {

            var box_1 = document.getElementById('mbox1_' + candidate).value;
            var box_2 = document.getElementById('mbox2_' + candidate).value;
            var box_3 = document.getElementById('mbox3_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3));
            total.value = itotal;
        }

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