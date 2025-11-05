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
<img src="<?= base_url('assets/1642423.png') ?>" height="55">
Criteria for Final Question and Answer
</h2>
<table class="table table-bordered">
    <tr>
        <th width="50"><center>Number</center></th>
        <th width="120"><center>Beauty of <br> Personality <b>(35%)</b></center></th>
        <th width="120"><center>Ability to intelligently <br> answer the question <b>(25%)</b></center></th>
        <th width="120"><center>Sense of Confidence <br> and Composure <b>(20%)</b></center></th>
        <th width="120"><center>Deportment <br><b>(20%)</b></center></th>
        <th width="60"><center>AVERANGE <br><b>(100%)</b></center></th>
    </tr>
    <tbody>
        <?php 
        $disable = '';
        for($i = 1; $i <= 9; $i++){
            if($i == ''){
                $disable = 'disabled';
            }else{
                $disable = '';
            }
            ?>
            <tr>
                <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        <span class="label label-primary" 
                        style="margin: 0; font-size: 35px; font-style: bold;">
                            <?= $i ?>
                        </span>
                    </center>
                </td>
                <td>
                    <?php 
                    $box_1 = $this->db->where('pt_categories', 'Male');
                    $box_1 = $this->db->where('pt_candidate', $i);
                    $box_1 = $this->db->where('pt_criteria', 1);
                    $box_1 = $this->db->where('pt_rounds', 5);
                    $box_1 = $this->db->where('pt_judgeid', $judge);
                    $box_1 = $this->db->get('t_points');
                    $rbox1 = $box_1->row();
                    if($box_1->num_rows() != 0){ $val1 = $rbox1->pt_points; }else{ $val1 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val1 ?>" id="mbox1_<?=$i?>" onblur="mpoints('5','<?=$i?>','1',this.value,'35','mbox1_<?=$i?>')" type="number" class="form-control male" onkeypress="return isNumber(event)"/>
                </td>
                <td>
                    <?php 
                    $box_2 = $this->db->where('pt_categories', 'Male');
                    $box_2 = $this->db->where('pt_candidate', $i);
                    $box_2 = $this->db->where('pt_criteria', 2);
                    $box_2 = $this->db->where('pt_rounds', 5);
                    $box_2 = $this->db->where('pt_judgeid', $judge);
                    $box_2 = $this->db->get('t_points');
                    $rbox2 = $box_2->row();
                    if($box_2->num_rows() != 0){ $val2 = $rbox2->pt_points; }else{ $val2 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val2 ?>"  id="mbox2_<?=$i?>" onblur="mpoints('5','<?=$i?>','2',this.value,'25','mbox2_<?=$i?>')" type="number" class="form-control male" onkeypress="return isNumber(event)"/>
                </td>
                <td>
                    <?php 
                    $box_3 = $this->db->where('pt_categories', 'Male');
                    $box_3 = $this->db->where('pt_candidate', $i);
                    $box_3 = $this->db->where('pt_criteria', 3);
                    $box_3 = $this->db->where('pt_rounds', 5);
                    $box_3 = $this->db->where('pt_judgeid', $judge);
                    $box_3 = $this->db->get('t_points');
                    $rbox3 = $box_3->row();
                    if($box_3->num_rows() != 0){ $val3 = $rbox3->pt_points; }else{ $val3 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val3 ?>"  id="mbox3_<?=$i?>" onblur="mpoints('5','<?=$i?>','3',this.value,'20','mbox3_<?=$i?>')" type="number" class="form-control male" onkeypress="return isNumber(event)"/>
                </td>
                <td>
                    <?php 
                    $box_4 = $this->db->where('pt_categories', 'Male');
                    $box_4 = $this->db->where('pt_candidate', $i);
                    $box_4 = $this->db->where('pt_criteria', 4);
                    $box_4 = $this->db->where('pt_rounds', 5);
                    $box_4 = $this->db->where('pt_judgeid', $judge);
                    $box_4 = $this->db->get('t_points');
                    $rbox4 = $box_4->row();
                    if($box_4->num_rows() != 0){ $val4 = $rbox4->pt_points; }else{ $val4 = ''; }
                    ?>
                    <input <?= $disable ?> pattern="[0-9]*" value="<?= $val4 ?>" id="mbox4_<?=$i?>" onblur="mpoints('5','<?=$i?>','4',this.value,'20','mbox4_<?=$i?>')" type="number" class="form-control male" onkeypress="return isNumber(event)"/>
                </td>
                 <td style="padding-top: 19px; padding-bottom: 15px">
                    <center>
                        <span style="margin: 0; font-size: 35px; font-weight: bolder;" id="mtotal_<?=$i?>">
                            <?php error_reporting(0) ?>
                            <?= $val1 + $val2 + $val3 + $val4 ?>
                        </span>
                    </center>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

<script type="text/javascript">
    function mpoints(round, candidate, criteria, score, maxscore, boxid){
        total = document.getElementById('mtotal_' + candidate);
        if(Number(score) > Number(maxscore)){

           // document.getElementById(boxid).value = maxscore;

            var box_1 = document.getElementById('mbox1_' + candidate).value;
            var box_2 = document.getElementById('mbox2_' + candidate).value;
            var box_3 = document.getElementById('mbox3_' + candidate).value;
            var box_4 = document.getElementById('mbox4_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3) + Number(box_4));
            total.innerHTML = itotal;
            //score = maxscore;
        }else{

            var box_1 = document.getElementById('mbox1_' + candidate).value;
            var box_2 = document.getElementById('mbox2_' + candidate).value;
            var box_3 = document.getElementById('mbox3_' + candidate).value;
            var box_4 = document.getElementById('mbox4_' + candidate).value;

            var itotal = (Number(box_1) + Number(box_2) + Number(box_3) + Number(box_4));
            total.innerHTML = itotal;
        }

        //document.getElementById(boxid).style.color = '#2ecc71';

        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/points') ?>',
            data: {'candidate': candidate, 'criteria': criteria, 'round': round, 'score': score, 'judge': '1', 'category': 'Male'},
            success: function(response){
            }
        });
    }
</script>