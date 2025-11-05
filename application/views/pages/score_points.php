

<div id="page-wrapperx">
s
    <div class="container-fluid">
        <div class="panel panel-danger" style="border: 0; margin-top: 20px;">
            <div class="panel-heading" style="background: url('<?= base_url('assets') ?>/img/download1.png') no-repeat top left; border-radius: 1px; padding: 8px; background-color:#D52818; border-bottom: 5px solid #97180D; color: #fff; letter-spacing: 2px; margin: 0">
                asd
            </div>
            <div class="panel-body" style="color: #000; background: url('<?= base_url('assets') ?>/img/card.jpg') no-repeat bottom right; background-size: cover;">
                
                <img src="<?= base_url('assets') ?>/img/logos/mobile-legends-logo.png"  height="55"> 
                <h4><b style="font-family: 'Nunito', sans-serif;">E-SPORTS</b></h4>
                <p>Kent Russell N. Casiño</p>
            </div>
        </div>

        <div class="panel panel-danger" style="border: 0;">
            <div class="panel-body" style="color: #000; padding-left: 5px; padding-right: 5px; font-family: 'Nunito', sans-serif;  padding-bottom: 0;">
                <b style="font-size: 16px; text-transform: uppercase; margin-left: 10px">
                    <img src="<?= base_url('assets') ?>/img/versus.png"  height="45">  
                    Team Vesus
                </b><br><br>
                <table class="table">
                    <tr>
                        <th><center>asdasdadsada</center></th>
                        <th><center>#</center></th>
                        <th><center>asdasdadsada</center></th>
                    </tr>
                    <tbody>
                        <tr>
                            <td><center><img src="<?= base_url('assets') ?>/img/logos/ccjps.png"  height="75"></center></td>
                            <td><center><br><b>VERSUS</b></center></td>
                            <td><center><img src="<?= base_url('assets') ?>/img/logos/blis.png"  height="75"></center></td>
                        </tr>
                        <tr>
                            <td><center><h3><b id="team_1">0</b></h3></center></td>
                            <td><center><h3>-</h3></center></td>
                            <td><center><h3><b id="team_2">3</b></h3></center></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <style type="text/css">
            td{ padding-bottom: 0; }
        </style>
        <div class="panel panel-danger" style="border: 0;">
            <div class="panel-body" style="color: #000; padding-left: 5px; padding-right: 5px; font-family: 'Nunito', sans-serif; padding-bottom: 0; padding-top: 0; height: 65px;">
                <table class="table" style="border-color: #fff;">
                    <tbody>
                        <tr >
                            <td>
                                <center>
                                    <button onclick="pointsT1('minus')" class="btn btn-lg btn-danger"><span class="fa fa-minus"></span></button>
                                    <button onclick="pointsT1('add')" class="btn btn-lg btn-success"><span class="fa fa-plus"></span></button>
                                </center>
                            </td>
                            <td><center><h4>-</h4></center></td>
                            <td>
                                <center>
                                    <button onclick="pointsT2('minus')" class="btn btn-lg btn-danger"><span class="fa fa-minus"></span></button>
                                    <button onclick="pointsT2('add')" class="btn btn-lg btn-success"><span class="fa fa-plus"></span></button>
                                </center>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel panel-danger" style="border: 0;">
            <div class="panel-body" style="color: #000; padding-left: 5px; padding-right: 5px; font-family: 'Nunito', sans-serif; padding-bottom: 0; padding-top: 10px;"><b style="font-size: 16px; text-transform: uppercase; margin-left: 5px">
                    <img src="<?= base_url('assets') ?>/img/winner.png"  height="45">  
                    SET WINNER TEAM
                </b><hr>
                <a href="#" style="letter-spacing: 1px; margin-right: 18px;  width: 100%; background-color: #453F4A; border-bottom: 5px solid #2D2A31; margin-bottom: 5px; font-size: 12px; font-family: verdana;" class="btn btn-danger btn-kent">
                    <div class="pull-left">
                        <img src="<?= base_url('assets') ?>/img/logos/ccjps.png" height="55"> Records Administration Facility
                    </div>
                </a>
                <a href="#" style="letter-spacing: 1px; margin-right: 18px;  width: 100%; background-color: #453F4A; border-bottom: 5px solid #2D2A31; margin-bottom: 10px; font-size: 12px; font-family: verdana;" class="btn btn-danger btn-kent">
                    <div class="pull-left">
                        <img src="<?= base_url('assets') ?>/img/logos/blis.png" height="55"> Records Administration Facility
                    </div>
                </a>
            </div>
        </div>
     </div>
</div>

<script type="text/javascript">
    let points_t1 = document.getElementById('team_1');
    let points_t2 = document.getElementById('team_2');


    function pointsT1(type){
        $.ajax({
            type: "POST",
            data: {'points': 1},
            url: '<?= base_url('index.php/api/game-points') ?>',
            success: function(response){
               if(type === "minus"){
                    if(Number(points_t1.innerHTML) > 0){
                         points_t1.innerHTML = Number(points_t1.innerHTML) - 1;
                    }
                }else{
                    points_t1.innerHTML = Number(points_t1.innerHTML) + 1;
                }
            }
        });
    }

    function pointsT2(type){
        $.ajax({
            type: "POST",
            data: {'points': 1},
            url: '<?= base_url('index.php/api/game-points') ?>',
            success: function(response){
                if(type === "minus"){
                    if(Number(points_t2.innerHTML) > 0){
                         points_t2.innerHTML = Number(points_t2.innerHTML) - 1;
                    }
                }else{
                    points_t2.innerHTML = Number(points_t2.innerHTML) + 1;
                }
            }
        });
    }
</script>