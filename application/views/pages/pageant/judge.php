<?php 
if(isset($_GET['id'])){
    $_SESSION['judge'] = $_GET['id'];
}
?>
<div id="page-wrapperx">

    <div class="container-fluid">
        <div class="panel panel-danger" style="border: 0; margin-top: 20px;">
            <div class="panel-heading" style="background: url('<?= base_url('assets') ?>/img/download1.png') no-repeat top left; border-radius: 1px; padding: 8px; background-color:#D52818; border-bottom: 5px solid #97180D; color: #fff; letter-spacing: 2px; margin: 0">
                
            </div>
             <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <br>
                    <hr style="width: 75%;">
                    <center>
                        <button onclick="judge(1)" class="btn btn-lg btn-default"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            <img src="<?= base_url('assets/icon/2994536.png') ?>" height="75"><br>
                            SELECT <br> JUDGE <span class="badge badge-danger">01</span>
                        </button>
                        <button onclick="judge(2)" class="btn btn-lg btn-default"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            <img src="<?= base_url('assets/icon/2994536.png') ?>" height="75"><br>
                            SELECT <br> JUDGE <span class="badge badge-danger">02</span>
                        </button>
                        <button onclick="judge(3)" class="btn btn-lg btn-default"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            <img src="<?= base_url('assets/icon/2994536.png') ?>" height="75"><br>
                            SELECT <br> JUDGE <span class="badge badge-danger">03</span>
                        </button> <br><br>
                        <button onclick="judge(4)" class="btn btn-lg btn-default"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            <img src="<?= base_url('assets/icon/2994536.png') ?>" height="75"><br>
                            SELECT <br> JUDGE <span class="badge badge-danger">04</span>
                        </button>
                        <button onclick="judge(5)" class="btn btn-lg btn-default"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            <img src="<?= base_url('assets/icon/2994536.png') ?>" height="75"><br>
                            SELECT <br> JUDGE <span class="badge badge-danger">05</span>
                        </button>
                        <hr style="width: 75%;">
                        <?php 
                        $disable = 'disabled';
                        if(isset($_SESSION['judge'])){
                            $disable = '';
                            ?>
                            <p><b>JUDGE <span class="label label-danger" style="letter-spacing: 2px">[#0<?= $_SESSION['judge'] ?>]</span> WAS CHOSEN</b></p>
                            <?php
                        }
                        ?>
                        <a href="<?= base_url('index.php/pageant/score-board') ?>" <?= $disable ?> class="btn btn-lg btn-success"
                        style="text-transform: uppercase; letter-spacing: 2px; font-size: 15px;">
                            PROCEED 
                            <img src="<?= base_url('assets/icon/440562.png') ?>" height="35">
                        </a>
                   </center>
                    <br>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

<script type="text/javascript">
    function judge(id){
       window.location.href = '<?= base_url('index.php/pageant/judge?id=') ?>' + id;
    }
</script>