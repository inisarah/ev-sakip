<?php 

class M_ev extends CI_Model {

	public function get_data ()
	{

	 return $this->db->get('ta_ev')->result_array(); 
	}

	public function get_data2 ()
	{

	 return $this->db->get('ref_unit')->result_array(); 
	}

	public function get_konfirmasi ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a left join ta_konfirmasi b on a.id_ev=b.id_ev where a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_history_konfirmasi ($tahun,$id_unit,$id_ev)
	{
		$query = $this->db->query("SELECT * from ta_konfirmasi where tahun = '$tahun'  and id_unit = '$id_unit' and id_ev = '$id_ev' ");
	 return $query->result_array();
	}

	public function get_konfirmasi0 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev0 a left join ta_konfirmasi b on a.id_ev0=b.id_ev0 where a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_history_konfirmasi0 ($tahun,$id_unit,$id_ev0)
	{
		$query = $this->db->query("SELECT * from ta_konfirmasi where tahun = '$tahun'  and id_unit = '$id_unit' and id_ev0 = '$id_ev0' ");
	 return $query->result_array();
	}


	public function get_data3 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,b.bobot as bobotasp from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_pm e on a.id_pm=e.id_pm inner join ta_pm0 f on d.id_pm0=f.id_pm0 inner join ref_komponen g on a.id_komponen=g.id_komponen left join ref_unit h on a.id_unit=h.id_unit where a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data3form ($tahun,$id_unit,$id_ev)
	{
		$query = $this->db->query("SELECT * from ta_ev a  left join ref_aspek b on a.id_aspek=b.id_aspek left join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen left join ta_ev0 d on a.id_ev0=d.id_ev0 left join ta_pm e on a.id_pm=e.id_pm left join ta_pm0 f on d.id_pm0=f.id_pm0 left join ref_komponen g on a.id_komponen=g.id_komponen where a.tahun = '$tahun'  and a.id_unit = '$id_unit' and a.id_ev = '$id_ev' ");
	 return $query->result_array();
	}

	public function get_data30form ($tahun,$id_unit,$id_ev0)
	{
		$query = $this->db->query("SELECT * from ta_ev0 a  left join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen left join ref_komponen b on a.id_komponen=b.id_komponen where a.tahun = '$tahun'  and a.id_unit = '$id_unit' and a.id_ev0 = '$id_ev0' ");
	 return $query->result_array();
	}

	public function get_data30 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,   (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara
 		from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_pm e on a.id_pm=e.id_pm inner join ta_pm0 f on d.id_pm0=f.id_pm0 where a.tahun = '$tahun'  and a.id_unit = '$id_unit' GROUP BY a.id_ev0 ");
	 return $query->result_array();
	}

