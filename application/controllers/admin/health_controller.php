<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
if (defined('DOMAIN_BASE_URL'))
{
    if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST" && isset($_SERVER["HTTP_ORIGIN"]) && $_SERVER["HTTP_ORIGIN"]!="" && $_SERVER["HTTP_ORIGIN"]!="")
    {
        $url = parse_url($_SERVER["HTTP_ORIGIN"]);
        if(isset($url["host"])  && $url["host"]!=DOMAIN_BASE_URL)
        {
            exit('Access denied');
        }
    }
}

class Health_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();
    protected  $_role ;
    protected  $_group_id;

	public function __construct()
	{
        parent::__construct();

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->session->set_userdata('current_controller', 'health');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/health_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->library('encrypt');
        $this->load->library('email');
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  $this->_admin_profile["group_id"];

        if(($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="cst" ||  $this->_role =="dst") )
            die("Access denied");
    }

    function index(){



	    $this->_data["est_updater_record"]= $this->health_model->getLastEstablishmentUpdaterRecord();
	    $this->_data["failed_tasks"]= $this->health_model->getFailedTasksToVMS();
	    $this->_data["last_permit"]= $this->health_model->getLastPermitRecordDate();

        $this->_data["permit_connectivity"] = $this->health_model->doEpermitAuthenticationForHealthCheckup();


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
		$this->load->view("admin/header", $this->_data);
		$this->load->view("admin/health_view",  $this->_data);
		$this->load->view("admin/footer", $this->_data);
    }


	function check_email(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $email = (isset($_POST["emails"]) && $_POST["emails"]!="")?$this->input->post("emails", true):"";
            $subject = (isset($_POST["subject"]) && $_POST["subject"]!="")?$this->input->post("subject", true):"Test Subject";
            $message = (isset($_POST["message"]) && $_POST["message"]!="")?$this->input->post("message", true):"";

            if($email!="" && $message!=""){
                $result = $this->email
                    ->from("no-reply@dubaitourism.ae")
                    ->to($email)
                    ->subject($subject)
                    ->message($message)
                    ->send();
                if ($result) {
                    $this->_data['msg'] = "Email sent successfully";
                    $this->_data['response'] = "success";

                } else {

                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['msg'] = "Mandatory parameters are missing";
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";

        }



	}

	function checkVMSConnectivity(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $data = $this->health_model->doAuthenticationForVMS();

		
            if(isset($data["is_connected"]) && $data["is_connected"]=="yes"){
                $this->_data["response"]= "VMS connected successfully";
            }else if(isset($data["response"]) && $data["response"]!=""){
                $this->_data["response"] =  $data["response"];
            }else
            {
                $this->_data["response"] =  "No response from VMS";
            }
            $this->load->view('admin/health_view_vms', $this->_data);
        }else{
            echo "Access denied";
        }


    }

    function checkEpermitConnectivity(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $data = $this->health_model->doEpermitAuthenticationForHealthCheckup();
            $this->output($data);
        }else{
            echo "Access denied";
        }

    }

    private  function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }







}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */