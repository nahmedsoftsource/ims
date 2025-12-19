<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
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

class Request_to_attend extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();

    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'request_to_attend');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/request_to_atten_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->helper("url");
        $this->load->library('email');
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];


        if( $this->_admin_profile['admin_profile']["role"]!="cst" &&
            $this->_admin_profile['admin_profile']["role"]!="hos" &&
            $this->_admin_profile['admin_profile']["role"]!="bsadmin")
        {
            die("You are not allowed, Please contact with IT department for Group");
        }


        //if(($this->_admin_profile['admin_profile']["role"]=="bsadmin" || $this->_admin_profile['admin_profile']["role"]=="itadmin")  &&  $this->_group_id =="" )die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->requestToAttendListing();
    }

    function requestToAttendListing()
    {
         $total_records = $this->sql_model->countRecord('establishments_request_to_atten', 'id' );

        $config = array();
        $config["base_url"] = base_url() . "admin/request_to_attend/requestToAttendListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $parameters = array("limit"=>$config["per_page"], "start"=>$page);
        $this->_data['data'] = $this->request_to_atten_model->getRequestToAttendRecords($parameters);
        $this->_data["departments"] = $this->sql_model->get_table_colums('contact_departments');
        $this->_data["admin_profile"]=  $this->_admin_profile;

        $this->_data["complaint_notifications"] = $this->sql_model->get_table_colums("complaint_notifications", "*", " where is_read = 0 ");



        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/request_to_attend', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function requestToAttendListingAjax()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $config = array();
            $config["base_url"] = base_url() . "admin/request_to_attend/requestToAttendListingAjax";
            $parameters = array();

            if(isset($_POST["company"]) && $_POST["company"]!="" && is_numeric($_POST["company"])){
                $parameters["company_id"]= customSanitize($this->input->post("company", true));
            }

            if(isset($_POST["dept_id"]) && $_POST["dept_id"]!="" && is_numeric($_POST["dept_id"])){
                $parameters["dept_id"]= customSanitize($this->input->post("dept_id", true));
            }
            if(isset($_POST["created_by"]) && $_POST["created_by"]!=""){
                $parameters["created_by"]= customSanitize($this->input->post("created_by", true));
            }
            if(isset($_POST["created_date"]) && $_POST["created_date"]!="" && validateDate($_POST["created_date"])){
                $parameters["created_date"]= customSanitize($this->input->post("created_date", true));
            }
            if(isset($_POST["date_to_attend"]) && $_POST["date_to_attend"]!="" && validateDate($_POST["date_to_attend"])){
                $parameters["date_to_attend"]= customSanitize($this->input->post("date_to_attend", true));
            }
            $total_records = $this->request_to_atten_model->getRequestToAttendRecordsCount($parameters);

            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;
            $parameters["limit"] =$config["per_page"];
            $parameters["start"]=$page;

            $this->_data['data'] = $this->request_to_atten_model->getRequestToAttendRecords($parameters);
            $this->_data["departments"] = $this->sql_model->get_table_colums('contact_departments');
            $this->_data["admin_profile"]=  $this->_admin_profile;

            $this->load->view('admin/company/request_to_attend_ajax', $this->_data);
        }else{
            echo "Access denied";
        }


    }


    function validateDateTime($date, $format = 'Y-m-d h:i A'){
        $d = DateTime::createFromFormat($format, $date);

        return $d && $d->format($format) === $date;
    }

    function add_request()
    {
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            if($this->input->post("companyID", true)!=""  && $this->input->post("date_to_attend", true)!="" )
            {

                $companyID = (isset($_POST["companyID"]) && is_numeric($_POST["companyID"]))?$this->input->post("companyID", true):"";
                $date_to_attend = (isset($_POST["date_to_attend"]) && $_POST["date_to_attend"]!="" && $this->validateDateTime($_POST["date_to_attend"])) ?date("Y-m-d H:i:s",strtotime(customSanitize($this->input->post("date_to_attend", true))) ):"";
                $dept_id = (isset($_POST["dept_id"]) && is_numeric($_POST["dept_id"]))?$this->input->post("dept_id", true):"";
                $notes = (isset($_POST["notes"]) && $_POST["notes"]!="")?customSanitize($this->input->post("notes", true)):"";
                $pro_name = (isset($_POST["pro_name"]))?$this->input->post("pro_name", true):"";
                $pro_email = (isset($_POST["pro_email"]))?customSanitize($this->input->post("pro_email", true)):"";
                $pro_contact_no = (isset($_POST["pro_contact_no"]))?$this->input->post("pro_contact_no", true):"";
                $additional_emails = (isset($_POST["additional_emails"]))?customSanitize($this->input->post("additional_emails", true)):"";
                $currentTime = time();
                $requestDateTime = 0;
                if($date_to_attend!="")
                {
                    $requestDateTime = strtotime($date_to_attend);
                }


                $fieldArray = array("companyID"=>$companyID, "date_to_attend"=>$date_to_attend, "dept_id"=>$dept_id,"notes"=>$notes, "additional_emails"=>$additional_emails, "creater_id"=>$this->_admin_profile['admin_profile']["admin_id"]);

                if($date_to_attend!="" &&  $companyID != "" &&  $dept_id != "" &&   $requestDateTime >=$currentTime )
                {
                    if($this->_admin_profile['admin_profile']["role"]=="bsadmin")
                    {
                        $fieldArray["created_by"]="Admin";
                    }
                    else if($this->_admin_profile['admin_profile']["role"]=="hos")
                    {
                        $fieldArray["created_by"]="HOS";
                    }
                    else if($this->_admin_profile['admin_profile']["role"]=="cst")
                    {
                        $fieldArray["created_by"]="Customer Service Team";
                    }
                    $RequestToAttendID = $this->sql_model->insertRecord("establishments_request_to_atten", $fieldArray);

                    if($RequestToAttendID!="" && is_numeric($RequestToAttendID))
                    {
                        $this->_data['msg'] = lang("label_ins_added");
                        $this->_data['response'] = "success";

                        //get company details

                        $this->_data["company_data"]= $this->sql_model->get_table_colums("companies", " id, extra_email, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no , pro_name,pro_contact_no, contact_designation, contact_provider_name,contact_provided_by  ", " WHERE id = ".$companyID."", true);
                        $this->_data["department_data"]= $this->sql_model->get_table_colums("contact_departments", " id,department_name, department_name_arabic", " WHERE id = ".$dept_id."", true);
                        $this->_data["notes"]= $notes;
                        $this->_data["date_to_attend"]= $date_to_attend;
                        //send email to company
                        $this->load->library('email');
                        $message =$this->load->view("admin/email/request_to_attend_email_template",$this->_data,TRUE);
                        file_put_contents(FILE_SERVER_PATH.$RequestToAttendID."_request_to_attend.html", $message);
                        $email= $pro_email;
                        $subject= "Request to attend  - طلب الحضور";

                        if(isset($additional_emails) && $additional_emails!=""){
                            $email.= ($email!="")? ",".$additional_emails:$additional_emails;
                        }
                        $result = $this->email
                            ->from("no-reply@dubaitourism.ae")
                            ->to($email)
                            ->subject($subject)
                            ->message($message)
                            ->send();

                        $this->session->set_flashdata("success", lang("label_rta_added"));
                        redirect("/admin/request_to_attend/add_request");
                    }else{
                        $this->_data['msg'] = "There is something wrong, try again";
                        $this->_data['response'] = "error";
                    }

                }else{
                    $this->_data['msg'] = lang("label_mandatory_field");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                }

            }else{
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["departments"] = $this->sql_model->get_table_colums('contact_departments');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/add_request_to_attend', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }



    function approveRequest()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="")
            {
                $request_data = $this->sql_model->get_table_colums('request_to_attent', '*', ' where id=' . $id . '', true);
                $company_data = $this->sql_model->get_table_colums('companies', '*', ' where id=' . $request_data['company_id'] . '', true);
                if ($this->sql_model->updateRecord('request_to_attent', array('request_status' => 'approved'), array('id' => $id))) {




                    /* $subject = 'Dubai Tourism request to attend';
                     $body = 'Your request has been approved by Dubai Tourism, you are requested to be available on '.$request_data['attend_date'].'';
                     $result = $this->email
                        ->from('info@dubaitourism')
                        ->to($company_data['email_address'])
                        ->bcc('anthonyroi89@gmail.com')
                        ->subject($subject)
                        ->message($body)
                        ->send();*/
                    /*
                                $to = $company_data['email_address']
                                $subject =  'Dubai Tourism request to attend';
                                $txt ='Your request has been approved by Dubai Tourism, you are requested to be available on '.$request_data['attend_date'].'';
                                $headers = "From: info@dubaitourism.com" . "\r\n" .
                                "CC: anthonyroi89@gmail.com";

                                mail($to,$subject,$txt,$headers);*/


                    $this->_data['response'] = 'success';
                } else {
                    $this->_data['response'] = 'error';
                }
            }else{
                $this->_data['response'] = 'error';
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function changeRequestDate()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            $date  = (isset($_POST["date"]) && $_POST["date"]!="")?$this->input->post('date'):"";
            if($id!="" && $date!="")
            {
                if($this->sql_model->updateRecord('request_to_attent', array('attend_date'=>$date), array('id'=>$id)))
                {
                    $this->_data['response'] = "success";
                }
                else
                {
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";

        }

    }

    function get_company_details()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            //$id = $this->input->post('id', true);

            if($id!="" && is_numeric($id))
            {
                $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");


                $data = $this->sql_model->get_table_colums("companies", "id, pro_name, pro_email, pro_contact_no, email_address, phone_no, landline, contact_designation, contact_provider_name, contact_provided_by", " WHERE id=".$id."" ,true);
                if(is_array($data) && count($data)>0)
                {
                    if($data['contact_designation']!=""){
                        $contact_designation   = ($this->_data['site_lang']=="english")?$designationEng[$data['contact_designation']]:$designationArb[$data['contact_designation']];
                    }else{
                        $contact_designation   = ($this->_data['site_lang']=="english")?$designationEng[5]:$designationArb[5];

                    }

                    $data["designation"]=$contact_designation;
                    $data["label_t_pro_name"]=$contact_designation.lang("label_t_pro_name");
                    $data["label_t_pro_email"]=$contact_designation.lang("label_t_pro_email");
                    $data["label_t_pro_contact"]=$contact_designation.lang("label_t_pro_contact");

                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
            }

            $this->output($this->_data);
        }else{
         echo "Access denied";
        }

    }

    function searchCompanyByName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST["query"]))
            {

                $query =  (isset($_POST["query"]) && $_POST["query"]!="")?customSanitize($this->input->post('query', true)):"";
                $data= $this->sql_model->get_searched_companies(array("query"=>$query, "site_lang"=>$this->_data['site_lang'] , "licenseNo"=>$query));
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }
                else
                {
                    $this->_data["response"] = "error";
                }

                $this->output($this->_data);
            }
        }else{
            echo "Access denied";
        }



    }

    function getRequestToAttendSummary()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
           // $id = $this->input->post("id", true);
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="" && is_numeric($id))
            {
                $data = $this->request_to_atten_model->getRequestToAttendDetails($id);
                if(is_array($data) && count($data) >0)
                {
                    $data["entry_datetime"]= date("Y-m-d h:i A", strtotime($data["entry_datetime"]));
                    $data["date_to_attend"]= date("Y-m-d h:i A", strtotime($data["date_to_attend"]));
                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function markRequestToAttendAsActioned()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            // $id = $this->input->post("id", true);
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="" && is_numeric($id))
            {
                if($this->_admin_profile['admin_profile']["role"]=="bsadmin")
                {
                    $actioned_by="Admin";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="hos")
                {
                    $actioned_by="HOS";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="cst")
                {
                    $actioned_by="Customer Service Team";
                }

                $actioned_by_id = $this->_admin_profile['admin_profile']["admin_id"];
                if($this->sql_model->updateRecord("establishments_request_to_atten", array("actioned"=>1, "actioned_by"=>$actioned_by, "actioned_by_id"=>$actioned_by_id), array("id"=>$id)))
                {
                    $this->_data["response"]="success";
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function escalateRequestToAttend()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]))?$this->input->post("id", true):"";
            $notes = (isset($_POST["notes"]))?customSanitize($this->input->post("notes", true)):"";

            if($id!="" && is_numeric($id) && $notes!="")
            {
                $fieldArray= array("request_id"=>$id, "admin_id"=>$this->_admin_profile['admin_profile']["admin_id"], "notes"=>$notes );
                if($this->_admin_profile['admin_profile']["role"]=="bsadmin")
                {
                    $fieldArray["admin_type"]="Admin";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="hos")
                {
                    $fieldArray["admin_type"]="HOS";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="cst")
                {
                    $fieldArray["admin_type"]="Customer Service Team";
                }

                if($this->sql_model->insertRecord("escalate_requests", $fieldArray)){
                    $escalated_by = $fieldArray["admin_type"];
                    $escalated_by_id = $this->_admin_profile['admin_profile']["admin_id"];
                    $this->sql_model->updateRecord("establishments_request_to_atten", array("escalated"=>1, "escalated_by"=>$escalated_by, "escalated_by_id"=>$escalated_by_id), array("id"=>$id));
                    $this->_data["response"]="success";
                    $this->_data["data"] = $this->request_to_atten_model->getEscalateRequestToAttendNotes($id);
                }else{
                    $this->_data["response"]="error";
                }

            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function getEscalateRequestToAttendNotes()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]))?$this->input->post("id", true):"";

            if($id!="" && is_numeric($id))
            {
                $data = $this->request_to_atten_model->getEscalateRequestToAttendNotes($id);
                if(is_array($data) && count($data) >0)
                {
                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function  departments()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] =  $this->sql_model->get_table_colums('contact_departments');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/contact_departments', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function add_department()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $department_name = (isset($_POST["department_name"]) && $_POST["department_name"]!="")?customSanitize(trim($this->input->post("department_name", true))):"";
            $department_name_arabic = (isset($_POST["department_name_arabic"]) && $_POST["department_name_arabic"]!="")?customSanitize(trim($this->input->post("department_name_arabic", true))):"";


            if($department_name!="" && $department_name_arabic!="")
            {
                if($this->sql_model->insertRecord("contact_departments", array("department_name"=>$department_name, "department_name_arabic"=>$department_name_arabic)))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("added_success_msg"));
                    redirect("/admin/request_to_attend/add_department/");
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/add_contact_department', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_department($ID = "")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $ID = (isset($_POST["ID"]) && is_numeric($_POST["ID"]))?$this->input->post("ID"):"";
            $department_name = (isset($_POST["department_name"]) && $_POST["department_name"]!="")?customSanitize(trim($this->input->post("department_name", true))):"";
            $department_name_arabic = (isset($_POST["department_name_arabic"]) && $_POST["department_name_arabic"]!="")?customSanitize(trim($this->input->post("department_name_arabic", true))):"";

            if($ID!="" && $department_name!="" && $department_name_arabic!="")
            {
               // $department_name = (isset($_POST["department_name"]))?$this->input->post("department_name", true):"";
               // $department_name_arabic = isset($_POST["department_name_arabic"])?$this->input->post("department_name_arabic", true):"";
                if($this->sql_model->updateRecord("contact_departments", array("department_name"=>$department_name, "department_name_arabic"=>$department_name_arabic), array("id"=>$ID)) )
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("updated_success_msg"));
                    redirect("/admin/request_to_attend/edit_department/".$ID);
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        if($ID!="" && is_numeric($ID))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] =  $this->sql_model->get_table_colums("contact_departments", "*", " WHERE id = ".$ID."", true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/edit_contact_department', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }

    }
    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

