<?php

class Home extends CI_Controller{

	public function index(){
		header('location: ' . base_url('index.php/pageant/judge'));
		/*$this->load->view('header/header');
		$this->load->view('pages/score_card');
		$this->load->view('header/footer');*/
	}

	public function points(){
		$this->load->view('header/header');
		$this->load->view('pages/score_points');
		$this->load->view('header/footer');
	}

	public function brackets(){
		$this->load->view('header/header');
		$this->load->view('pages/score_brackets');
		$this->load->view('header/footer');
	}
}