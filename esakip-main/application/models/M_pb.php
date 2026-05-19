<?php 

class M_pb extends CI_Model {

	public function get_data2 ()
	{

	 return $this->db->get('ref_unit')->result_array(); 
	}

	public function get_data ()
	{
		$query = $this->db->query("select a.tahun, a.periode, a.id_unit, a.id_evmr, a.id_komponen, a.id_subkomponen, a.id_aspek, b.uraian_aspek from ta_evmr a inner join ref_aspek b on a.id_aspek=b.id_aspek where a.status_data2 = '1' and a.rekomendasi <> '' ");
	 return $query->result_array();
	}

	public function get_data3 ($tahun,$periode,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_pb a inner join ta_evmr b on a.id_evmr=b.id_evmr inner join ref_aspek c on a.id_aspek=c.id_aspek where a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data4 ($tahun,$periode,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_evmr a left join ta_pb b on a.id_evmr=b.id_evmr left join ref_aspek c on a.id_aspek=c.id_aspek where a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
	 return $query->row();
	}

	public function get_data5 ($id_unit)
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

	
	public function insert_batch ($data)
	{
	 $this->db->insert_batch('ta_pb',$data); 
	}

	public function delete_data ($where,$table){

		$this->db->where($where);
		$this->db->delete($table);
	}


	public function update_data ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

	public function update_data2 ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

	public function update_status_data ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

	public function update_status_data2 ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

}

 ?>