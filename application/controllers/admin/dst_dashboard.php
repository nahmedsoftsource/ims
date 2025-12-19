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

class Dst_dashboard extends CI_Controller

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
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="cst" )
            die("You are not allowed, Please contact with IT department for Group");
        else if( $this->_role =="itadmin")
            die("Access denied");




    }


    function index()
    {
        $ListID = $this->_admin_profile["ListID"];

        $this->_data['completed_tasks'] =  $this->sql_model->countRecord('tasks', 'id', " WHERE (task_status= 'unfinished' OR task_status = 'completed' ) AND list_id = ".$ListID."");
        $this->_data['pending_tasks'] =  $this->sql_model->countRecord('tasks', 'id', " WHERE (task_status= 'notstarted'  ) AND list_id = ".$ListID."");
        $this->_data['started_tasks'] =  $this->sql_model->countRecord('tasks', 'id', " WHERE (task_status= 'started'  ) AND list_id = ".$ListID."");
        $this->_data['inspectors'] =  $this->sql_model->countRecord('inspectors', 'id');
        $this->_data['violations'] =  $this->admin_model->getDSTViolationCount($ListID);
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dst/dst_dashboard', $this->_data);
        $this->load->view('admin/footer', $this->_data);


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
            }else if (strlen($new_pass) < 8) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must be more than 8 characters long.";
            } else if (strtolower($new_pass) == $new_pass) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must contain at least one upper case character";
            } else if (strtoupper($new_pass) == $new_pass) {
                $this->_data["response"] = "error";
                $this->_data["msg"] = "The password must contain at least one lower case character";
            } else {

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

