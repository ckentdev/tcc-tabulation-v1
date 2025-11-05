<?php 
if(isset($_SESSION['judge'])){
   $judge = $_SESSION['judge'];
}else{
    header('location: ' . base_url('index.php/pageant/judge'));
}
?>
<style type="text/css">
    .male{
        border-color: #2980b9 !important;
    }
    .female{
        border-color: red !important;
    }
</style>
<h3 style="text-transform: uppercase; padding-left: 25px;  font-family: 'Nunito', sans-serif; font-weight: bolder;">
<img src="<?= base_url('assets/133421.jpg') ?>" height="55">
Criteria for Best in Fiestival Attire
</h3>
<table class="table table-bordered">
    <tr>
        <th width="50"><center>Number</center></th>
        <th width="120"><center>Design and Artistic Impack <b>(40%)</b></center></th>
        <th width="120"><center>Concept and Interpretation <b>(40%)</b></center></th>
        <th width="120"><center>Stage <br> Presense <b>(15%)</b></center></th>
        <th width="120"><center>Originality and <br> Confidence <b>(15%)</b></center></th>
        <th width="120"><center>Attention to Details <br> w/ Accessories <b>(15%)</b></center></th>
        <th width="50"><center>AVERANGE <br><b>(100%)</b></center></th>
    </tr>
    <tbody>
        <?php 
        for($i = 1; $i <= 8; $i++){
            if($i == ''){
                $disable = 'disabled';
            }else{
                $disable = '';
            }
            ?>
            <tr>
                <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        Female Candidate  <?= $i ?>
                        <!-- <span class="label label-danger" 
                        style="margin: 0; font-size: 35px; font-style: bold;">
                            <?= $i ?>
                        </span> -->
                    </center>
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
                    if($box_1->num_rows() != 0){ $val1 = $rbox1->pt_points; }else{ $val1 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val1 ?>" id="box1_<?=$i?>" onblur="points('1','<?=$i?>','1',this.value,'40','box1_<?=$i?>')" type="number" class="form-control female" onkeypress="return isNumber(event)"/>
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
                    if($box_2->num_rows() != 0){ $val2 = $rbox2->pt_points; }else{ $val2 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>"  id="box2_<?=$i?>" onblur="points('1','<?=$i?>','2',this.value,'40','box2_<?=$i?>')" type="number" class="form-control female" onkeypress="return isNumber(event)"/>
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
                    if($box_3->num_rows() != 0){ $val3 = $rbox3->pt_points; }else{ $val3 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>"  id="box3_<?=$i?>" onblur="points('1','<?=$i?>','3',this.value,'20','box3_<?=$i?>')" type="number" class="form-control female" onkeypress="return isNumber(event)"/>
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
                    if($box_4->num_rows() != 0){ $val4 = $rbox4->pt_points; }else{ $val4 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val4 ?>" id="box4_<?=$i?>" onblur="points('1','<?=$i?>','4',this.value,'15','box4_<?=$i?>')" type="number" class="form-control female" onkeypress="return isNumber(event)"/>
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
                    if($box_5->num_rows() != 0){ $val5 = $rbox5->pt_points; }else{ $val5 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val5 ?>" id="box5_<?=$i?>" onblur="points('1','<?=$i?>','5',this.value,'15','box5_<?=$i?>')" type="number" class="form-control female" onkeypress="return isNumber(event)"/>
                </td>
                 <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        <span style="margin: 0; font-size: 35px; font-weight: bolder;" id="total_<?=$i?>">
                            <?php error_reporting(0) ?>
                            <?= $val1 + $val2 + $val3 + $val4 + $val5 ?>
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
    function points(round, candidate, criteria, score, maxscore, boxid){
        total = document.getElementById('total_' + candidate);
        if(Number(score) > Number(maxscore)){

            //document.getElementById(boxid).value = maxscore;

            var box_1 = document.getElementById('box1_' + candidate).value;
            var box_2 = document.getElementById('box2_' + candidate).value;
            var box_3 = document.getElementById('box3_' + candidate).value;
            var box_4 = document.getElementById('box4_' + candidate).value;
            var box_5 = document.getElementById('box5_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3) + Number(box_4) + Number(box_5));
            total.innerHTML = itotal;
            //score = maxscore;
        }else{

            var box_1 = document.getElementById('box1_' + candidate).value;
            var box_2 = document.getElementById('box2_' + candidate).value;
            var box_3 = document.getElementById('box3_' + candidate).value;
            var box_4 = document.getElementById('box4_' + candidate).value;
            var box_5 = document.getElementById('box5_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3) + Number(box_4) + Number(box_5));
            total.innerHTML = itotal;
        }

        //document.getElementById(boxid).style.color = '#2ecc71';

        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/points') ?>',
            data: {'candidate': candidate, 'criteria': criteria, 'round': round, 'score': score, 'judge': '1', 'category': 'Female'},
            success: function(response){
            }
        });
    }
</script>