<?php 



class Dok_ev extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}

			
		}

	public function index (){
		$this->load->model('m_dok_ev');
		

		$data['user']= $this->m_auth2->get_datauser();
		$data['unit2']= $this->m_dok_ev->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$data['unit3']= $this->m_dok_ev->get_data3($tahun,$id_unit);
		$data['unit3monev']= $this->m_dok_ev->get_data3monev($tahun);
		$data['unit3monev2']= $this->m_dok_ev->get_data3monev2($tahun);
		$data['unit4']= $this->m_dok_ev->get_data4($id_unit);

		$this->load->view('templates/header', $data);

		if ($this->session->userdata('id_role')==1)  {
		$this->load->view('v_dok_ev2', $data);}
		else {
		$this->load->view('v_dok_ev', $data);}

		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


	



public function update_data (){

		$id_unit 				= $this->input->post('id_unit');
		$tahun 					= $this->input->post('tahun');
		$id_dok_ev 				= $this->input->post('id_dok_ev');
		$status_data1 			= $this->input->post('status_data1');

		$data = array(
			'status_data1'			=> $status_data1,
		);


		$where = array(
				'id_dok_ev' => $id_dok_ev
		);

		$this->m_dok_ev->update_data($where,$data,'ta_dok_ev');
		redirect('/dok_ev/index');	
	}


	public function update_data2 (){

		$id_dok_ev 				= $this->input->post('id_dok_ev');
		$lap_ev 				= $_FILES['lap_ev'];
		if ($lap_ev = ''){} else {
			$config['upload_path'] 		= './assets/dok_ev';
			$config['allowed_types'] 	= 'jpg|png|pdf|xlsx|docx';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('lap_ev')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$lap_ev = $this->upload->data('file_name');
			}
		}

		$data = array(
			'lap_ev'			=> $lap_ev,
		);


		$where = array(
				'id_dok_ev' => $id_dok_ev
		);

		$this->m_dok_ev->update_data($where,$data,'ta_dok_ev');
		redirect('/dok_ev/index');	
	}



	public function update_data3 (){

		$id_dok_ev 				= $this->input->post('id_dok_ev');
		$ba_ev 				= $_FILES['ba_ev'];
		if ($ba_ev = ''){} else {
			$config['upload_path'] 		= './assets/dok_ev';
			$config['allowed_types'] 	= 'jpg|png|pdf|xlsx|docx';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('ba_ev')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$ba_ev = $this->upload->data('file_name');
			}
		}

		$data = array(
			'ba_ev'			=> $ba_ev,
		);


		$where = array(
				'id_dok_ev' => $id_dok_ev
		);

		$this->m_dok_ev->update_data($where,$data,'ta_dok_ev');
		redirect('/dok_ev/index');	
	}

	


}

 ?>