	public function get_data300 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where b.tahun = '$tahun' and b.id_unit = '$id_unit' GROUP BY a.id_komponen ");
		return $query->result_array();
	}


	public function get_datasub1ai ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 1 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	

	public function get_datasub1a ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 1 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub1bi ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 2 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub1b ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 2 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	
	public function get_datasub1ci ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 3 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub1c ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 3 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub2ai ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 4 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub2a ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 4 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub2bi ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 5 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub2b ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 5 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub2ci ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 6 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub2c ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 6 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub3ai ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 7 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub3a ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 7 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub3bi ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 8 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub3b ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 8 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub3ci ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0  inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 9 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub3c ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 9 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub4ai ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 10 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub4a ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 10 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub4bi ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 11 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub4b ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 11 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub4ci ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
			sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 12 and a.tahun = '$tahun' and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datasub4c ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.id_subkomponen = 12 and a.tahun = '$tahun'  and a.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasub ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *,  (sum(a.jawaban2)/c.bobot2)*100 as skorpersen, sum(a.jawaban2) as skor,
		(CASE 
	WHEN '90'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='100' THEN 'AA'
	WHEN '80'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='90' THEN 'A' 
	WHEN '70'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='80' THEN 'BB'
	WHEN '60'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='70' THEN 'B'  
	WHEN '50'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='60' THEN 'CC'
	WHEN '30'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='50' THEN 'C'
	WHEN '0'<ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) && ROUND(ROUND(((sum(a.jawaban2)/c.bobot2)*100),2),2) <='30' THEN 'D'
	ELSE ''
        END) as jawabanantara, 
		sum(a.jawaban2) as nilai,
			(sum(a.jawaban2)/c.bobot2)*100  as nilaipersen
			from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.tahun = '$tahun' and a.id_unit = '$id_unit' GROUP BY a.id_subkomponen ");
		return $query->result_array();
	}


	public function get_datakrit ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_ev a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_ev0 d on a.id_ev0=d.id_ev0 inner join ta_dokumen e on a.id_dok_ev=e.id_dokumen inner join ta_pm f on a.id_pm=f.id_pm inner join ta_pm0 g on d.id_pm0=g.id_pm0 inner join ta_dok_ev h on a.id_dok_ev=h.id_dok_ev where a.tahun = '$tahun'  and a.id_unit = '$id_unit' GROUP BY a.id_aspek ");
		return $query->result_array();
	}


	public function get_datakom ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where b.tahun = '$tahun' and b.id_unit = '$id_unit' GROUP BY a.id_komponen ");
		return $query->result_array();
	}



	public function get_datakom1 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where a.id_komponen = '1' and b.tahun = '$tahun' and b.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datakom2 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where a.id_komponen = '2' and b.tahun = '$tahun' and b.id_unit = '$id_unit' ");
		return $query->result_array();
	}

	public function get_datakom3 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where a.id_komponen = '3' and b.tahun = '$tahun' and b.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datakom4 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT *, sum((b.jawaban0ev)) as nilaik, 
			((sum((b.jawaban0ev))/a.bobot)*100) as nilaikpersen
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where a.id_komponen = '4' and b.tahun = '$tahun' and b.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_datasumkom ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT a.id_komponen, 100 as sumbobot, sum((b.jawaban0ev)) as sumnilaik, 
			((sum((b.jawaban0ev))/100)*100) as sumnilaikpersen 
			 from ref_komponen a inner join ta_ev0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen where b.tahun = '$tahun' and b.id_unit = '$id_unit' ");
		return $query->result_array();
	}


	public function get_data4 ($id_unit)
	{
		$query = $this->db->query("SELECT * from ref_unit where id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function join_data ($table,$tbljoin,$join,$tbljoin2,$join2)
	{
		$this->db->join($tbljoin,$join);
		$this->db->join($tbljoin2,$join2);
		return $this->db->get($table)->result_array();
	}


	public function get_load ($tahun,$id_unit)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$query = $this->db->query("SELECT *, count(id_ev) from ta_ev where tahun = $tahun and id_unit = $id_unit ");
		return $query->result_array();
	}

	public function get_loadk ($tahun,$id_unit,$id_ev)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$id_ev = $this->db->escape($id_ev);
		$query = $this->db->query("SELECT *, count(id_konfirmasi) as loadk from ta_konfirmasi where tahun = $tahun and id_unit = $id_unit and id_ev = $id_ev ");
		return $query->result_array();
	}

	public function get_loadk0 ($tahun,$id_unit,$id_ev0)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$id_ev0 = $this->db->escape($id_ev0);
		$query = $this->db->query("SELECT *, count(id_konfirmasi) as loadk0 from ta_konfirmasi where tahun = $tahun and id_unit = $id_unit and id_ev0 = $id_ev0 ");
		return $query->result_array();
	}

	public function get_gage ($tahun,$id_unit,$id_ev)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$id_ev = $this->db->escape($id_ev);
		$query = $this->db->query("SELECT * FROM ta_konfirmasi where tahun = $tahun and id_unit = $id_unit and id_ev = $id_ev ORDER BY id_konfirmasi DESC
			LIMIT 1 ");
		return $query->result_array();
	}

	public function get_gage0 ($tahun,$id_unit,$id_ev0)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$id_ev0 = $this->db->escape($id_ev0);
		$query = $this->db->query("SELECT * FROM ta_konfirmasi where tahun = $tahun and id_unit = $id_unit and id_ev0 = $id_ev0 ORDER BY id_konfirmasi DESC
			LIMIT 1 ");
		return $query->result_array();
	}



	public function get_konfirmasinotif ($tahun,$id_unit)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
	 $query = $this->db->query("SELECT a.id_konfirmasi_last, b.* FROM (SELECT *,MAX(id_konfirmasi) as id_konfirmasi_last FROM ta_konfirmasi where tahun = $tahun and id_unit = $id_unit GROUP BY id_ev HAVING id_ev IS NOT NULL ORDER BY id_konfirmasi_last DESC) a left join ta_konfirmasi b on a.id_konfirmasi_last=b.id_konfirmasi ");
	 return $query->result_array();
	}


	public function get_konfirmasi0notif ($tahun,$id_unit)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
	 $query = $this->db->query("SELECT a.id_konfirmasi_last, b.* FROM (SELECT *,MAX(id_konfirmasi) as id_konfirmasi_last FROM ta_konfirmasi where tahun = $tahun and id_unit = $id_unit GROUP BY id_ev0 HAVING id_ev0 IS NOT NULL ORDER BY id_konfirmasi_last DESC) a left join ta_konfirmasi b on a.id_konfirmasi_last=b.id_konfirmasi ");
	 return $query->result_array();
	}

	public function get_konfirmasi0notif2 ($tahun,$id_unit)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
	 $query = $this->db->query("SELECT * FROM ta_ev0 a left join (SELECT a.id_konfirmasi_last, b.* FROM (SELECT *,MAX(id_konfirmasi) as id_konfirmasi_last FROM ta_konfirmasi where tahun = $tahun and id_unit = $id_unit GROUP BY id_ev0 HAVING id_ev0 IS NOT NULL ORDER BY id_konfirmasi_last DESC) a left join ta_konfirmasi b on a.id_konfirmasi_last=b.id_konfirmasi) b on a.id_ev0=b.id_ev0  where a.tahun = $tahun and a.id_unit = $id_unit ");
	 return $query->result_array();
	}


	public function insert_ev ($tahun,$id_unit)
    {
    	$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
        $query = $this->db->query("INSERT INTO ta_ev0 (tahun, id_unit, id_pm0, id_ev0, id_dok_ev, id_komponen, id_subkomponen)
        SELECT
        a.tahun,
        a.id_unit,
        a.id_pm0,
        a.id_pm0,
        a.id_dokumen,
        a.id_komponen,
        a.id_subkomponen
        FROM
        ta_pm0 a
        WHERE
        a.tahun = $tahun and a.id_unit = $id_unit ");
        $query2 = $this->db->query("INSERT INTO ta_ev (tahun, id_unit, id_pm0, id_pm, id_ev0, id_ev, id_dok_ev, id_komponen, id_subkomponen, id_aspek)
        SELECT
        a.tahun,
        a.id_unit,
        a.id_pm0,
        a.id_pm,
        a.id_pm0,
        a.id_pm,
        a.id_dokumen,
        a.id_komponen,
        a.id_subkomponen,
        a.id_aspek
        FROM
        ta_pm a
        WHERE
        a.tahun = $tahun and a.id_unit = $id_unit ");
    }


	public function input_data ($data,$table)
	{
	 $this->db->insert($table,$data); 
	}

	/*public function delete_data ($where,$table){

		$this->db->where($where);
		$this->db->delete($table);
	}*/


	public function update_data ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

	public function update_status_data ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

}

 ?>