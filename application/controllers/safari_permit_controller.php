<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Safari_permit_controller extends CI_Controller {
	protected $_data 	= array();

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


    function getSafariPermitsFromEPermit()
    {
      //$date = date("d/m/Y", strtotime("-1 week"));
      $date = date("d/m/Y", strtotime("-1 year"));
      $res =   $this->epermit_model->getSafariPermitsFromEPermit($date);

      if($res)
      {
          $this->downloadCampspermits();
      }
    }

    private  function downloadCampspermits()
    {
        $date = date("d/m/Y", strtotime("-1 year"));
        $res =   $this->epermit_model->getCampsPermitsFromEPermit($date);

        if($res)
        {
            $this->output(array("response"=>"success"));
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