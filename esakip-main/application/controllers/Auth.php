<?php 



class Auth extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
 
        // Load form helper library
		$this->load->helper('form');

		// Load form validation library
		$this->load->library('form_validation');

		// Load session library
		$this->load->library('session');

		// Load database
		$this->load->model('m_auth');
    }
	

	public function login (){
		


		$this->form_validation->set_rules('username','Username','required');
		$this->form_validation->set_rules('password','Password','required');
		if ($this->form_validation->run() == FALSE)
		{


			$this->load->view('v_login');

		}else{

			$auth = $this->m_auth->cek_login();

			if($auth == FALSE)
			{
				$this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
					  Username atau Password salah!
					  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
					    <span aria-hidden="true">&times;</span>
					  </button>
							</div>');
				redirect('auth/login');

			}else {
				$this->session->set_userdata('username',$auth->username);
				$this->session->set_userdata('id_role',$auth->id_role);

				switch($auth->id_role){
					case 1 : redirect('profil/index');
					break;
					case 2 : redirect('pb/index');
					break;
					case 3 : redirect('evmr/index');
					break;
					case 4 : redirect('hasil/index');
					break;
					default : break;
				}
			}
		}
		

	}
 	
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth/login');
	}

}

