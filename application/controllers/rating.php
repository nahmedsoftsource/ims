<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Rating extends CI_Controller {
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
        echo "error";
    }

    function rate_inspector($inspector_id='', $task_id='', $company_id='')
    {
        if($inspector_id!="" &&  $task_id!="" &&  $company_id!="")
        {
            $this->_data['inspector'] = $this->sql_model->get_table_colums('inspectors', '*', ' WHERE id='.$inspector_id.'', true);
            $this->_data['task'] = $this->sql_model->get_table_colums('tasks', '*', ' WHERE id='.$inspector_id.'', true);

            $data = array('inspector_id'=>$inspector_id, 'task_id'=>$task_id, 'company_id'=>$company_id);
            $this->_data['data'] = $data;
            $this->load->view('rate_inspector', $this->_data);
        }
        else
        {
            echo "Access denied";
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