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

class External_organization extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'incident_report');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/incident_model');
        $this->load->library("functions");
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];

        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->external_org();
    }


    /*External  organization section*/
    function external_org()
    {

        if(is_granted())
        {
            $parameters = array();

            $total_records = $this->sql_model->countRecord('external_org', "id");

            $config = array();
            $config["base_url"] = base_url() . "admin/external_organization/external_org_ajax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

            $parameters["start"] = $page;
            $parameters["limit"] = $config["per_page"];



            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["data"] = $this->incident_model->getExternalOrg($parameters);



            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/incident_report/external_org_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);


        }else{
            $this->load->view("admin/404");
        }


    }

    function external_org_ajax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $parameters = array();

                $total_records = $this->sql_model->countRecord('external_org', "id");

                $config = array();
                $config["base_url"] = base_url() . "admin/external_organization/external_org_ajax";
                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

                $parameters["start"] = $page;
                $parameters["limit"] = $config["per_page"];

                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;
                $this->_data["data"] = $this->incident_model->getExternalOrg($parameters);

                $this->load->view('admin/incident_report/external_org_view_ajax', $this->_data);

            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }

    }

    function add_organization()
    {

        if(is_granted())
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";

            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(isset($_POST['org_name']) && isset($_POST['org_email'])) {
                    if (trim($_POST['org_name']) == "" || trim($_POST['org_email']) == "") {
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {


                        $org_name = (isset($_POST["org_name"]) && $_POST["org_name"]!="")?customSanitize($this->input->post("org_name", true)):"";
                        $org_name_arabic = (isset($_POST["org_name_arabic"]) && $_POST["org_name_arabic"]!="")?customSanitize($this->input->post("org_name_arabic", true)):"";
                        $org_email = (isset($_POST["org_email"]) && $_POST["org_email"]!="")?customSanitize($this->input->post("org_email", true)):"";

                        if($org_name!="" && $org_name_arabic!="" && $org_email!="")
                        {
                            if ($this->sql_model->insertRecord('external_org', array("org_name"=>$org_name, "org_name_arabic"=>$org_name_arabic, "org_email"=>$org_email))) {

                                $this->_data['msg'] = "External organization added successfully";
                                $this->_data['response'] = "success";

                                $this->session->set_flashdata("success", "External organization added successfully");
                                redirect("/admin/external_organization/add_organization");
                            } else {
                                $this->_data['msg'] = "There is something wrong, try again";
                                $this->_data['response'] = "error";
                            }

                        }else
                        {
                            $this->_data['msg'] = "Mandatory fields are missing";
                            $this->_data['response'] = "error";
                            $this->_data['data'] = $_POST;
                        }


                    }
                }
            }




            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/incident_report/add_ext_org', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }
    }

    function edit($id="")
    {
        if(is_granted())
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";

            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(isset($_POST['org_name']) && isset($_POST['org_email'])) {
                    $id = $_POST["ID"];

                    if ($_POST['org_name'] == "" || $_POST['org_email'] == "") {
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {


                        /*$org_name = $this->input->post("org_name", true);
                        $org_name_arabic = $this->input->post("org_name_arabic", true);
                        $org_email = $this->input->post("org_email", true);*/

                        $org_name = (isset($_POST["org_name"]) && $_POST["org_name"]!="")?customSanitize($this->input->post("org_name", true)):"";
                        $org_name_arabic = (isset($_POST["org_name_arabic"]) && $_POST["org_name_arabic"]!="")?customSanitize($this->input->post("org_name_arabic", true)):"";
                        $org_email = (isset($_POST["org_email"]) && $_POST["org_email"]!="")?customSanitize($this->input->post("org_email", true)):"";



                        if ($this->sql_model->updateRecord('external_org', array("org_name"=>$org_name, "org_name_arabic"=>$org_name_arabic, "org_email"=>$org_email), array("id"=>$id))) {

                            $this->_data['msg'] = "External organization updated successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "External organization updated successfully");
                            redirect("/admin/external_organization/edit/".$id);
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }
                }
            }



            $this->_data["data"] = $this->sql_model->get_table_colums("external_org", "*", " WHERE ID = ".$id."",  true);


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/incident_report/edit_ext_org', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else
        {
            $this->load->view("admin/404");
        }

    }


    /*external organization section end*/
    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

