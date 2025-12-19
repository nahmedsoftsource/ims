<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class UnfinshedPoolTaskNotification extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{

		parent::__construct();

		$this->load->model('admin/sql_model');
		$this->load->model('admin/pool_model');
        $this->load->library('email');
        ini_set('display_errors', 0);
    }

	public function index()
	{
        echo "Access Denied";
    }

    function sendNotificationtoHOS()
    {
       

        $data = $this->pool_model->getListofunFinishedPoolTasks();
		
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $pool)
            {
               
                $this->_data["inspector_name"] = $pool["inspector_name"];
                $this->_data["company_name"] = $pool["company_name"];
                $this->_data["book_datetime"] = date('Y-m-d h:i a', strtotime($pool['book_datetime']));
                $type= "";
                if($pool["subvenu_verification_id"] > 0 )
                {
                    $type = "Subvenue verification";
                }
                else if($pool["complaintId"] > 0 )
                {
                    $type = "Complaint";
                }
                else if($pool["record_id"] > 0 &&  $pool["record_id"]=="classification_unit" )
                {
                    $type = "Unit Classification";
                }
                else if($pool["record_id"] > 0 &&  $pool["record_id"]=="operator_registration" )
                {
                    $type = "Operator Registration";
                }

                if($type != "")
                {
                    
                    $this->_data["type"] = $type;
                    
                    $message =$this->load->view("admin/email/pool_unfinshed_tasks_email_template",$this->_data,TRUE);
                    /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                     $email.= ",".$company_data["extra_email"];
                     }*/
                    
                    $email =  "";
                    if(isset($pool["hos_email"]) && $pool["hos_email"]!="")
                    {
                        $email = $pool["hos_email"];
                    }
                    
                    $fileName = $pool["id"]."_Pool_notification"."_".time().".html";
                    file_put_contents(FILE_SERVER_PATH.$fileName, $message);
                    
                    
                    $subject = "Grabbed pool task notification";
                    //no-reply@dubaitourism.ae
                    $this->email
                    ->from(FROM_EMAIL)
                    ->to($email)
                    ->subject($subject)
                    ->message($message)
                    ->send();
                    
                }
                
            }
        }


      

    }







}
/* End of file UnfinshedPoolTaskNotification.php.php */
/* Location: ./application/controllers/UnfinshedPoolTaskNotification.php.php */