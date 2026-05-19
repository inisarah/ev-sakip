<?php 

class Hasil extends CI_Controller {


	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}
		}


	public function index (){
		
		$data['user']= $this->m_auth2->get_datauser();
		$this->load->model('m_hasil');
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');
		$data['penilaian_mandiri']= $this->m_hasil->join_data('ta_pm','ref_aspek','ta_pm.id_aspek=ref_aspek.id_aspek');
		$data['evaluasi']= $this->m_evmr->join_data('ta_evmr','ta_pm','ta_evmr.id_pm=ta_pm.id_pm','ref_aspek','ta_evmr.id_aspek=ref_aspek.id_aspek');
		$data['subkomponen']= $this->m_hasil->join_data('ref_subkomponen','ref_komponen','ref_subkomponen.id_komponen=ref_komponen.id_komponen');

		$data['mandiri']= $this->m_hasil->get_data4($tahun,$periode,$id_unit);
		$data['evaluasi2']= $this->m_hasil->get_data3($tahun,$periode,$id_unit);
		$data['unit2']= $this->m_hasil->get_data2();
		$data['komponen2']= $this->m_hasil->get_data5();
		$data['unit4']= $this->m_hasil->get_data6($id_unit);
		$data['sum1']= $this->m_hasil->get_sum1($tahun,$periode,$id_unit);
		$data['sum2']= $this->m_hasil->get_sum2($tahun,$periode,$id_unit);
		$data['sum3']= $this->m_hasil->get_sum3($tahun,$periode,$id_unit);
		$data['sum4']= $this->m_hasil->get_sum4($tahun,$periode,$id_unit);
		$data['sum1ev']= $this->m_hasil->get_sum1ev($tahun,$periode,$id_unit);
		$data['sum2ev']= $this->m_hasil->get_sum2ev($tahun,$periode,$id_unit);
		$data['sum3ev']= $this->m_hasil->get_sum3ev($tahun,$periode,$id_unit);
		$data['sum4ev']= $this->m_hasil->get_sum4ev($tahun,$periode,$id_unit);
		$data['bobot1']= $this->m_hasil->get_bobot1();
		$data['bobot2']= $this->m_hasil->get_bobot2();
		$data['bobot2a']= $this->m_hasil->get_bobot2a($tahun,$periode,$id_unit);
		$data['bobot3']= $this->m_hasil->get_bobot3();
		$data['bobotall']= $this->m_hasil->get_bobotall();
		
		$this->load->view('templates/header', $data);
		$this->load->view('v_hasil', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


}

 ?>