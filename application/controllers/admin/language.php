<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Language extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();
        $this->session->set_userdata('current_controller', 'login');

		//$this->load->model('admin/sql_model');
		//$this->load->model('admin/admin_model');
		$this->_admin_profile	= $this->session->userdata('admin_profile');



	}

	public function index()
	{

        if(isset($this->_admin_profile['admin_id']) && $this->_admin_profile['admin_id']!=""){
            if($this->_admin_profile["role"]=="bsadmin" || $this->_admin_profile["role"]=="hos"){
                redirect('admin/dashboard');
            }else if($this->_admin_profile["role"]=="dst")
            {
                redirect('admin/dst_dashboard');
            }
            else if($this->_admin_profile["role"]=="cst"){
                redirect('admin/request_to_attend');
            }else{
                redirect('admin/groups');
            }
        }

        $this->load->view('admin/language', $this->_data);



		/*if(isset($_COOKIE['admin_name']) && isset($_COOKIE['password']))
		{
			$this->cookieLogin($_COOKIE['userData']['admin_name'], $_COOKIE['userData']['password']);
		}
		else
		{


			$this->load->view('admin/basic_header_view', $this->_data);
			$this->load->view('admin/language', $this->_data);
			$this->load->view('admin/basic_footer_view', $this->_data);
		}*/
	}

    function switchLanguage($language = "")
    {
        $language = ($language != "") ? $language : "english";
        $this->session->set_userdata('site_lang', $language);
        redirect('admin/dashboard');
    }

}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */