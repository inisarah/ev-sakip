<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Tes extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}
		}


	public function index (){
		/*$this->load->model('m_profil');
		$data['unit']= $this->m_profil->get_data();*/
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');
		$data['unit2']= $this->m_home->get_data2();
		$data['unit4']= $this->m_home->get_data4($id_unit);
		
		$this->load->view('templates/header', $data);
		$this->load->view('v_tes');
		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


	

}
