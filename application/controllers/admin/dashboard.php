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

class Dashboard extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_role ;
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'dashboard');
        $this->_admin_profile = $this->session->userdata('admin_profile');

        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->helper('cookie');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  $this->_admin_profile["group_id"];


    }


    function index()
    {

        $licenseAlert = get_cookie('LicenseAlert');
        $this->_data["first_time"] = "no";

       //$this->setLicenseAlert("show");

        if($licenseAlert== false)
        {
            $this->setLicenseAlert("show");
            $this->_data["first_time"] = "yes";
        }


        if($this->_group_id =="" &&  ($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="dst"   ||  $this->_role =="cst") )
            die("You are not allowed, Please contact with IT department for Group");
        else if( $this->_role =="itadmin")
            die("Access denied");


        $this->_data['groups'] =  $this->sql_model->countRecord('groups', 'id');
        $insCond = "";
        if($this->_role == "hos" && $this->_group_id!=""){
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND  group_id = ".$this->_group_id."";
        }else if($this->_group_id!=""){
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $this->_data['inspector_count'] =  $this->sql_model->countRecord('inspectors', 'id', $insCond);

        $this->_data['questionnaire_list'] =  $this->sql_model->countRecord('company_types', 'id', " WHERE group_id=".$this->_group_id."");
        $this->_data['tasks'] =  $this->sql_model->countRecord('tasks', 'id', " WHERE task_status!= 'unfinished' AND task_status != 'completed'  AND group_id = ".$this->_group_id."");


        //count record
        $completed =  $this->admin_model->countTaskRecord( array("status"=>"completed", "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"] , "group_id"=>$this->_group_id) );
        $unfinshed =  $this->admin_model->countTaskRecord( array("status"=>"unfinished", "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"] , "group_id"=>$this->_group_id));

        $this->_data['completed'] = ($completed+$unfinshed);
        $this->_data['inspecting'] =  $this->admin_model->countTaskRecord(array("status"=>"started", "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"] , "group_id"=>$this->_group_id));
        $this->_data['pending'] =  $this->admin_model->countTaskRecord(array("status"=>"notstarted", "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"] , "group_id"=>$this->_group_id));
        //$this->_data['inspector_points'] =  $this->sql_model->countRecord('inspectors', 'id');
        $this->_data['companies'] =  $this->sql_model->countRecord('companies', 'id');
        $this->_data['incidents'] =  $this->admin_model->countForIncidentReport($this->_group_id);
        $this->_data['expiredLicenses'] =  $this->admin_model->countExpiredLicenses();

        $this->_data['violations'] =  $this->admin_model->countViolationHistoryRecord($this->_admin_profile["role"], $this->_admin_profile["admin_id"], $this->_group_id);


        $this->_data["role"] = $this->_admin_profile["role"];
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dashboard_main', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    public function setLicenseAlert($show="")
    {
        $value = (isset($_POST["value"]) && $_POST["value"]!="")? $this->input->post("value", true):"hide";

        if($show!="")
        {
            $value = $show;
        }
        $cookie = array(
            "name"   => "LicenseAlert",
            "value"  => $value,
            "expire" => "120",
            "secure" => FALSE //TRUE
        );
        set_cookie($cookie);

        //$this->input->set_cookie($cookie);
    }

    function get_companies_in_range()
    {
        if($this->_group_id =="" &&  ($this->_role=="hos" ||  $this->_role =="bsadmin") )
            die("You are not allowed, Please contact with IT department for Group");
        else if( $this->_role =="itadmin")
            die("Access denied");

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $range = (isset($_POST["range"]) && $_POST["range"]!="")?$this->input->post('range'):"";
            $lat = (isset($_POST["lat"]) && $_POST["lat"]!="")?$this->input->post('lat'):"";
            $long = (isset($_POST["long"]) && $_POST["long"]!="")?$this->input->post('long'):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric( $_POST["inspector_id"]))?$this->input->post('inspector_id'):"";


            $data = $this->admin_model->get_nearest_companies($lat, $long, $range);
            if(is_array($data) && count($data)>0)
            {
                $around_companies = array();
                foreach ($data as $company) {
                    $company['is_task_assigned'] = $this->admin_model->check_if_task_assigned($company['id'], $inspector_id);
                    $around_companies[] = $company;
                }

                if($inspector_id!="")
                {
                    $inspector_data = $this->sql_model->get_table_colums('inspectors', 'status', ' WHERE id='.$inspector_id.'', true);
                    $this->_data['status'] =  (isset($inspector_data['status']))?$inspector_data['status']:"";
                }


                $this->_data['response'] = "success";
                $this->_data['data'] = $around_companies;

                $this->_data['all_inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name) as 'name'");

            }
            else
            {
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else
        {
            echo "Access denied";
        }


    }
    function get_inspectors_in_range()
    {
        if($this->_group_id =="" &&  ($this->_role=="hos" ||  $this->_role =="bsadmin") )
            die("You are not allowed, Please contact with IT department for Group");
        else if( $this->_role =="itadmin")
            die("Access denied");


        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $range = (isset($_POST["range"]) && $_POST["range"]!="")?$this->input->post('range'):"";
            $lat = (isset($_POST["lat"]) && $_POST["lat"]!="")?$this->input->post('lat'):"";
            $long = (isset($_POST["long"]) && $_POST["long"]!="")?$this->input->post('long'):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";


            $data = $this->admin_model->get_nearest_inspectors($lat, $long, $range);

            if(is_array($data) && count($data)>0)
            {
                $around_inspectors = array();
                if(isset($data) && is_array($data) && count($data) >0)
                {
                    foreach ($data as $inspector) {
                        $inspector['is_task_assigned']= array();
                        if(isset($company_id) && $company_id!="")
                        {
                            $inspector['is_task_assigned'] = $this->admin_model->check_if_task_assigned($company_id, $inspector['id']);
                        }
                        $around_inspectors[] = $inspector;
                    }
                }


                $this->_data['response'] = "success";
                $this->_data['data'] = $around_inspectors;
                $this->_data['all_inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name) as 'name'");

            }
            else
            {
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function usersRecord()
    {
      echo "Access denied";
    }



    function deleteRecord()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id  = (isset($_POST["id"]) && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            $type  = (isset($_POST["type"]))?customSanitize($this->input->post('type')):"";

            if($id!="" && is_numeric($id) && $type!="")
            {
                $condition_id = 'id';
                $table_name =  $this->get_table_name($type);
                if($type=="agroup")
                {
                    $condition_id = 'inspector_id';
                }else if($type == "admin"){
                    $condition_id = 'admin_id';
                }

                if($table_name=="tasks")
                {
                    $this->sql_model->deleteRecord("task_inspectors", array( "taskID" => $id));
                    $this->sql_model->deleteRecord("area_tasks", array( "taskID" => $id));
                    $this->sql_model->deleteRecord("subvenues_tasks", array( "taskID" => $id));
                    $this->sql_model->deleteRecord("hh_task_packages", array( "taskID" => $id));

                    $hhClassificationUnit =  $this->sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type , subvenu_verification_id", " WHERE id = ".$id."", true);

                    if(isset($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"]!= "" && is_numeric($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"] > 0)
                    {
                        if($hhClassificationUnit["record_type"] ==  "classification_unit")
                        {
                            $this->sql_model->updateRecord('hh_classification', array('status' => "Pending"), array('id' => $hhClassificationUnit["record_id"]));

                        }else{
                            $this->sql_model->updateRecord('hh_operator_registration', array('status' => "Pending"), array('id' => $hhClassificationUnit["record_id"]));

                        }
                    }else if(isset($hhClassificationUnit["subvenu_verification_id"]) &&  is_numeric($hhClassificationUnit["subvenu_verification_id"]) && $hhClassificationUnit["subvenu_verification_id"] > 0 )
                    {
                        $this->sql_model->updateRecord('subvenue_list', array('inspectionStatus' => "Pending Inspection"), array('id' => $hhClassificationUnit["subvenu_verification_id"]));
                    }


                }

                if($table_name=="vms_email_config")
                {
                    $this->sql_model->deleteRecord("vms_email_violation_listing", array( "vms_email_id" => $id));
                }

                if($table_name=="classification_categories")
                {
                    $this->sql_model->updateRecord("questions", array("classification_category_id"=>NULL), array("classification_category_id"=>$id));

                }

                if ($this->sql_model->deleteRecord($table_name, array( $condition_id => $id))) {
                    $this->_data['response'] = "success";
                } else {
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

    private  function get_table_name($key)
    {
        $table_names = array('ins'=>'inspectors', 'qlist'=>'questionnaire_list', 'aslist'=>'inspector_assigned_list',
        'question'=>'questions', 'area'=>'areas', 'type'=>'company_types', 'cgroup'=>'company_groups', 'company'=>'companies',
        'group'=>'groups', 'agroup'=>'assigned_group', 'task'=>'tasks', 'violation'=>'violations',
            'result'=>'results', 'ext_org'=>'external_org' , 'admin'=>'admin', "hos"=>"inspection_hos",
            "zone"=>"zones", "zone_assignment"=>"zone_assignment", "department"=>"contact_departments",
            "classification_category"=>"classification_categories", "email_config_violation"=>"vms_email_config", "complaint"=>"individual_complaints");
        return $table_names[$key];

    }

    function changeLanguage()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $language = (isset($_POST["language"]) && $_POST["language"]!="")?$this->input->post("language", true):"english";
            $this->session->set_userdata('site_lang', $language);
            $this->_data["response"] = "success";
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function setting()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/setting_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function changePassword()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $old_pass = (isset($_POST["old_pass"]) && $_POST["old_pass"]!="")? $this->input->post("old_pass", true):"";
            $new_pass = (isset($_POST["new_pass"]) && $_POST["new_pass"]!="")? $this->input->post("new_pass", true):"";

            if($old_pass=="" || $new_pass=="")
            {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "Old and new password are required";
            }
            else if (strlen($new_pass) < 12) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must be 12 characters long.";
            } else if (strtolower($new_pass) == $new_pass) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must contain at least one upper case character";
            } else if (strtoupper($new_pass) == $new_pass) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must contain at least one lower case character";
            }else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $new_pass))
            {
                $this->_data["msg"] = "The password must contain at least one special character";
            }else {

                if ($this->_admin_profile["role"] == "hos") {

                    $old_pass = md5($old_pass);
                    $data = $this->sql_model->get_table_colums("inspection_hos", "id", " WHERE id=" . $this->_admin_profile["admin_id"] . " AND password = '".$old_pass."'", true);
                    if (is_array($data) && count($data) > 0) {
                        if ($this->sql_model->updateRecord("inspection_hos", array("password" => md5($new_pass)), array("id" => $this->_admin_profile["admin_id"]))) {
                            $this->_data["response"] = "success";
                            $this->_data["msg"] = "Password updated successfully";
                        } else {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "There is something wrong!";
                        }
                    } else {
                        $this->_data["response"] = "error";
                        $this->_data["msg"] = "Incorrect old password";
                    }

                } else {

                    $old_pass = md5($old_pass);
                    $data = $this->sql_model->get_table_colums("admin", "admin_id", " WHERE admin_id=" . $this->_admin_profile["admin_id"] . " AND admin_password = '".$old_pass."'", true);
                    if (is_array($data) && count($data) > 0) {
                        if ($this->sql_model->updateRecord("admin", array("admin_password" => md5($new_pass)), array("admin_id" => $this->_admin_profile["admin_id"]))) {
                            $this->_data["response"] = "success";
                            $this->_data["msg"] = "Password updated successfully";
                        } else {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "There is something wrong!";
                        }
                    } else {
                        $this->_data["response"] = "error";
                        $this->_data["msg"] = "Incorrect old password";
                    }

                }
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    function logout()
    {
        $this->session->unset_userdata('admin_profile');
        $this->session->sess_destroy();
        redirect('/admin/language', 'refresh');
    }

	
	


    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

