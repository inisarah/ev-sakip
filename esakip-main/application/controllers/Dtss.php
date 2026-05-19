<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Dtss extends CI_Controller {
 
    function __construct(){
        parent::__construct();
        $this->load->model('M_dtss');
    }
 
    function index(){
        $this->load->view('v_dtss2');
    }
 
    function get_data_user()
    {
        $list = $this->M_dtss->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $field) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $field->no_sk;
            $row[] = $field->tgl_sk;
            $row[] = $field->nm_pemilik_risiko;
 
            $data[] = $row;
        }
 
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_dtss->count_all(),
            "recordsFiltered" => $this->M_dtss->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);  
    }
 
}