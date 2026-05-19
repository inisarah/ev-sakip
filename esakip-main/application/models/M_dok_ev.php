<?php 



class M_dok_ev extends CI_Model {

	public function get_data ()
	{

	 return $this->db->get('ta_dok_ev')->result_array(); 
	}

	public function get_data3 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_dok_ev a  inner join ref_unit b on a.id_unit=b.id_unit where a.tahun = '$tahun' and  a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data3monev ($tahun)
	{
		$query = $this->db->query("SELECT * from ta_dok_ev a  inner join ref_unit b on a.id_unit=b.id_unit where a.tahun = '$tahun' ");
	 return $query->result_array();
	}

	public function get_data3monev2 ($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("SELECT a.*,b.* , ROUND(sum(c.jawaban0ev), 2) as totalnilai FROM ta_dok_ev a inner join ref_unit b on a.id_unit=b.id_unit left join ta_ev0 c on a.id_unit=c.id_unit left join ref_subkomponen d on c.id_subkomponen=d.id_subkomponen where a.tahun = $tahun and c.tahun = $tahun GROUP BY a.id_dok_ev ");
	 return $query->result_array();
	}

	public function get_data4 ($id_unit)
	{
		$query = $this->db->query("SELECT * from ref_unit where id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data2 ()
	{

	 return $this->db->get('ref_unit')->result_array(); 
	}

	public function input_data ($data,$table)
	{
	 $this->db->insert($table,$data); 
	}

	public function delete_data ($where,$table){

		$this->db->where($where);
		$this->db->delete($table);
	}


	public function update_data ($where,$data,$table){
		$this->db->where($where);
		$this->db->update($table,$data);
	}

}

 ?>