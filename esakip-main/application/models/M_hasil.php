<?php 

class M_hasil extends CI_Model {

	public function get_data ()
	{

	 return $this->db->get('ta_hasil')->result_array(); 
	}

	public function get_data5 ()
	{
		$query = $this->db->query("select * from ref_subkomponen where id_komponen = 2");
	 return $query->result_array();
	}

	public function get_data2 ()
	{

	 return $this->db->get('ref_unit')->result_array(); 
	}

	public function get_data3 ($tahun,$periode,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_evmr a inner join ta_pm b on a.id_pm=b.id_pm inner join ref_aspek c on a.id_aspek=c.id_aspek where a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data4 ($tahun,$periode,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_pm a  inner join ref_aspek b on a.id_aspek=b.id_aspek where a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data6 ($id_unit)
	{
		$query = $this->db->query("SELECT * from ref_unit where id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_bobot1 ()
	{
		$query = "SELECT sum(bobot) as bobot1 FROM ref_aspek where id_komponen = 1";
		$result = $this->db->query($query);
		return $result->row()->bobot1; 
	}

	public function get_bobot2 ()
	{
		$query = "SELECT sum(bobot) as bobot2 FROM ref_aspek where id_komponen = 2";
		$result = $this->db->query($query);
		return $result->row()->bobot2; 
	}

	public function get_bobot2a ($tahun,$periode,$id_unit)
	{
		$query = "SELECT c.kd_subkomponen, c.uraian_subkomponen, sum(a.bobot) as bobot2a, sum(a.bobot*b.jawaban1) as skor_pm2a, sum((a.bobot*d.jawaban2)*40/100)+sum((a.bobot*d.jawaban3)*60/100) as skor_ev2a from ref_aspek a inner join ta_pm b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen inner join ta_evmr d on b.id_pm=d.id_pm where b.id_komponen = 2 and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit' group by b.id_subkomponen ORDER BY b.id_subkomponen";
		$result = $this->db->query($query);
		return $result->result_array(); 
	}

	public function get_bobotall ()
	{
		$query = "SELECT sum(bobot) as bobotall FROM ref_aspek";
		$result = $this->db->query($query);
		return $result->row()->bobotall; 
	}


	public function get_bobot3 ()
	{
		$query = "SELECT sum(bobot) as bobot3 FROM ref_aspek where id_komponen = 3";
		$result = $this->db->query($query);
		return $result->row()->bobot3; 



	}

	public function get_sum1 ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum(a.bobot*b.jawaban1) as skor_pm1 FROM ref_aspek a inner join ta_pm b on a.id_aspek=b.id_aspek where b.id_komponen = 1  and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_pm1; 
	}

	public function get_sum2 ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum(a.bobot*b.jawaban1) as skor_pm2 FROM ref_aspek a inner join ta_pm b on a.id_aspek=b.id_aspek where b.id_komponen = 2  and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_pm2; 
	}


	public function get_sum3 ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum(a.bobot*b.jawaban1) as skor_pm3 FROM ref_aspek a inner join ta_pm b on a.id_aspek=b.id_aspek where b.id_komponen = 3  and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_pm3; 
	}

	public function get_sum4 ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum(a.bobot*b.jawaban1) as skor_pm4 FROM ref_aspek a inner join ta_pm b on a.id_aspek=b.id_aspek where b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_pm4; 
	}


	public function get_sum1ev ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum((a.bobot*b.jawaban2)*40/100)+sum((a.bobot*b.jawaban3)*60/100) as skor_ev1 FROM ref_aspek a inner join ta_evmr b on a.id_aspek=b.id_aspek where b.id_komponen = 1  and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_ev1; 
	}

	public function get_sum2ev ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum((a.bobot*b.jawaban2)*40/100)+sum((a.bobot*b.jawaban3)*60/100) as skor_ev2 FROM ref_aspek a inner join ta_evmr b on a.id_aspek=b.id_aspek where b.id_komponen = 2 and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_ev2; 
	}


	public function get_sum3ev ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum((a.bobot*b.jawaban2)*40/100)+sum((a.bobot*b.jawaban3)*60/100) as skor_ev3 FROM ref_aspek a inner join ta_evmr b on a.id_aspek=b.id_aspek where b.id_komponen = 3 and b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_ev3; 
	}

	public function get_sum4ev ($tahun,$periode,$id_unit)
	{
		$query = "SELECT sum((a.bobot*b.jawaban2)*40/100)+sum((a.bobot*b.jawaban3)*60/100) as skor_ev4 FROM ref_aspek a inner join ta_evmr b on a.id_aspek=b.id_aspek where b.tahun = '$tahun' and b.periode = '$periode' and b.id_unit = '$id_unit'";
		$result = $this->db->query($query);
		return $result->row()->skor_ev4; 
	}


	public function join_data ($table,$tbljoin,$join)
	{
		$this->db->join($tbljoin,$join);
		return $this->db->get($table)->result_array();
	}

	public function join_data2 ($table,$tbljoin,$join,$tbljoin2,$join2)
	{
		$this->db->join($tbljoin,$join);
		$this->db->join($tbljoin2,$join2);
		return $this->db->get($table)->result_array();
	}

	

}

 ?>