<?php 

class Pb extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}
		}

	public function index (){
		$this->load->model('m_pb');
		
		$data['user']= $this->m_auth2->get_datauser();
		$data['combo_box']= $this->m_pb->get_data();
		$data['unit2']= $this->m_pb->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');
		$data['pemantauan']= $this->m_pb->get_data3($tahun,$periode,$id_unit);
		$data['pemantauan2']= $this->m_pb->get_data4($tahun,$periode,$id_unit);
		$data['unit4']= $this->m_pb->get_data5($id_unit);

		$this->load->view('templates/header', $data);

		if ($this->session->userdata('id_role')==4)  {
		$this->load->view('v_pb', $data);}
		elseif ($this->session->userdata('id_role')==1)  {
		$this->load->view('v_pb', $data);}
		elseif ($this->session->userdata('id_role')==5)  {
		$this->load->view('v_pb2', $data);}else {
		$this->load->view('v_pb2', $data);}	

		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


	public function tambah_data (){

		$id_pb					= $this->input->post('id_pb[]');
		$id_evmr				= $this->input->post('id_evmr[]');
		$id_aspek				= $this->input->post('id_aspek[]');
		$tahun 					= $this->input->post('tahun[]');
		$periode 				= $this->input->post('periode[]');
		$id_unit 				= $this->input->post('id_unit[]');
		$id_komponen 			= $this->input->post('id_komponen[]');
		$id_subkomponen 		= $this->input->post('id_subkomponen[]');
		
		$data = array();
		$index = 0;
		foreach($id_evmr as $idevmr)
		{
			array_push($data, array(
			'id_pb'					=> $id_pb[$index],
			'id_evmr'				=> $idevmr,	
			'id_aspek'				=> $id_aspek[$index],
			'tahun'					=> $tahun[$index],
			'periode'				=> $periode[$index],
			'id_unit'				=> $id_unit[$index],
			'id_komponen'			=> $id_komponen[$index],
			'id_subkomponen'		=> $id_subkomponen[$index],
			));
			$index++;
			}

		$this->m_pb->insert_batch($data);
		redirect('/pb/index');
	}




	public function hapus ($id_pb){

		$where = array('id_pb' => $id_pb);
		$this->m_pb->delete_data($where, 'ta_pb');
		redirect ('/pb/index');

	}



	public function update_data (){

		$id_pb					= $this->input->post('id_pb');
		$uraian_renaksi 		= $this->input->post('uraian_renaksi');
		$target_tw1 			= $this->input->post('target_tw1');
		$target_tw2 			= $this->input->post('target_tw2');
		$target_tw3 			= $this->input->post('target_tw3');
		$target_tw4 			= $this->input->post('target_tw4');
		

		$data = array(
			'id_pb'					=> $id_pb,
			'uraian_renaksi'		=> $uraian_renaksi,
			'target_tw1'			=> $target_tw1,
			'target_tw2'			=> $target_tw2,
			'target_tw3'			=> $target_tw3,
			'target_tw4'			=> $target_tw4,
		);


		$where = array(
				'id_pb' => $id_pb
		);

		$this->m_pb->update_data($where,$data,'ta_pb');
		redirect('/pb/index');	
	}

	public function update_data2 (){

		$id_pb					= $this->input->post('id_pb');
		$realisasi_tw1 			= $this->input->post('realisasi_tw1');
		$realisasi_tw2 			= $this->input->post('realisasi_tw2');
		$realisasi_tw3 			= $this->input->post('realisasi_tw3');
		$realisasi_tw4 			= $this->input->post('realisasi_tw4');
		$link_bukti 			= $this->input->post('link_bukti');
		$ket_realisasi 			= $this->input->post('ket_realisasi');
		

		$data = array(
			'id_pb'					=> $id_pb,
			'realisasi_tw1'			=> $realisasi_tw1,
			'realisasi_tw2'			=> $realisasi_tw2,
			'realisasi_tw3'			=> $realisasi_tw3,
			'realisasi_tw4'			=> $realisasi_tw4,
			'link_bukti'			=> $link_bukti,
			'ket_realisasi'			=> $ket_realisasi,
		);


		$where = array(
				'id_pb' => $id_pb
		);

		$this->m_pb->update_data2($where,$data,'ta_pb');
		redirect('/pb/index');	
	}

	public function update_status_data (){

		$id_pb					= $this->input->post('id_pb');
		$status_data3 			= $this->input->post('status_data3');
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');

		$data = array(
			'id_pb'					=> $id_pb,
			'status_data3'			=> $status_data3,
		
		);

		$where = array(
				'id_pb' => $id_pb,
				'tahun' => $tahun,
				'periode' => $periode,
				'id_unit' => $id_unit,
				
		);


		$this->m_pb->update_status_data($where,$data,'ta_pb');
		redirect('/pb/index');	
	}

	public function update_status_data2 (){
		$id_pb					= $this->input->post('id_pb');
		$status_data4 			= $this->input->post('status_data4');
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');

		$data = array(
			'id_pb'					=> $id_pb,
			'status_data4'			=> $status_data4,
		
		);

		$where = array(
				'id_pb' => $id_pb,
				'tahun' => $tahun,
				'periode' => $periode,
				'id_unit' => $id_unit,
				
		);

		$this->m_pb->update_status_data2($where,$data,'ta_pb');
		redirect('/pb/index');	
	}


}

 ?>