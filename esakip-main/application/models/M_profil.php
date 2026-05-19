<?php 



class M_profil extends CI_Model {


/*var $table = "ta_profil"; //nama tabel dari database
    var $column_order = array('tahun', 'periode','id_profil','id_unit','upload_sk','no_sk','tgl_sk','no_telp','nm_pemilik_risiko','nip_pemilik_risiko','selera_risiko','nm_pengelola_risiko','nip_pengelola_risiko','kontak1','nm_pengendalian_intern','nip_pengendalian_intern','kontak2','status_data'); //field yang ada di table user
    var $column_search = array('no_sk','tgl_sk','status_data'); //field yang diizin untuk pencarian 
    var $order = array('id_profil' => 'asc'); // default order 
 
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
 
    private function _get_datatables_query()
    {
         
        $this->db->from($this->table);

 
        $i = 0;
     
        foreach ($this->column_search as $item) // looping awal
        {
            if($_POST['search']['value']) // jika datatable mengirimkan pencarian dengan metode POST
            {
                 
                if($i===0) // looping awal
                {
                    $this->db->group_start(); 
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) 
                    $this->db->group_end(); 
            }
            $i++;
        }
         
        if(isset($_POST['order'])) 
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
 
    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
*/
    



	public function get_data ()
	{

	 return $this->db->get('ta_profil')->result_array(); 
	}

	public function get_data3 ($tahun,$periode,$id_unit)
	{
		$query = $this->db->query("SELECT * from ta_profil a  inner join ref_unit b on a.id_unit=b.id_unit where a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
	 return $query->result_array();
	}

    public function get_pm ($tahun,$periode,$id_unit)
    {
        $query = $this->db->query("SELECT * from ta_pm a  inner join ref_aspek b on a.id_aspek=b.id_aspek where a.id_aspek = '51' and a.tahun = '$tahun' and a.periode = '$periode' and a.id_unit = '$id_unit' ");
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