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

class Group_admin extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_role ;
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->session->set_userdata('current_controller', 'groups');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/group_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->library('encrypt');
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  (isset($this->_admin_profile["group_id"]))?$this->_admin_profile["group_id"]:0;

        if(($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="cst" ||  $this->_role =="dst") )
            die("Access denied");


    }


    function index()
    {


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->group_model->getAdminListing($this->_admin_profile['admin_id']);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/admin_groups/admin_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }




    function  add_admin()
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("username", true) && $this->input->post("password", true)) {
                    if ($this->input->post("username", true) == "" || $this->input->post("password", true) == "") {
                        $this->_data['msg'] = "Mandatory parameters are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {

                        $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
                        $admin_password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                        $role = (isset($_POST["role"]) && $_POST["role"]!="")?$this->input->post("role", true):"";

                        if($username!="" && $admin_password!="" && $role!="")
                        {

                             if (strlen($admin_password) < 12) {
                                $this->_data["response"] = "error";
                                $this->_data["msg"] = "The password must be 12 characters long.";
                                 $this->_data['data'] = $_POST;
                             } else if (strtolower($admin_password) == $admin_password) {
                                $this->_data["response"] = "error";
                                $this->_data["msg"] = "The password must contain at least one upper case character";
                                 $this->_data['data'] = $_POST;
                             } else if (strtoupper($admin_password) == $admin_password) {
                                $this->_data["response"] = "error";
                                $this->_data["msg"] = "The password must contain at least one lower case character";
                                 $this->_data['data'] = $_POST;
                            }
                             else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $admin_password)){
                                $this->_data["response"] = "error";
                                $this->_data["msg"] = "The password must contain at least one special character";
                                 $this->_data['data'] = $_POST;
                            }
                            else{

                                $fieldArray = array("admin_name"=>$username, "admin_password"=>md5($admin_password) , "role"=>$role,  "admin_status"=>1);

                                if(isset($_POST["group_id"]) && $_POST["group_id"]!=""){
                                    $fieldArray["group_id"] = $this->input->post("group_id", true);
                                }

                                $admin_id = $this->sql_model->insertRecord('admin', $fieldArray);
                                if ($admin_id) {

                                    $this->_data['msg'] = lang("admin_success_msg");
                                    $this->_data['response'] = "success";

                                    $this->session->set_flashdata("success", lang("admin_success_msg"));
                                    redirect("/admin/group_admin/add_admin");
                                } else {
                                    $this->_data['msg'] = "There is something wrong, try again";
                                    $this->_data['response'] = "error";
                                }
                            }

                        }else{
                            $this->_data['msg'] = "Mandatory parameters are missing";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }

                    }
                }
            }


            $this->_data["groups"] =  $this->admin_model->get_table_colums("admin_groups");


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/admin_groups/add_admin', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function  edit_admin($admin_id="")
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if ($this->input->post("username", true) && $this->input->post("id", true)) {

                $admin_id =  $this->input->post("id", true);

                if ($this->input->post("username", true) == "" || $this->input->post("role", true) == "") {
                    $this->_data['msg'] = "Mandatory parameters are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {


                    $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
                    $admin_status = (isset($_POST["admin_status"]) && $_POST["admin_status"]!="")?$this->input->post("admin_status", true):"";
                    $role = (isset($_POST["role"]) && $_POST["role"]!="")?$this->input->post("role", true):"";
                    $Password = (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";
                    $Response = "";
                    $Msg = "";
                    $passwordFlag = true;
                    if($username!="" && $admin_status!="" && $role!="")
                    {

                        if($Password!="")
                        {
                             if (strlen($Password) < 12) {
                                 $Response = "error";
                                $Msg = "The password must be 12 characters long.";
                                $passwordFlag=  false;

                            } else if (strtolower($Password) == $Password) {
                                 $Response = "error";
                                 $Msg = "The password must contain at least one upper case character";
                                 $passwordFlag=  false;

                             } else if (strtoupper($Password) == $Password) {
                                $Response = "error";
                                $Msg = "The password must contain at least one lower case character";
                                $passwordFlag=  false;
                            }
                             else if(!preg_match('/[~!@#$%^&*(),.?":{}|<>|;\'_+]/', $Password)) {
                                $Response = "error";
                                $Msg = "The password must contain at least one special character";
                                $passwordFlag=  false;
                            }
                        }

                        if($passwordFlag)
                        {
                            $fieldArray = array("admin_name"=>$username,  "role"=>$role, "admin_status"=> $admin_status);

                            if($this->input->post("role", true) == "itadmin" || $this->input->post("role", true) == "cst" ||  $role=="dst"){
                                $fieldArray["group_id"] = NULL;
                            }
                            else if( $this->input->post("role", true) == "bsadmin" && isset($_POST["group_id"]) && $_POST["group_id"]!=""){
                                $fieldArray["group_id"] = $this->input->post("group_id", true);
                            }


                            if(isset($_POST["password"]) && $_POST["password"]!=""){
                                $fieldArray["admin_password"] = md5($this->input->post("password", true));
                            }

                            if ($this->sql_model->updateRecord('admin', $fieldArray, array("admin_id"=>$admin_id)))
                            {
                                $this->_data['msg'] = lang("admin_edit_success_msg");
                                $this->_data['response'] = "success";
                                $this->session->set_flashdata("success", lang("admin_edit_success_msg"));
                                redirect("/admin/group_admin/edit_admin/".$admin_id);
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }

                        }else{
                            $this->_data['msg'] = $Msg;
                            $this->_data['response'] = $Response;
                            $this->_data['data'] = $_POST;
                        }
                    }else{

                        $this->_data['msg'] = "Mandatory parameters are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    }

                }
            }

            if($admin_id!="" && is_numeric($admin_id) && $admin_id > 0)
            {
                $this->_data["groups"] =  $this->admin_model->get_table_colums("admin_groups");
                $this->_data["data"] =  $this->admin_model->get_table_colums("admin", "*", " WHERE admin_id= ".$admin_id."", true);

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/admin_groups/update_admin', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }

        }
        else
        {
            $this->load->view("admin/404");
        }
    }


     function  edit_group($group_id="")
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if ($this->input->post("id", true) && $this->input->post("group_name", true) && $this->input->post("group_name_arabic", true)) {

                $group_id =  $this->input->post("id", true);
                if ($this->input->post("group_name", true) == "" || $this->input->post("group_name_arabic", true) == "") {
                    $this->_data['msg'] = lang("label_ins_groupname_required");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {

                    if ($this->sql_model->updateRecord('admin_groups', array("group_name"=>$this->input->post("group_name", true), "group_name_arabic"=>$this->input->post("group_name_arabic", true)) , array("id"=>$group_id) ))
                    {
                        $this->_data['msg'] = lang("group_success_msg");
                        $this->_data['response'] = "success";

                        $this->session->set_flashdata("success", "Group updated successfully");
                        redirect("/admin/groups/edit_group/".$group_id);
                    } else {
                        $this->_data['msg'] = "There is something wrong, try again";
                        $this->_data['response'] = "error";
                    }
                }
            }

            if($group_id!="" && is_numeric($group_id) && $group_id > 0){

                $this->_data["data"] =  $this->admin_model->get_table_colums("admin_groups", "*", " WHERE id = ".$group_id."", true);

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/admin_groups/edit_admin_group', $this->_data);
                $this->load->view('admin/footer', $this->_data);

            }else{
                $this->load->view("admin/404");
            }


        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function delete_group()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="")?$this->input->post("id", true):"";

            if($id!="" && is_numeric($id)){
                if($this->sql_model->deleteRecord("admin_groups", array("id"=>$id))){
                    $this->_data["response"]= "success";
                }else{
                    $this->_data["response"]= "error";
                }

            }else{
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }

    function validateUserName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $isAvailable =  true;
             $username = (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
           
            $subq =  (isset($_POST["id"]) && $_POST["id"]!="")? " AND admin_id != ".$this->input->post("id", true)."":"";
            if($username!="")
            {
                $data = $this->sql_model->get_table_colums("admin", "admin_id", " WHERE  admin_name = '".customSanitize($username)."' ".$subq."", true);
                if(is_array($data) && count($data)>0 && isset($data["admin_id"]) && $data["admin_id"]!="")
                {
                    $isAvailable = false;
                }
                $this->output(array(  'valid' => $isAvailable));
            }else{
                $this->output(array(  'valid' => $isAvailable));
            }
        }else{
            echo "Access denied";
        }

    }


    function  change_password($admin_id="")
    {
        if(is_granted("itadmin")) {

            $this->_data["admin_id"] =  $admin_id;
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/admin_groups/change_password', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function changeAdminPassword()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id"):"";
            $newPassword = $this->input->post("newPassword");

            if($id!="" && $newPassword!=""){

                if($this->sql_model->updateRecord("admin", array("admin_password"=>md5($newPassword)), array("admin_id"=>$id) ))
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] ="error";
                    $this->_data["response"] = "There is something wrong";
                }

            }else{
                $this->_data["response"] = "error";
                $this->_data["response"] = "There is something wrong";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }



    /** Assigned group section end*/

    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

