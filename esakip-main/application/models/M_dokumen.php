<?php 



class M_dokumen extends CI_Model {

	public function get_data ()
	{

	 return $this->db->get('ta_dokumen')->result_array(); 
	}

	public function get_data3 ($tahun,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_dokumen a  inner join ref_unit b on a.id_unit=b.id_unit where a.tahun = '$tahun' and  a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

	public function get_data3monev ($tahun)
	{
		$query = $this->db->query("SELECT * from ta_dokumen a  inner join ref_unit b on a.id_unit=b.id_unit where a.tahun = '$tahun' ");
	 return $query->result_array();
	}

   	public function get_data3monev2 ($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("SELECT a.*,b.* , SUM(c.jawaban0) as totalnilai FROM ta_dokumen a  inner join ref_unit b on a.id_unit=b.id_unit left join ta_pm0 c on a.id_unit=c.id_unit left join ref_subkomponen d on c.id_subkomponen=d.id_subkomponen where a.tahun = $tahun and c.tahun = $tahun GROUP BY a.id_dokumen ");
	 return $query->result_array();
	}

	public function get_datakomp ($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("SELECT d.*, a.kd_komponen, a.uraian_komponen, 
			b.jawaban0 as nilaikomponen, 
			(b.jawaban0/a.bobot)*100 as nilaipersen
			 from ref_komponen a inner join ta_pm0 b on a.id_komponen=b.id_komponen inner join ref_subkomponen c on b.id_subkomponen=c.id_subkomponen inner join ref_unit d on b.id_unit=d.id_unit where  b.tahun = $tahun GROUP BY  b.id_unit, a.id_komponen ");
	 return $query->result_array();
	}

	public function get_datasub ($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("SELECT f.*, c.kd_subkomponen, c.uraian_subkomponen, g.kd_komponen,
			b.jawaban0 as nilaikomponen, 
			(b.jawaban0/a.bobot)*100 as nilaipersen
			from ta_pm a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_pm0 d on a.id_pm0=d.id_pm0 inner join ta_dokumen e on a.id_unit=e.id_unit inner join ref_unit f on a.id_unit=f.id_unit left join ref_komponen g on a.id_komponen=g.id_komponen where a.tahun = $tahun GROUP BY f.kd_unit, a.id_subkomponen ");
	 return $query->result_array();
	}

	public function get_datakriteria ($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("SELECT f.*, c.kd_subkomponen, b.kd_aspek as kd_kriteria, b.uraian_aspek as kriteria, g.kd_komponen, (case when a.jawaban1='0' then 'Tidak' when a.jawaban1=1 then 'Ya' when a.jawaban1='' then 'Y/T' else '' end) as jawaban from ta_pm a  inner join ref_aspek b on a.id_aspek=b.id_aspek inner join ref_subkomponen c on a.id_subkomponen=c.id_subkomponen inner join ta_pm0 d on a.id_pm0=d.id_pm0 inner join ta_dokumen e on a.id_unit=e.id_unit inner join ref_unit f on a.id_unit=f.id_unit left join ref_komponen g on a.id_komponen=g.id_komponen where a.tahun = $tahun GROUP BY a.id_unit, a.id_aspek ");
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



	public function get_load ($tahun,$id_unit)
	{
		$tahun = $this->db->escape($tahun);
		$id_unit = $this->db->escape($id_unit);
		$query = $this->db->query("SELECT *, count(id_dokumen) from ta_dokumen where tahun = $tahun and id_unit = $id_unit ");
		return $query->result_array();
	}

	public function input_data ($data,$table)
	{
	 $this->db->insert($table,$data); 
	}

	public function tambah_data ($id_unit,$tahun)
    {
    	$id_unit = $this->db->escape($id_unit);
    	$tahun = $this->db->escape($tahun);
        $query = $this->db->query("INSERT INTO ta_dokumen
			set tahun = $tahun, id_unit = $id_unit");
        $query2 = $this->db->query("INSERT INTO ta_dok_ev (tahun, id_unit, id_dok_ev)
        SELECT
        a.tahun,
        a.id_unit,
        a.id_dokumen
        FROM
        ta_dokumen a
        WHERE
        a.tahun = $tahun and a.id_unit = $id_unit");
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