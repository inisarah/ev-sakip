<?php 



class Profil extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}

			
		}

	public function index (){
		$this->load->model('m_profil');
		

		$data['user']= $this->m_auth2->get_datauser();
		$data['unit2']= $this->m_profil->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');
		$data['unit3']= $this->m_profil->get_data3($tahun,$periode,$id_unit);
		$data['mandiri']= $this->m_profil->get_pm($tahun,$periode,$id_unit);
		$data['unit4']= $this->m_profil->get_data4($id_unit);

		$this->load->view('templates/header', $data);

		if ($this->session->userdata('id_role')==4)  {
		$this->load->view('v_profil', $data);}
		elseif ($this->session->userdata('id_role')==1)  {
		$this->load->view('v_profil', $data);}else {
		$this->load->view('v_profil2', $data);}

		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


	/*function get_data_user()
    {
    	$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$periode = $this->session->userdata('periode');
        $list = $this->m_profil->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $field) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $field->no_sk;
            $row[] = $field->tgl_sk;
            $row[] = $field->nm_pemilik_risiko;
            $row[] = $field->selera_risiko;
            $row[] = $field->nm_pengelola_risiko;
            $row[] = $field->nm_pengendali_intern;
            $row[] = $field->status_data;
 
            $data[] = $row;
        }
 
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->m_profil->count_all(),
            "recordsFiltered" => $this->m_profil->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);  
    }*/

/*public function pilih (){

		$id_unit =  $this->input->post('id_unit');
		$periode =  $this->input->post('periode');
		$tahun =  $this->input->post('tahun');

		
		$this->session->set_userdata('id_unit', $id_unit);
		$this->session->set_userdata('periode', $periode);
		$this->session->set_userdata('tahun', $tahun);
		
		$url = $_SERVER['HTTP_REFERER'];
		redirect($url);

	}*/

	public function tambah_data (){

		$id_unit 				= $this->input->post('id_unit');
		$tahun 					= $this->input->post('tahun');
		$periode 				= $this->input->post('periode');
		$no_sk 					= $this->input->post('no_sk');
		$tgl_sk 				= $this->input->post('tgl_sk');
		$no_telp 				= $this->input->post('no_telp');
		$nm_pemilik_risiko 		= $this->input->post('nm_pemilik_risiko');
		$nip_pemilik_risiko 	= $this->input->post('nip_pemilik_risiko');
		$selera_risiko 			= $this->input->post('selera_risiko');
		$nm_pengelola_risiko 	= $this->input->post('nm_pengelola_risiko');
		$nip_pengelola_risiko 	= $this->input->post('nip_pengelola_risiko');
		$kontak1 				= $this->input->post('kontak1');
		$nm_pengendali_intern 	= $this->input->post('nm_pengendali_intern');
		$nip_pengendali_intern 	= $this->input->post('nip_pengendali_intern');
		$kontak2 				= $this->input->post('kontak2');
		$upload_sk 				= $_FILES['upload_sk'];
		if ($upload_sk = ''){} else {
			$config['upload_path'] 		= './assets/upload_sk';
			$config['allowed_types'] 	= 'jpg|png|pdf';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('upload_sk')){
				echo "Upload Gagal"; die();
			}
			else
			{
				$upload_sk = $this->upload->data('file_name');
			}
		}

		$data = array(
			'id_unit'				=> $id_unit,
			'tahun'					=> $tahun,
			'periode'				=> $periode,
			'no_sk'					=> $no_sk,
			'tgl_sk'				=> $tgl_sk,
			'no_telp'				=> $no_telp,
			'nm_pemilik_risiko'		=> $nm_pemilik_risiko,
			'nip_pemilik_risiko'	=> $nip_pemilik_risiko,
			'selera_risiko'			=> $selera_risiko,
			'nm_pengelola_risiko'	=> $nm_pengelola_risiko,
			'nip_pengelola_risiko'	=> $nip_pengelola_risiko,
			'kontak1'				=> $kontak1,
			'nm_pengendali_intern'	=> $nm_pengendali_intern,
			'nip_pengendali_intern'	=> $nip_pengendali_intern,
			'kontak2'				=> $kontak2,
			'upload_sk'				=> $upload_sk,

			);

		$this->m_profil->input_data($data, 'ta_profil');
		redirect('/profil/index');
	}




	public function hapus ($id_profil){

		$where = array('id_profil' => $id_profil);
		$this->m_profil->delete_data($where, 'ta_profil');
		redirect ('/profil/index');

	}



	public function update_data (){

		$id_profil 				= $this->input->post('id_profil');
		$no_sk 					= $this->input->post('no_sk');
		$tgl_sk 				= $this->input->post('tgl_sk');
		$no_telp 				= $this->input->post('no_telp');
		$nm_pemilik_risiko 		= $this->input->post('nm_pemilik_risiko');
		$nip_pemilik_risiko 	= $this->input->post('nip_pemilik_risiko');
		$selera_risiko 			= $this->input->post('selera_risiko');
		$nm_pengelola_risiko 	= $this->input->post('nm_pengelola_risiko');
		$nip_pengelola_risiko 	= $this->input->post('nip_pengelola_risiko');
		$kontak1 				= $this->input->post('kontak1');
		$nm_pengendali_intern 	= $this->input->post('nm_pengendali_intern');
		$nip_pengendali_intern 	= $this->input->post('nip_pengendali_intern');
		$kontak2 				= $this->input->post('kontak2');
		$status_data 			= $this->input->post('status_data');
		/*$upload_asersi 				= $_FILES['upload_asersi'];
		if ($upload_asersi = ''){} else {
			$config['upload_path'] 		= './assets/upload_asersi';
			$config['allowed_types'] 	= 'jpg|png|pdf';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('upload_asersi')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$upload_asersi = $this->upload->data('file_name');
			}
		}*/

		$data = array(
			'no_sk'					=> $no_sk,
			'tgl_sk'				=> $tgl_sk,
			'no_telp'				=> $no_telp,
			'nm_pemilik_risiko'		=> $nm_pemilik_risiko,
			'nip_pemilik_risiko'	=> $nip_pemilik_risiko,
			'selera_risiko'			=> $selera_risiko,
			'nm_pengelola_risiko'	=> $nm_pengelola_risiko,
			'nip_pengelola_risiko'	=> $nip_pengelola_risiko,
			'kontak1'				=> $kontak1,
			'nm_pengendali_intern'	=> $nm_pengendali_intern,
			'nip_pengendali_intern'	=> $nip_pengendali_intern,
			'kontak2'				=> $kontak2,
			'status_data'			=> $status_data,
			/*'upload_asersi'			=> $upload_asersi,*/
		);


		$where = array(
				'id_profil' => $id_profil
		);

		$this->m_profil->update_data($where,$data,'ta_profil');
		redirect('/profil/index');	
	}


	public function update_data2 (){

		$id_profil 				= $this->input->post('id_profil');
		$upload_asersi 				= $_FILES['upload_asersi'];
		if ($upload_asersi = ''){} else {
			$config['upload_path'] 		= './assets/upload_asersi';
			$config['allowed_types'] 	= 'jpg|png|pdf';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('upload_asersi')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$upload_asersi = $this->upload->data('file_name');
			}
		}

		$data = array(
			'upload_asersi'			=> $upload_asersi,
		);


		$where = array(
				'id_profil' => $id_profil
		);

		$this->m_profil->update_data($where,$data,'ta_profil');
		redirect('/profil/index');	
	}

	


}

 ?>