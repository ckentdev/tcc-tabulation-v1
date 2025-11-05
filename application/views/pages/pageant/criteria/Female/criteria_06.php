<?php 
if(isset($_SESSION['judge'])){
   $judge = $_SESSION['judge'];
}else{
    header('location: ' . base_url('index.php/pageant/judge'));
}
?>
<br>
<div style="background-color: #fff;">
<center>
    <br><br>
    <img src="<?= base_url('assets/lnk-logo.png') ?>" height="350">
</center>
</div>
