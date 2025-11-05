<div id="page-wrapperx" style="background-color: #fff;">

    <div class="container-fluid">
        <h1 style="color: #000; font-weight: bolder; font-family: 'Arial Black'" id="clock-time" sty>
        </h1>        
        <div class="panel panel-danger" style="border: 0; margin-top: 20px;">
            <div class="panel-heading" style="background: url('<?= base_url('assets') ?>/img/download1.png') no-repeat top left; border-radius: 1px; padding: 8px; background-color:#D52818; border-bottom: 5px solid #97180D; color: #fff; letter-spacing: 2px; margin: 0">
                <!--  <b style="letter-spacing: 2px; text-transform: uppercase;">JUDGE :  <?= $judge_name[$_SESSION['judge'] - 1] ?></b> -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a data-toggle="tab" href="#home">
                                <h3>
                                    <b style="color: #e74c3c">
                                        <img src="<?= base_url('assets/it.png') ?>" height="85">
                                    </b>
                                </h3>
                            </a>
                        </li>
                        <li class="active">
                            <a data-toggle="tab" href="#home">
                                <h3>
                                    <b style="color: #e74c3c">
                                        <img src="<?= base_url('assets/bsit.png') ?>" height="85">
                                    </b>
                                </h3>
                            </a>
                        </li>
                        <li class="active">
                            <a data-toggle="tab" href="#home">
                                <h3>
                                    <b style="color: #e74c3c">
                                        <img src="<?= base_url('assets/tcc_seal.png') ?>" height="85">
                                    </b>
                                </h3>
                            </a>
                        </li>
						<li class="active">
							<a data-toggle="tab" href="#home">
								<h3>
									<b style="color: #e74c3c">
										<img src="<?= base_url('assets/lnk-logo.png') ?>" height="85">
									</b>
								</h3>
							</a>
						</li>
						<li class="active">
							<a data-toggle="tab" href="#home">
								<h3>
									<b style="color: #e74c3c">
										<img src="<?= base_url('assets/logo-3.png') ?>" height="85">
									</b>
								</h3>
							</a>
						</li>
                    </ul>

                    <div class="tab-content">
                        <div id="home" class="tab-pane fade in active">
                            <div class="table-responsive" id="display_female">

                            </div>
                        </div>
                        <div id="menu1" class="tab-pane fade">
                            <div class="table-responsive" id="display_male">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span style="display: none;" id="status"></span>
        <span style="display: none;" id="config"></span>
    </div>
</div>

<script type="text/javascript">
    function isNumber(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode == 46) {
            //Check if the text already contains the . character
            if (txt.value.indexOf('.') === -1) {
                return true;
            } else {
                return false;
            }
        } else {
            if (charCode > 31 &&
                (charCode < 48 || charCode > 57))
                return false;
        }
        return true;
    }



    myInterval = setInterval(loading, 1000);

    function loading() {
        $("#status").load("<?= base_url('.app.php') ?>");
        $("#config").load("<?= base_url('.config.php') ?>");
        var status = document.getElementById("status").innerHTML;
        var config = document.getElementById("config").innerHTML;
        if (status == 99) {
            criteria_female(config);
            criteria_male(config);
        }
    }

    function criteria_female(id) {
        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/display') ?>',
            data: {
                'criteria': id
            },
            success: function(response) {
                $('#display_female').html(response);
                if (id == 6) {
                    window.scrollBy(0, 500);
                }
            }
        });
    }

    function criteria_male(id) {
        $.ajax({
            type: 'POST',
            url: '<?= base_url('index.php/pageant/display_male') ?>',
            data: {
                'criteria': id
            },
            success: function(response) {
                $('#display_male').html(response);
                if (id == 6) {
                    window.scrollBy(0, 500);
                }
            }
        });
    }

    function showTime() {
        var date = new Date();
        var h = date.getHours(); // 0 - 23
        var m = date.getMinutes(); // 0 - 59
        var s = date.getSeconds(); // 0 - 59
        var session = "AM";

        if (h == 0) {
            h = 12;
        }

        if (h > 12) {
            h = h - 12;
            session = "PM";
        }

        h = (h < 10) ? "0" + h : h;
        m = (m < 10) ? "0" + m : m;
        s = (s < 10) ? "0" + s : s;

        var time = h + ":" + m + ":" + s + " " + session;
        document.getElementById("clock-time").innerText = time;

        setTimeout(showTime, 1000);

    }

    showTime();
</script>
