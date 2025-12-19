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
class Send_emails_controller extends CI_Controller {
	protected $_data 				= array();
	protected $_admin_profile 		= array();

	public function __construct()
	{
        parent::__construct();
		$this->load->model('admin/sql_model');
        $this->load->model('admin/vms_email_model');
        $this->load->library('email');
    }

    function index(){
	    echo "welcome";
    }


    function sendViolationEmailToEstablishment()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $responseArray = array("response"=>"error");


            $taskID =  (isset($_POST["taskID"]) && $_POST["taskID"]!="" && is_numeric($_POST["taskID"]))?customSanitize($this->input->post("taskID", true)):"";
            $extraEmail =  (isset($_POST["extraEmail"]) && $_POST["extraEmail"]!="")?customSanitize($this->input->post("extraEmail", true)):"";

            if(isset($taskID) && $taskID!="")
            {

                $taskData = $this->vms_email_model->getTaskDetailByID($taskID);


                if(isset($taskData["task_id"]) && $taskData["task_id"]!="" && is_numeric($taskData["task_id"]))
                {
                    $company_data  = $this->sql_model->get_table_colums("companies", " id, extra_email, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no , pro_name,pro_contact_no, contact_designation, contact_provider_name,contact_provided_by  ", " WHERE id = ".$taskData["company_id"]."", true);
                    $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                    $email = "";

                    if($company_data["pro_email"]!=""){
                        $email =$company_data["pro_email"];
                    }else if($company_data["email_address"]!=""){
                        $email = $company_data["email_address"];
                    }

                    if(isset($extraEmail) && $extraEmail!=""){
                        $email.= ($email!="")? ",".$extraEmail:$extraEmail;
                    }


                    if(isset($taskData["is_dst_category"]) && $taskData["is_dst_category"]==1)
                    {

                        $subject = "Inspection Result for the DST Sustainability Requirements";

                        if($email!="")
                        {
                            if(file_exists(FILE_SERVER_PATH.$taskID.".html"))
                            {
                                $path = base_url()."uploads/".$taskID.".html";
                                $curl = curl_init();
                                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($curl, CURLOPT_URL, $path);
                                $message = curl_exec($curl) ;
                                curl_close($curl);

                                // $my_file = file_get_contents(FILE_SERVER_PATH.$taskID.".html");



                                $result = $this->email
                                    ->from(FROM_EMAIL)
                                    ->to($email)
                                    ->subject($subject)
                                    ->message($message)
                                    ->send();

                                if($result){
                                    $responseArray["response"] = "success";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                }else{
                                    $responseArray["response"]  ="error";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                }

                            }else{

                                $Violations_data = $this->vms_email_model->getTaskUnmetHistory($taskID);

                                $selected_template_for_dst_email = "admin/email/dst_inspection_email_template";
                                if(isset($Violations_data) && is_array($Violations_data) && count($Violations_data) > 0)
                                {
                                    $selected_template_for_dst_email = "admin/email/dst_unmet_inspection_email_template";
                                    $this->_data["workingDays"]= $this->vms_email_model->getDSTFollowUpDays();
                                }


                                $this->_data["company_data"] = $company_data;
                                $this->_data["inspector_data"] = $this->sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$taskData["inspector"]["inspectorID"]."", true);
                                $this->_data["expected_violations"] =   $Violations_data;
                                $this->_data["site_url"] = base_url();
                                $this->_data["completed_date"] =  date('d/m/Y', strtotime($taskData["completed_date"]));
                                $this->_data["completed_time"] =  date('h:i A', strtotime($taskData["completed_date"]));
                                $this->_data["contact_provider_name"] = $company_data["contact_provider_name"];
                                $this->_data["contact_provider_designation"] = ($company_data["contact_provided_by"]!="")?$designationArb[$company_data["contact_provided_by"]]:$designationArb[5];
                                $this->_data["contact_no"] = $company_data["pro_contact_no"];
                                $this->_data["externalNotes"] = $taskData["externalNotes"];

                                $this->_data["taskID"] = $taskID;
                                $message =$this->load->view($selected_template_for_dst_email,$this->_data,TRUE);
                                /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                                     $email.= ",".$company_data["extra_email"];
                                 }*/

                                file_put_contents(FILE_SERVER_PATH.$taskID.".html", $message);

                                //no-reply@dubaitourism.ae
                                $result = $this->email
                                    ->from(FROM_EMAIL)
                                    ->to($email)
                                    ->subject($subject)
                                    ->message($message)
                                    ->send();


                                if($result){
                                    $responseArray["response"]  = "success";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                }else{
                                    $responseArray["response"]  ="error";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                }
                            }
                        }


                    }else
                    {
                        $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";


                        $company_data  = $this->sql_model->get_table_colums("companies", " id, extra_email, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no , pro_name,pro_contact_no, contact_designation, contact_provider_name,contact_provided_by  ", " WHERE id = ".$taskData["company_id"]."", true);
                        $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                        $email = "";

                        if($company_data["pro_email"]!=""){
                            $email =$company_data["pro_email"];
                        }else if($company_data["email_address"]!=""){
                            $email = $company_data["email_address"];
                        }

                        if(isset($extraEmail) && $extraEmail!=""){
                            $email.= ($email!="")? ",".$extraEmail:$extraEmail;
                        }

                        if($email!="")
                        {

                            if(file_exists(FILE_SERVER_PATH.$taskID.".html"))
                            {
                                $path = base_url()."uploads/".$taskID.".html";
                                $curl = curl_init();
                                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($curl, CURLOPT_URL, $path);
                                $message = curl_exec($curl) ;
                                curl_close($curl);

                                // $my_file = file_get_contents(FILE_SERVER_PATH.$taskID.".html");



                                $result = $this->email
                                    ->from(FROM_EMAIL)
                                    ->to($email)
                                    ->subject($subject)
                                    ->message($message)
                                    ->send();



                                if($result){
                                    $responseArray["response"] = "success";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                }else{
                                    $responseArray["response"]  ="error";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                }


                            }else{

                                $Violations_data = $this->vms_email_model->getTaskViolationHistory($taskID);

                                $resultTDAmount = array();
                                //$this->_data["OriginalAmount"] = $resultTDAmount;
                                $this->_data["TotalAmount"] = (isset($taskData["TotalAmount"]) && $taskData["TotalAmount"]!="")?$taskData["TotalAmount"]:0;

                                $this->_data["company_data"] = $company_data;
                                $this->_data["inspector_data"] = $this->sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$taskData["inspector"]["inspectorID"]."", true);
                                $this->_data["expected_violations"] =   $Violations_data;
                                $this->_data["site_url"] = base_url();
                                $this->_data["completed_date"] =  date('d/m/Y', strtotime($taskData["completed_date"]));
                                $this->_data["completed_time"] =  date('h:i A', strtotime($taskData["completed_date"]));
                                $this->_data["contact_provider_name"] = $company_data["contact_provider_name"];
                                $this->_data["contact_provider_designation"] = ($company_data["contact_provided_by"]!="")?$designationArb[$company_data["contact_provided_by"]]:$designationArb[5];
                                $this->_data["contact_no"] = $company_data["pro_contact_no"];
                                $this->_data["externalNotes"] = $taskData["externalNotes"];
                                $this->_data["hh_unit_permits"] =  array();
                                $selected_page = "inspection_email_template";

                                $hh_packageTask = $this->sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
                                if(is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                                {
                                    $this->_data["hh_unit_permits"] =  $this->vms_email_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $taskID);
                                    $selected_page = "hh_inspection_email_template";
                                }

                                $this->_data["taskID"] = $taskID;
                                $message =$this->load->view("admin/email/".$selected_page,$this->_data,TRUE);
                                /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                                     $email.= ",".$company_data["extra_email"];
                                 }*/

                                file_put_contents(FILE_SERVER_PATH.$taskID.".html", $message);

                                $result = $this->email
                                    ->from(FROM_EMAIL)
                                    ->to($email)
                                    ->subject($subject)
                                    ->message($message)
                                    ->send();


                                if($result){
                                    $responseArray["response"]  = "success";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                }else{
                                    $responseArray["response"]  ="error";
                                    $this->sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                }
                            }
                        }
                    }
                }


            }
            $this->output(  $responseArray);
        }else{
            echo "Access denied";
        }


    }

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }




}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */