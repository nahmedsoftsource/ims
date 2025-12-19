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

class Groups extends CI_Controller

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
        $this->_group_id = (isset( $this->_admin_profile["group_id"]))? $this->_admin_profile["group_id"]:0;

        if(($this->_role=="hos" ||  $this->_role =="bsadmin" ||  $this->_role =="cst" ||  $this->_role =="dst") )
            die("Access denied");

        //$this->_admin_profile['admin_profile'] = $this->_admin_profile;
    }


    function index()
    {



        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['data'] = $this->group_model->getAdminGroupListing();

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/admin_groups/group_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }




    function add_group()
    {
        if(is_granted("itadmin")) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("group_name", true) && $this->input->post("group_name_arabic", true)
                    && validateName($this->input->post("group_name", true)) 
                    && validateName($this->input->post("group_name_arabic", true))
                    ) {
                    if ($this->input->post("group_name", true) == "" || $this->input->post("group_name_arabic", true) == "") {
                        $this->_data['msg'] = lang("label_ins_groupname_required");
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {

                        $group_name = (isset($_POST["group_name"]) && $_POST["group_name"]!="")?customSanitize($this->input->post("group_name", true)):"";
                        $group_name_arabic = (isset($_POST["group_name_arabic"]) && $_POST["group_name_arabic"]!="")?customSanitize($this->input->post("group_name_arabic", true)):"";

                        if($group_name!="" && $group_name_arabic!="")
                        {
                            $group_id = $this->sql_model->insertRecord('admin_groups', array("group_name"=>$group_name, "group_name_arabic"=>$group_name_arabic));

                            if (isset($group_id) && $group_id!="" && is_numeric($group_id)) {

                                if(isset($_POST["inspectorIDs"]) && is_array($_POST["inspectorIDs"]) && count($_POST["inspectorIDs"]) >0)
                                {
                                    $inspectorIdListing = $this->input->post("inspectorIDs", true);

                                    foreach ($inspectorIdListing as $inspectorID)
                                    {
                                        if(isset($inspectorID) && $inspectorID!="" && is_numeric($inspectorID))
                                        {
                                            $this->sql_model->updateRecord("inspectors", array("group_id"=>$group_id), array("id"=>$inspectorID));
                                        }

                                    }
                                }

                                if(isset($_POST["hosIDs"]) && is_array($_POST["hosIDs"]) && count($_POST["hosIDs"]) >0)
                                {
                                    $hosIDsListing = $this->input->post("hosIDs", true);

                                    foreach ($hosIDsListing as $hosID)
                                    {
                                        if(isset($hosID) && $hosID!="" && is_numeric($hosID))
                                        {
                                            $this->sql_model->updateRecord("inspection_hos", array("group_id"=>$group_id), array("id"=>$hosID));
                                        }
                                    }
                                }

                                if(isset($_POST["checkListIDs"]) && is_array($_POST["checkListIDs"]) && count($_POST["checkListIDs"]) >0)
                                {
                                    $checkListIDsListing = $this->input->post("checkListIDs", true);

                                    foreach ($checkListIDsListing as $checkListID)
                                    {
                                        if(isset($checkListID) && $checkListID!="" && is_numeric($checkListID))
                                        {
                                            $this->sql_model->updateRecord("company_types", array("group_id"=>$group_id), array("id"=>$checkListID));
                                        }
                                    }
                                }

                                $this->_data['msg'] = lang("group_success_msg");
                                $this->_data['response'] = "success";

                                $this->session->set_flashdata("success", "Group '" . $this->input->post("group_name", true) . "' added successfully");
                                redirect("/admin/groups/add_group");
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }
                        }else{
                            $this->_data['msg'] = lang("label_ins_groupname_required");
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }

                    }
                }

            }

            $this->_data["inspectors"] =  $this->admin_model->get_table_colums("inspectors", "id, first_name", " WHERE group_id IS NULL OR group_id=0");
            $this->_data["categories"] =  $this->admin_model->get_table_colums("company_types", "id, type_name" ,  " WHERE group_id IS NULL OR group_id=0");
            $this->_data["hosList"] =  $this->admin_model->get_table_colums("inspection_hos", "id, full_name",  " WHERE group_id IS NULL OR group_id=0");




            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/admin_groups/add_group', $this->_data);
            $this->load->view('admin/footer', $this->_data);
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


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("id", true) && $this->input->post("group_name", true) && $this->input->post("group_name_arabic", true)) {

                    $group_id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
                    if ($this->input->post("group_name", true) == "" || $this->input->post("group_name_arabic", true) == "") {
                        $this->_data['msg'] = lang("label_ins_groupname_required");
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {

                        $group_name = (isset($_POST["group_name"]) && $_POST["group_name"]!="")?customSanitize($this->input->post("group_name", true)):"";
                        $group_name_arabic = (isset($_POST["group_name_arabic"]) && $_POST["group_name_arabic"]!="")?customSanitize($this->input->post("group_name_arabic", true)):"";

                        if($group_name_arabic!="" && $group_name!="" && $group_id!="")
                        {
                            if ($this->sql_model->updateRecord('admin_groups', array("group_name"=>$group_name, "group_name_arabic"=>$group_name_arabic) , array("id"=>$group_id) ))
                            {

                                $this->sql_model->updateRecord("inspectors", array("group_id"=>NULL), array("group_id"=>$group_id));
                                $this->sql_model->updateRecord("inspection_hos", array("group_id"=>NULL), array("group_id"=>$group_id));
                                $this->sql_model->updateRecord("company_types", array("group_id"=>NULL), array("group_id"=>$group_id));


                                if(isset($_POST["inspectorIDs"]) && is_array($_POST["inspectorIDs"]) && count($_POST["inspectorIDs"]) >0)
                                {
                                    $inspectorIDsListing = $this->input->post("inspectorIDs", true);

                                    foreach ($inspectorIDsListing as $inspectorID)
                                    {
                                        if(isset($inspectorID) && $inspectorID!="" && is_numeric($inspectorID))
                                        {
                                            $this->sql_model->updateRecord("inspectors", array("group_id"=>$group_id), array("id"=>$inspectorID));
                                        }
                                    }
                                }

                                if(isset($_POST["hosIDs"]) && is_array($_POST["hosIDs"]) && count($_POST["hosIDs"]) >0)
                                {
                                    $hosIDsListing = $this->input->post("hosIDs", true);

                                    foreach ($hosIDsListing as $hosID)
                                    {
                                        if(isset($hosID) && $hosID!="" && is_numeric($hosID))
                                        {
                                            $this->sql_model->updateRecord("inspection_hos", array("group_id"=>$group_id), array("id"=>$hosID));
                                        }
                                    }
                                }

                                if(isset($_POST["checkListIDs"]) && is_array($_POST["checkListIDs"]) && count($_POST["checkListIDs"]) >0)
                                {
                                    $checkListIDsListing = $this->input->post("checkListIDs", true);
                                    foreach ($checkListIDsListing as $checkListID)
                                    {
                                        if(isset($checkListID) && $checkListID!="" && is_numeric($checkListID))
                                        {
                                            $this->sql_model->updateRecord("company_types", array("group_id"=>$group_id), array("id"=>$checkListID));
                                        }
                                    }
                                }

                                $this->_data['msg'] = lang("group_success_msg");
                                $this->_data['response'] = "success";

                                $this->session->set_flashdata("success", "Group updated successfully");
                                redirect("/admin/groups/edit_group/".$group_id);
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }

                        }else{
                            $this->_data['msg'] = lang("label_ins_groupname_required");
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }

                    }
                }

            }

            if($group_id!="" && is_numeric($group_id)){

                $this->_data["data"] =  $this->admin_model->get_table_colums("admin_groups", "*", " WHERE id = ".$group_id."", true);

                $this->_data["inspectors"] =  $this->admin_model->get_table_colums("inspectors", "id, first_name", " WHERE group_id IS NULL  OR group_id=0 OR group_id = ".$group_id."");
                $this->_data["categories"] =  $this->admin_model->get_table_colums("company_types", "id, type_name" ,  " WHERE group_id IS NULL OR group_id=0 OR group_id = ".$group_id."" );
                $this->_data["hosList"] =  $this->admin_model->get_table_colums("inspection_hos", "id, full_name",  " WHERE group_id IS NULL OR group_id=0 OR group_id = ".$group_id."");

                $groupInspectors =  $this->admin_model->get_table_colums("inspectors", "id, first_name", " WHERE  group_id = ".$group_id."");
                $groupCategories =  $this->admin_model->get_table_colums("company_types", "id, type_name" ,  " WHERE  group_id = ".$group_id."" );
                $groupHos =  $this->admin_model->get_table_colums("inspection_hos", "id, full_name",  " WHERE group_id = ".$group_id."");


                $inspectorGroup = array();
                $checklistGroup = array();
                $hosGroup = array();

                if (is_array($groupInspectors) && count($groupInspectors) > 0) {
                    foreach ($groupInspectors as $ginspector) {
                        $inspectorGroup[] = $ginspector['id'];
                    }
                }

                if (is_array($groupCategories) && count($groupCategories) > 0) {
                    foreach ($groupCategories as $gchecklist) {
                        $checklistGroup[] = $gchecklist['id'];
                    }
                }

                if (is_array($groupHos) && count($groupHos) > 0) {
                    foreach ($groupHos as $ghos) {
                        $hosGroup[] = $ghos['id'];
                    }
                }


                $this->_data['assigned_inspectors'] = $inspectorGroup;
                $this->_data['assigned_categories'] = $checklistGroup;
                $this->_data['assigned_hos'] = $hosGroup;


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
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){

            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";

            if($id!="" && is_numeric($id)){

                $groupTasks = $this->group_model->checkIfGroupHaveTasks($id);

                if($groupTasks > 0)
                {
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= "This group contains tasks so can't be deleted";
                }else{
                    if($this->sql_model->deleteRecord("admin_groups", array("id"=>$id))){

                        $this->sql_model->updateRecord("admin", array("group_id"=>NULL), array("group_id"=>$id));
                        $this->sql_model->updateRecord("inspection_hos", array("group_id"=>NULL), array("group_id"=>$id));
                        $this->sql_model->updateRecord("company_types", array("group_id"=>NULL), array("group_id"=>$id));
                        $this->sql_model->updateRecord("inspectors", array("group_id"=>NULL), array("group_id"=>$id));
                        $this->_data["response"]= "success";
                    }else{
                        $this->_data["response"]= "error";
                        $this->_data["msg"]= "There is something wrong, please contact with technical team";
                    }
                }


            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "Mandatory parameters are missing";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }

    function assignGroupToTasks()
    {
       // $this->group_model->AssignGroupToTasks();
    }



    function deleteGroupRecord()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id  = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))? $this->input->post('id'):"";
            $type  = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type'):"";

            if($id!="" && $type!="")
            {
                $condition_id = 'id';
                $table_name =  $this->get_group_table_name($type);
                if($type=="agroup")
                {
                    $condition_id = 'inspector_id';
                }else if($type == "admin"){
                    $condition_id = 'admin_id';
                }

                if ($this->sql_model->deleteRecord($table_name, array( $condition_id => $id))
                ) {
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

    private function get_group_table_name($key)
    {
        $table_names = array('admin'=>'admin', "hos"=>"inspection_hos");
        return $table_names[$key];

    }



    /** Assigned group section end*/

    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

