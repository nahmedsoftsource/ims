<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Survey_result extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{
		parent::__construct();
		$this->load->model('admin/sql_model');
		$this->load->model('admin/admin_model');
		$this->_admin_profile	= $this->session->userdata('admin_profile');
	}

	public function index()
	{
        echo "Access denied";
    }

    function result($list_id = '', $task_id = '')
    {
        if(isset($list_id) && $list_id!="" && is_numeric($list_id) && isset($task_id) && $task_id!="" && is_numeric($task_id))
        {
            $this->_data['left_navigation'] = "";//$this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data['data'] = $this->admin_model->get_list_questions($list_id, $task_id);
            $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/questions/list_result_questions', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else
        {
            echo "Accessed denied";
        }

    }
	##########################################Login Admin############################################

	function output($data)
	{
		header('Content-type: application/json');
		echo json_encode($data);
	}
}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */