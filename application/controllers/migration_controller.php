<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Migration_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/migration_model');
    }


    function index(){
      echo "welcome";
    }

    function migrateTasks()
    {
        $this->migration_model->migrateData();
    }

    function migrateInspectorsLog()
    {
        $this->migration_model->migrateInspectorsLog();
    }

    function migratePushInspectionToVMS()
    {
        $this->migration_model->migratePushInspectionToVMS();
    }

    function migrateTourismMedia()
    {
        $this->migration_model->migrateTourismMedia();
    }


}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */