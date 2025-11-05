<?php 

class Pageant extends CI_Controller{
	
	public function tools(){
		$this->load->view('header/header');
		$this->load->view('pages/pageant/tools');
		$this->load->view('header/footer');
	}

	public function itools(){
		// $status = "<?php $" . "status='" . 99 . "'; " . "echo $" . "status;" . ";
		$status = "<?php $" . "status='" . 99 . "'; " . "echo $" . "status;" . " ?>";
		file_put_contents('.app.php', $status);

		$config = "<?php $" . "config='" . $this->input->post('criteria', true) . "'; " . "echo $" . "config;" . " ?>";
		file_put_contents('.config.php', $config);
	}

	public function score_board(){
		$this->load->view('header/header');
		$this->load->view('pages/pageant/score_board');
		$this->load->view('header/footer');
	}

	public function points(){
		if(isset($_POST['candidate'])){
			if(!empty($this->input->post('score', true))){
				$data = array(
					'pt_candidate' => $this->input->post('candidate', true),
					'pt_criteria' => $this->input->post('criteria', true),
					'pt_points' => $this->input->post('score', true),
					'pt_rounds' => $this->input->post('round', true),
					'pt_judgeid' => $_SESSION['judge'],
					'pt_categories' => $this->input->post('category', true),
				);

				$verify = $this->db->where('pt_candidate', $this->input->post('candidate', true));
				$verify = $this->db->where('pt_criteria', $this->input->post('criteria', true));
				$verify = $this->db->where('pt_rounds', $this->input->post('round', true));
				$verify = $this->db->where('pt_judgeid', $_SESSION['judge']);
				$verify = $this->db->where('pt_categories', $this->input->post('category', true));
				$verify = $this->db->get('t_points');

				if($verify->num_rows() != 0){
					$this->db->where('pt_candidate', $this->input->post('candidate', true));
					$this->db->where('pt_criteria', $this->input->post('criteria', true));
					$this->db->where('pt_rounds', $this->input->post('round', true));
					$this->db->where('pt_judgeid', $_SESSION['judge']);
					$this->db->where('pt_categories', $this->input->post('category', true));
					$this->db->update('t_points', $data);
				}else{
					$this->db->insert('t_points', $data);
				}

			}
		}
	}

	public function display(){
		$this->load->view('pages/pageant/criteria/female/criteria_0' . $this->input->post('criteria', true));
		$Write = "<?php $" . "status='" . 0 . "'; " . "echo $" . "status;" . " ?>";
		file_put_contents('.app.php', $Write);
	}

	public function display_male(){		
		$this->load->view('pages/pageant/criteria/male/criteria_0' . $this->input->post('criteria', true));
		$Write = "<?php $" . "status='" . 0 . "'; " . "echo $" . "status;" . " ?>";
		file_put_contents('.app.php', $Write);
	}

	public function print(){
		$this->load->view('header/header');
		$this->load->view('pages/pageant/print');
		$this->load->view('header/footer');
	}

	public function print_mod(){
		$this->load->view('header/header');
		$this->load->view('pages/pageant/print_mod');
		$this->load->view('header/footer');
	}

	public function judge(){
		$this->load->view('header/header');
		$this->load->view('pages/pageant/judge');
		$this->load->view('header/footer');
	}
} 