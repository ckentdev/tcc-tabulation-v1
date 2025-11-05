<div id="page-wrapperx">
    <div class="container-fluid">
        <div style="color: #fff">

            <?php 
            if(isset($_GET['w'])){


$winner = $this->input->get('w', true);
$loser = $this->input->get('l', true);
$round = $this->input->get('r', true);
$id = $this->input->get('u', true);
$versusId = $this->input->get('v', true);
$btype = $this->input->get('t', true);

$rid = $this->db->where('vr_gametype', 'upper-bracket');
$rid = $this->db->where('vr_gameid', $id);
$rid = $this->db->get('t_versus');
$rid_rw = $rid->row();

if($rid->num_rows() == 1){ 
    $data = array(
        'vr_team2' => $winner
    );

    $winner_data = array('vr_winner' => $winner);
    $update_winner = $this->db->where('vr_id', $versusId);
    $update_winner = $this->db->update('t_versus', $winner_data);

    // Update
    $this->db->where('vr_gameid', $id);
    $this->db->update('t_versus', $data);
    print_r($data);
}else{
    if($btype == "lower"){
        $btype = $btype;
    }else{
        $btype = '';
    }
    $data = array(
        'vr_team1' => $winner,
        'vr_team2' => 0,
        'vr_winner' => 0,
        'vr_gametype' => 'upper-bracket',
        'vr_gameid' => $id,
        'vr_round' => $round + 1,
        'vr_uniq' => 'Round' . $round,
        'vr_gameround' => $btype
    );

    $winner_data = array('vr_winner' => $winner);
    $update_winner = $this->db->where('vr_id', $versusId);
    $update_winner = $this->db->update('t_versus', $winner_data);

    $this->db->insert('t_versus', $data);
    
}

$lose = $this->db->where('vr_gametype', 'lower-bracket');
$lose = $this->db->where('vr_gameid', $id);
$lose = $this->db->get('t_versus');
$lose_rw = $lose->row();

if($lose->num_rows() == 1){
    $data = array(
        'vr_team2' => $loser
    );
    // Update

    $this->db->where('vr_gameid', $id);
    $this->db->where('vr_gametype', 'lower-bracket');
    $this->db->update('t_versus', $data);
    print_r($data);
}else{

    if($btype == "lower"){
        $btype = $btype;
    }else{
        $btype = '';
    }

    $data = array(
        'vr_team1' => $loser,
        'vr_team2' => 0,
        'vr_winner' => 0,
        'vr_gametype' => 'lower-bracket',
        'vr_gameid' => $id,
        'vr_round' => $round + 1,
        'vr_uniq' => 'Round' . $round,
        'vr_gameround' => $btype
    );

    $this->db->insert('t_versus', $data);
}
//header('Location:' . base_url('index.php/home/brackets'));
}
?>
    <div class="row">
        <div class="container-fuild">
            <div class="col-md-3">
                Round 1
                <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 1);
                    $rs = $this->db->where('vr_gameround', '');
                    $rs = $this->db->where('vr_gametype', 'elimination');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $trw2->tm_name ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
            </div>
            <div class="col-md-3">
                Round 2
                <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 2);
                    $rs = $this->db->where('vr_gameround', '');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_winner_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_winner_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_winner_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
            </div>
            <div class="col-md-3">
                Round 3
                <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 3);
                    $rs = $this->db->where('vr_gameround', '');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");8
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_winner_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_winner_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_winner_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
            </div>
            <div class="col-md-3">
                Round 4
                <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 4);
                    $rs = $this->db->where('vr_gameround', '');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_winner_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_winner_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_winner_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
            </div>
            <div class="col-md-12">
                Round 5
                <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 5);
                    $rs = $this->db->where('vr_gameround', '');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_winner_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_winner_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_winner_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>

        <br>
         <div class="row">
            <div class="container-fuild">
                <hr>
                <h1>LOWER BRACKETS</h1>
                <!-- <div class="col-md-3">
                    Round 1
                    <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 1);
                    $rs = $this->db->where('vr_gametype', 'lower-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=xxx') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table> -->
                </div>
                 <div class="col-md-3">
                    Round 2
                    <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 2);
                    $rs = $this->db->where('vr_gametype', 'lower-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=lower') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
                </div>
                <div class="col-md-3">
                    Round 3
                    <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 3);
                    $rs = $this->db->where('vr_gameround', 'lower');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=lower') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
                <hr>
                    Round 3
                    <table class="table"  style="display: none"> 
                    <?php
                    $rs = $this->db->where('vr_round', 3);
                    $rs = $this->db->where('vr_gameround', 'lower');
                    $rs = $this->db->where('vr_gametype', 'lower-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=lower') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
                </div>
                <div class="col-md-3">
                    Round 4
                    <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 4);
                    $rs = $this->db->where('vr_gameround', 'lower');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=lower') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
                </div>

                <div class="col-md-3">
                    Round 5
                    <table class="table">
                    <?php
                    $rs = $this->db->where('vr_round', 5);
                    $rs = $this->db->where('vr_gameround', 'lower');
                    $rs = $this->db->where('vr_gametype', 'upper-bracket');
                    $rs = $this->db->get('t_versus');
                    $num = 1;
                    foreach($rs->result() as $rw){
                        $team_1 = $rw->vr_team1;
                        $team_2 = $rw->vr_team2;
                        $winnerid = $rw->vr_winner;

                        $team1 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_1'");
                        $team2 = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$team_2'");

                        $trw1 = $team1->row();
                        $trw2 = $team2->row();

                        $winner_name = "";
                        if($winnerid != 0){
                            $winner = $this->db->query("SELECT * FROM t_teams WHERE tm_id = '$winnerid'");
                            $wrw = $winner->row();
                            $winner_name = $wrw->tm_name;
                        }

                        $team_loser_2 = "<i>--</i>";
                        if($team2->num_rows() != 0){
                            $team_loser_2 = $trw2->tm_name;
                        }
                        ?>
                        <tr onclick="window.location.href = '<?= base_url('index.php/home/brackets?w=' . $team_1 . '&l=' . $team_2 . '&r=' . $rw->vr_round . '&u=' . $rw->vr_uniq . '&v=' . $rw->vr_id . '&t=lower') ?>'">
                            <td><?= $num ?>.</td>
                            <td><?= $trw1->tm_name ?></td>
                            <td>VS</td>
                            <td><?= $team_loser_2 ?></td>
                            <td><span class="label label-success"><?= $winner_name ?></span></td>
                        </tr>
                        <?php
                        $num++;
                    }
                    ?>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

