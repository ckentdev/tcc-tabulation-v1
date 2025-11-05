<?php 
if(isset($_SESSION['judge'])){
   $judge = $_SESSION['judge'];
}else{
    header('location: ' . base_url('index.php/pageant/judge'));
}
?>
<br>
<center>
    <img src="<?= base_url('assets/lock-lq.gif') ?>" height="600">
</center>
