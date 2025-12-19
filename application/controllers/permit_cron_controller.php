<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Permit_cron_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/epermit_model');

    }

	public function index()
	{
        echo "Access Denied";
    }

    function getHotelClassification()
    {
        $this->epermit_model->getHotelClassification();
    }





}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */