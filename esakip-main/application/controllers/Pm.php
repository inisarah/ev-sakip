<?php 

class Pm extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}
		}

	public function index (){
		$this->load->model('m_pm');
		
		$data['user']= $this->m_auth2->get_datauser();
		$data['unit2']= $this->m_dokumen->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		/*$periode = $this->session->userdata('periode');*/
		$data['mandiri']= $this->m_pm->get_data3($tahun,$id_unit);
		$data['mandiri0']= $this->m_pm->get_data30($tahun,$id_unit);
		$data['sub1ai']= $this->m_pm->get_datasub1ai($tahun,$id_unit);
		$data['sub1a']= $this->m_pm->get_datasub1a($tahun,$id_unit);
		$data['sub1bi']= $this->m_pm->get_datasub1bi($tahun,$id_unit);
		$data['sub1b']= $this->m_pm->get_datasub1b($tahun,$id_unit);
		$data['sub1ci']= $this->m_pm->get_datasub1ci($tahun,$id_unit);
		$data['sub1c']= $this->m_pm->get_datasub1c($tahun,$id_unit);
		$data['sub2ai']= $this->m_pm->get_datasub2ai($tahun,$id_unit);
		$data['sub2a']= $this->m_pm->get_datasub2a($tahun,$id_unit);
		$data['sub2bi']= $this->m_pm->get_datasub2bi($tahun,$id_unit);
		$data['sub2b']= $this->m_pm->get_datasub2b($tahun,$id_unit);
		$data['sub2ci']= $this->m_pm->get_datasub2ci($tahun,$id_unit);
		$data['sub2c']= $this->m_pm->get_datasub2c($tahun,$id_unit);
		$data['sub3ai']= $this->m_pm->get_datasub3ai($tahun,$id_unit);
		$data['sub3a']= $this->m_pm->get_datasub3a($tahun,$id_unit);
		$data['sub3bi']= $this->m_pm->get_datasub3bi($tahun,$id_unit);
		$data['sub3b']= $this->m_pm->get_datasub3b($tahun,$id_unit);
		$data['sub3ci']= $this->m_pm->get_datasub3ci($tahun,$id_unit);
		$data['sub3c']= $this->m_pm->get_datasub3c($tahun,$id_unit);
		$data['sub4ai']= $this->m_pm->get_datasub4ai($tahun,$id_unit);
		$data['sub4a']= $this->m_pm->get_datasub4a($tahun,$id_unit);
		$data['sub4bi']= $this->m_pm->get_datasub4bi($tahun,$id_unit);
		$data['sub4b']= $this->m_pm->get_datasub4b($tahun,$id_unit);
		$data['sub4ci']= $this->m_pm->get_datasub4ci($tahun,$id_unit);
		$data['sub4c']= $this->m_pm->get_datasub4c($tahun,$id_unit);
		$data['kom1']= $this->m_pm->get_datakom1($tahun,$id_unit);
		$data['kom2']= $this->m_pm->get_datakom2($tahun,$id_unit);
		$data['kom3']= $this->m_pm->get_datakom3($tahun,$id_unit);
		$data['kom4']= $this->m_pm->get_datakom4($tahun,$id_unit);
		$data['komp']= $this->m_pm->get_datakom($tahun,$id_unit);
		$data['sub']= $this->m_pm->get_datasub($tahun,$id_unit);
		$data['kri']= $this->m_pm->get_datakrit($tahun,$id_unit);
		$data['sumkom']= $this->m_pm->get_datasumkom($tahun,$id_unit);
		$data['loadtu']= $this->m_pm->get_load($tahun,$id_unit);

		$data['unit4']= $this->m_pm->get_data4($id_unit);
		
		$this->load->view('templates/header', $data);

		
		$this->load->view('v_pm', $data);

		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}



		public function insert_pm (){

		
		$id_unit 				= $this->session->userdata('id_unit');
		$tahun 					= $this->session->userdata('tahun');
		

		

		$this->m_pm->insert_pm($tahun,$id_unit);
		redirect('/pm/index');
	}


	public function update_data (){

		$id_pm 					= $this->input->post('id_pm');
		$bobot					= $this->input->post('bobot');
		$jawaban1 				= $this->input->post('jawaban1');
		$jawaban2 				= $this->input->post('jawaban2');
		$jawaban3 				= $this->input->post('jawaban3');
		$jawaban4 				= $this->input->post('jawaban4');
		$pilihan				= $this->input->post('pilihan_jawaban');
		$uraian_jawaban1 		= $this->input->post('uraian_jawaban1');
		$link_bukti 			= $this->input->post('link_bukti');
		$link_bukti3 			= $this->input->post('link_bukti3');
		$jawab					= 0;
		
		if($pilihan == 1){$jawab  = $jawaban1*$bobot;}
		else if ($pilihan == 2) {$jawab = $jawaban2*$bobot;} 
		else if ($pilihan == 3) {$jawab = $jawaban3*$bobot;} 
		else{$jawab = $jawaban4*$bobot;} 

		$data = array(
			'id_pm'					=> $id_pm,
			'jawaban1'				=> $jawab,
			'uraian_jawaban1'		=> $uraian_jawaban1,
			'link_bukti'			=> $link_bukti,
			'link_bukti3'			=> $link_bukti3,
		);


		$where = array(
				'id_pm' => $id_pm
		);

		$result = $this->m_pm->update_data($where,$data,'ta_pm');

	}

	public function update_data2 (){

		$id_pm0 				= $this->input->post('id_pm0');
		$jawaban0				= $this->input->post('jawaban0');
		$uraian_jawaban0		= $this->input->post('uraian_jawaban0');
		$link_bukti0			= $this->input->post('link_bukti0');
		$link_bukti03			= $this->input->post('link_bukti03');
		

		$data = array(
			'id_pm0'				=> $id_pm0,
			'jawaban0'				=> $jawaban0,
			'uraian_jawaban0'		=> $uraian_jawaban0,
			'link_bukti0'			=> $link_bukti0,
			'link_bukti03'			=> $link_bukti03,
		);


		$where = array(
				'id_pm0' => $id_pm0
		);

		$this->m_pm->update_data($where,$data,'ta_pm0');
	}

	
	public function upload_bukti (){

		$id_pm 				= $this->input->post('id_pm');
		$link_bukti2 		= $_FILES['link_bukti2'];
		if ($link_bukti2 = ''){} else {
			$config['upload_path'] 		= './assets/bukti_pm';
			$config['allowed_types'] 	= 'jpg|png|pdf|xlsx|docx';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('link_bukti2')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$link_bukti2 = $this->upload->data('file_name');
			}
		}

		$data = array(
			'link_bukti2'			=> $link_bukti2,
		);


		$where = array(
				'id_pm' => $id_pm
		);

		$this->m_pm->update_data($where,$data,'ta_pm');
		redirect('/pm/index');	
	}

	public function upload_bukti0 (){

		$id_pm0 			= $this->input->post('id_pm0');
		$link_bukti02 		= $_FILES['link_bukti02'];
		if ($link_bukti02 = ''){} else {
			$config['upload_path'] 		= './assets/bukti_pm';
			$config['allowed_types'] 	= 'jpg|png|pdf|xlsx|docx';

			$this->load->library('upload', $config);
			if ( ! $this->upload->do_upload('link_bukti02')){
					echo "Upload Gagal"; die();
			}
			else
			{
				$link_bukti02 = $this->upload->data('file_name');
			}
		}

		$data = array(
			'link_bukti02'			=> $link_bukti02,
		);


		$where = array(
				'id_pm0' => $id_pm0
		);

		$this->m_pm->update_data($where,$data,'ta_pm0');
		redirect('/pm/index');	
	}


	public function excel(){
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$data['mandiri']= $this->m_pm->get_data3($tahun,$id_unit);
		$data['mandiri0']= $this->m_pm->get_data30($tahun,$id_unit);
		$data['mandiri00']= $this->m_pm->get_data300($tahun,$id_unit);
		$data['mandiri000']= $this->m_pm->get_datasumkom($tahun,$id_unit);

		require(APPPATH. 'PHPExcel-1.8/Classes/PHPExcel.php');
		require(APPPATH. 'PHPExcel-1.8/Classes/PHPExcel/Writer/Excel2007.php');

		$object = new PHPExcel();


		$object->getProperties()->setCreator("Aplikasi EvSAKIP");
		$object->getProperties()->setLastModifiedBy("Aplikasi EvSAKIP");
		$object->getProperties()->setTitle("Penilaian Mandiri SAKIP - EvSAKIP");

		$object->setActiveSheetIndex(0);

		$object->getActiveSheet()->setCellValue('A1', 'No');
		$object->getActiveSheet()->setCellValue('B1', 'Komponen/ Subkomponen/ Kriteria');
		$object->getActiveSheet()->setCellValue('C1', 'Bobot');
		$object->getActiveSheet()->mergeCells('D1:E1');
		$object->getActiveSheet()->setCellValue('D1', 'Keberadaan, Kualitas, dan Pemanfaatan');
		$object->getActiveSheet()->setCellValue('E1', 'Keberadaan, Kualitas, dan Pemanfaatan');
		$object->getActiveSheet()->setCellValue('F1', 'Jawaban Antara');
		$object->getActiveSheet()->setCellValue('G1', 'Nilai Akhir');
		$object->getActiveSheet()->mergeCells('H1:I1');
		$object->getActiveSheet()->setCellValue('H1', 'Nilai Akuntabilitas Kinerja');
		$object->getActiveSheet()->setCellValue('I1', 'Nilai Akuntabilitas Kinerja');
		$object->getActiveSheet()->setCellValue('J1', 'Penjelasan Jawaban');
		$object->getActiveSheet()->mergeCells('K1:M1');
		$object->getActiveSheet()->setCellValue('K1', 'Bukti Dukung');
		$object->getActiveSheet()->setCellValue('L1', 'Bukti Dukung');
		$object->getActiveSheet()->setCellValue('M1', 'Bukti Dukung');


		$object->getActiveSheet()->freezePane('A2');

		$rangeall = 'A2:M98';

		$borders = $object->getActiveSheet()->getStyle($rangeall)->getBorders();
		$borders->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

		$steel = '1F4E78'; // Contoh warna merah, Anda dapat mengganti dengan kode warna yang diinginkan
		$white = 'FFFFFF';
		$range = 'A1:M1';
		$alignment = $object->getActiveSheet()->getStyle($range)->getAlignment();
		$borders = $object->getActiveSheet()->getStyle($range)->getBorders();

		$object->getActiveSheet()->getStyle($range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
		$object->getActiveSheet()->getStyle($range)->getFill()->getStartColor()->setRGB($steel);
		$object->getActiveSheet()->getStyle($range)->getFont()->setColor(new PHPExcel_Style_Color($white));
		$boldStyle = $object->getActiveSheet()->getStyle($range)->getFont()->setBold(true);
		$alignment->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$alignment->setWrapText(true);
		$borders->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$borders->getAllBorders()->getColor()->setRGB($white);

		$rangeB = 'B2:B98';
		$alignment = $object->getActiveSheet()->getStyle($rangeB)->getAlignment();
		$alignment->setWrapText(true);
		$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$rangeJ = 'J2:J98';
		$alignment = $object->getActiveSheet()->getStyle($rangeJ)->getAlignment();
		$alignment->setWrapText(true);
		$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

		$rangeCI = 'C2:I98';
		$alignment = $object->getActiveSheet()->getStyle($rangeCI)->getAlignment();
		$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$alignment->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

		$rangeKM = 'K2:M98';
		$alignment = $object->getActiveSheet()->getStyle($rangeKM)->getAlignment();
		$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


		$columnB = 'B';
		$width = 30; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnB)->setWidth($width);

		$columnD = 'D';
		$width = 10; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnD)->setWidth($width);

		$columnE = 'E';
		$width = 10; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnE)->setWidth($width);

		$columnJ = 'J';
		$width = 60; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnJ)->setWidth($width);

		$columnK = 'K';
		$width = 30; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnK)->setWidth($width);

		$columnL = 'L';
		$width = 30; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnL)->setWidth($width);

		$columnM = 'M';
		$width = 30; // Lebar kolom yang diinginkan

		$object->getActiveSheet()->getColumnDimension($columnM)->setWidth($width);



		$baris = 2;
		$no = 1;


		$alreadyDisplayed = array();

			foreach ($data['mandiri'] as $pm) {
		    $subkomponen = $pm['uraian_subkomponen'];
		    $komponen = $pm['uraian_komponen'];

		    // Periksa apakah komponen sudah ditampilkan sebelumnya
		    if (!in_array($komponen, $alreadyDisplayed)) {
		        $object->getActiveSheet()->setCellValue('A'.$baris, $pm['kd_komponen']);
		        $object->getActiveSheet()->setCellValue('B'.$baris, $komponen);
		        $object->getActiveSheet()->setCellValue('C'.$baris, $pm['bobot']);

		        $alignment = $object->getActiveSheet()->getStyle('A'.$baris)->getAlignment();
				$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				$alignment->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		        // Loop untuk menambahkan nilai dari data['mandiri00']
        			foreach ($data['mandiri00'] as $pm00) {
            // Periksa apakah komponen dan subkomponen pada iterasi saat ini sesuai dengan data['mandiri00']
            if ($pm00['uraian_komponen'] == $komponen && $pm00['uraian_subkomponen'] == $subkomponen) {
                $object->getActiveSheet()->setCellValue('H'.$baris, $pm00['nilaik']);
                $persentase00 = number_format(floatval($pm00['nilaikpersen']), 2, ",", "") . '%';
                $object->getActiveSheet()->setCellValue('I'.$baris, $persentase00);

                $sky = '87CEEB';
				$range = 'A'.$baris.':M'.$baris;

				$object->getActiveSheet()->getStyle($range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$object->getActiveSheet()->getStyle($range)->getFill()->getStartColor()->setRGB($sky);
				$boldStyle = $object->getActiveSheet()->getStyle($range)->getFont()->setBold(true);

                break; // Keluar dari loop jika nilai sudah ditambahkan
            }
        }

		        // Tandai komponen sebagai sudah ditampilkan
		        $alreadyDisplayed[] = $komponen;

		        $baris++;
		    }	

		    // Loop tambahan untuk menyisipkan data sumber lain ke baris yang sama
    		foreach ($data['mandiri0'] as $pm0) {
    			$nilai = '';
			if ($pm0['jawaban0'] == "100") {
			    $nilai = "AA";
			} elseif ($pm0['jawaban0'] == "90") {
			    $nilai = "A";
			} elseif ($pm0['jawaban0'] == "80") {
			    $nilai = "BB";
			} elseif ($pm0['jawaban0'] == "70") {
			    $nilai = "B";
			} elseif ($pm0['jawaban0'] == "60") {
			    $nilai = "CC";
			} elseif ($pm0['jawaban0'] == "50") {
			    $nilai = "C";
			} elseif ($pm0['jawaban0'] == "30") {
			    $nilai = "D";
			} elseif ($pm0['jawaban0'] == "0") {
			    $nilai = "E";
			}
        if ($pm0['id_pm0'] == $pm['id_pm0']) {
            // Tambahkan kolom data lain sesuai dengan kebutuhan Anda
            $object->getActiveSheet()->setCellValue('C'.$baris, $pm0['bobot2']);
            $persentaseskor = number_format(floatval($pm0['skorpersen']), 2, ",", "") . '%';
			$object->getActiveSheet()->setCellValue('D'.$baris, $persentaseskor);
			$skor = number_format(floatval($pm0['skor']), 2, ",", "");
            $object->getActiveSheet()->setCellValue('E'.$baris, $skor);
            $object->getActiveSheet()->setCellValue('F'.$baris, $pm0['jawabanantara']);
            $object->getActiveSheet()->setCellValue('G'.$baris, $nilai);
            $object->getActiveSheet()->setCellValue('H'.$baris, floatval($pm0['jawaban0']));
			$persentase0 = number_format(floatval($pm0['jawaban0']) / floatval($pm0['bobot2']) * 100, 2, ",", "") . '%';
			$object->getActiveSheet()->setCellValue('I'.$baris, $persentase0);
            $object->getActiveSheet()->setCellValue('J'.$baris, $pm0['uraian_jawaban0']);
            $object->getActiveSheet()->setCellValue('K'.$baris, $pm0['link_bukti0']);
            $object->getActiveSheet()->setCellValue('L'.$baris, $pm0['link_bukti03']);
            $object->getActiveSheet()->setCellValue('M'.$baris, $pm0['link_bukti02']);



            break;
        }
    }


		    if (!in_array($subkomponen, $alreadyDisplayed)) {
		        $object->getActiveSheet()->setCellValue('A'.$baris, $pm['kd_subkomponen']);
		        $object->getActiveSheet()->setCellValue('B'.$baris, $subkomponen);

		        $alignment = $object->getActiveSheet()->getStyle('A'.$baris)->getAlignment();
				$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
				$alignment->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


				$bisque = 'FFE4C4';
				$range = 'A'.$baris.':M'.$baris;

				$object->getActiveSheet()->getStyle($range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$object->getActiveSheet()->getStyle($range)->getFill()->getStartColor()->setRGB($bisque);
				$boldStyle = $object->getActiveSheet()->getStyle($range)->getFont()->setBold(true);


		        // Tandai subkomponen sebagai sudah ditampilkan
		        $alreadyDisplayed[] = $subkomponen;

		        $baris++;
		    }


		     
		    $opsi = '';
			if($pm['pilihan_jawaban'] == "1"){
				if ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0"){$opsi = "Tidak";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "1"){$opsi = "Ya";} 
			  }
			  elseif($pm['pilihan_jawaban'] == "2"){
				if ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";}
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0"){$opsi = "C";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.5"){$opsi = "B";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "1"){$opsi = "A";}  
				elseif ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";}; 
			  }
			  elseif($pm['pilihan_jawaban'] == "3"){
				if ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";}
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0"){$opsi = "D";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "1"){$opsi = "A";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.33"){$opsi = "C";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.67"){$opsi = "B";} 
			  }
			  elseif($pm['pilihan_jawaban'] == "4"){
				if ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";}
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0"){$opsi = "E";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.5"){$opsi = "C";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "1"){$opsi = "A";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.33"){$opsi = "Sebagian Kecil";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.66"){$opsi = "Sebagian Besar";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.25"){$opsi = "D";} 
				elseif (($pm['jawaban1']/$pm['bobot1']) == "0.75"){$opsi = "B";} 
				elseif ($pm['jawaban1'] == "") {$opsi = "Jawaban Kosong";}; 
			  }else {$opsi = "Jawaban Kosong";}; 
			// if ($pm['jawaban1'] == "") {
			//     $opsi = "Jawaban Kosong";
			// }
			// elseif (($pm['jawaban1']/$pm['bobot']) == "1") {
			//     $opsi = "Ya";
			// } elseif (($pm['jawaban1']/$pm['bobot']) == "0") {
			//     $opsi = "Tidak";
			// } elseif (($pm['jawaban1']/$pm['bobot']) == "0.5") {
			//     $opsi = "Sebagian";
			// } elseif (($pm['jawaban1']/$pm['bobot']) == "0.33") {
			//     $opsi = "Sebagian Kecil";
			// } elseif (($pm['jawaban1']/$pm['bobot']) == "0.67") {
			//     $opsi = "Sebagian Besar";
			// } 
			$jawaban1 = '';
			if ($pm['jawaban1'] == "1") {
			    $jawaban1 = "100";
			} elseif ($pm['jawaban1'] == "0") {
			    $jawaban1 = "0";
			} elseif ($pm['jawaban1'] == "") {
			    $jawaban1 = "Belum Diisi";
			}
		    $object->getActiveSheet()->setCellValue('A'.$baris, $pm['kd_aspek']);
		    $object->getActiveSheet()->setCellValue('B'.$baris, $pm['uraian_aspek']);
		    $object->getActiveSheet()->setCellValue('C'.$baris, $pm['bobot1']);
		    $object->getActiveSheet()->setCellValue('D'.$baris, $opsi);
		    $object->getActiveSheet()->setCellValue('E'.$baris, $pm['jawaban1']);
		    $object->getActiveSheet()->setCellValue('F'.$baris, '');
		    $object->getActiveSheet()->setCellValue('G'.$baris, '');
		    $object->getActiveSheet()->setCellValue('H'.$baris, $pm['jawaban1']);
		    $object->getActiveSheet()->setCellValue('I'.$baris, $opsi);
		    $object->getActiveSheet()->setCellValue('J'.$baris, $pm['uraian_jawaban1']);
		    $object->getActiveSheet()->setCellValue('K'.$baris, $pm['link_bukti']);
		    $object->getActiveSheet()->setCellValue('L'.$baris, $pm['link_bukti3']);
		    $object->getActiveSheet()->setCellValue('M'.$baris, $pm['link_bukti2']);

		    $alignment = $object->getActiveSheet()->getStyle('A'.$baris)->getAlignment();
			$alignment->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$alignment->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

		    $object->getActiveSheet()->getStyle('B'.$baris)->getAlignment()->setWrapText(true);

		   

		    $baris++;
		}

		foreach ($data['mandiri000'] as $pm000) {

			$predikat = '';
			$sumnilaik = floatval(str_replace(',', '.', $pm000['sumnilaik']));
			if ($sumnilaik >= 90.01 && $sumnilaik <= 100) {
			    $predikat = "AA";
			} elseif ($sumnilaik >= 80.01 && $sumnilaik <= 90.00) {
			    $predikat = "A";
			} elseif ($sumnilaik >= 70.01 && $sumnilaik <= 80.00) {
			    $predikat = "BB";
			} elseif ($sumnilaik >= 60.01 && $sumnilaik <= 70.00) {
			    $predikat = "B";
			} elseif ($sumnilaik >= 50.01 && $sumnilaik <= 60.00) {
			    $predikat = "CC";
			} elseif ($sumnilaik >= 30.01 && $sumnilaik <= 50.00) {
			    $predikat = "C";
			} elseif ($sumnilaik >= 0.01 && $sumnilaik <= 30.00) {
			    $predikat = "D";
			} elseif ($sumnilaik == 0) {
			    $predikat = "E";
			}
			$object->getActiveSheet()->setCellValue('B'.$baris, 'NILAI AKUNTABILITAS KINERJA');
		    $object->getActiveSheet()->setCellValue('C'.$baris, '100');
		    $object->getActiveSheet()->setCellValue('G'.$baris, $predikat);
		    $object->getActiveSheet()->setCellValue('H'.$baris, $pm000['sumnilaik']);
            $persentase000 = number_format(floatval($pm000['sumnilaikpersen']), 2, ",", "") . '%';
            $object->getActiveSheet()->setCellValue('I'.$baris, $persentase000);

            $steel = '1F4E78';
            $white = 'FFFFFF';
			$range = 'A'.$baris.':M'.$baris;

			$object->getActiveSheet()->getStyle($range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
			$object->getActiveSheet()->getStyle($range)->getFill()->getStartColor()->setRGB($steel);
			$boldStyle = $object->getActiveSheet()->getStyle($range)->getFont()->setBold(true);
			$object->getActiveSheet()->getStyle($range)->getFont()->setColor(new PHPExcel_Style_Color($white));
		}

		$filename = "Data_PM_SAKIP_" . $pm['kd_unit'] . "_" . $pm['tahun'] . ".xlsx";

		$object->getActiveSheet()->setTitle("PM_SAKIP_" . $pm['kd_unit'] . "_" . $pm['tahun'] . "");

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="'.$filename. '"');
		header('Cache-Control: max-age=0');
		$writer=PHPExcel_IOFactory::createwriter($object, 'Excel2007');
		$filepath = __DIR__."/".$filename;
		$writer->save($filepath);
		readfile($filepath);
    	unlink($filepath);
		exit;

	}

}

 ?>