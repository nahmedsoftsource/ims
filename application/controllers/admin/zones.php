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

class Zones extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'zones');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/zone_model');
        $this->load->library("pagination");
        $this->load->library("functions");

        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->zoneListing();
    }


    /*Area section  */
    function zoneListing()
    {
		if(is_granted())
        {
            $config = array();
			$config["base_url"] = base_url() . "admin/zones/zoneListingAjax";
			$total_records = $this->sql_model->countRecord("zones", "id");
			$config["total_rows"] = $total_records;
			$config["per_page"] = PER_PAGE;
			$config["uri_segment"] = 4;
			$this->pagination->initialize($config);
			$this->_data['links'] = $this->pagination->create_links();
			$page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


			$this->_data["start_no"] =  ($page+1);
			$this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
			$this->_data["total_no"] =$total_records;


			$this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
			$this->_data['data'] = $this->zone_model->getZonesListing(array("limit"=>$config["per_page"], "start"=>$page));

			$this->load->view('admin/header', $this->_data);
			$this->load->view('admin/zones/zone_listing', $this->_data);
			$this->load->view('admin/footer', $this->_data);	
		}else
        {
            $this->load->view("admin/404");
        }

       
    }

    function zoneListingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $config = array();
                $config["base_url"] = base_url() . "admin/zones/zoneListingAjax";
                $total_records = $this->sql_model->countRecord("zones", "id");
                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();
                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;

                $this->_data['data'] = $this->zone_model->getZonesListing(array("limit"=>$config["per_page"], "start"=>$page));

                $this->load->view('admin/zones/zone_listing_ajax', $this->_data);


            }
            else
            {
                $this->load->view("admin/404");
            }
        }else
        {
            echo "Access denied";
        }
    }

    function  addZone()
    {
		
		  if(is_granted())
		  {
			   $this->_data['msg'] = "";
				$this->_data['response'] = "";

              if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
              {
                  if(isset($_POST['zone_name']) && isset($_POST['zone_name_arabic'])) {
                      if ($_POST['zone_name'] == "" || $_POST['zone_name_arabic'] == "") {
                          $this->_data['msg'] = "Mandatory fields are missing";
                          $this->_data['response'] = "error";
                          $this->_data['data'] = $_POST;
                      } else {

                          $zone_name = (isset($_POST["zone_name"]) && $_POST["zone_name"]!="")?customSanitize($this->input->post("zone_name", true)):"";
                          $zone_name_arabic = (isset($_POST["zone_name_arabic"]) && $_POST["zone_name_arabic"]!="")?customSanitize($this->input->post("zone_name_arabic", true)):"";

                          if ($this->sql_model->insertRecord('zones', array("zone_name"=>$zone_name, "zone_name_arabic"=>$zone_name_arabic))) {

                              $this->_data['msg'] = "Zone added successfully";
                              $this->_data['response'] = "success";

                              $this->session->set_flashdata("success", "Zone added successfully");
                              redirect("/admin/zones/addZone");
                          } else {
                              $this->_data['msg'] = "There is something wrong, try again";
                              $this->_data['response'] = "error";
                          }
                      }
                  }
              }

				$this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

				$this->load->view('admin/header', $this->_data);
				$this->load->view('admin/zones/add_zone', $this->_data);
				$this->load->view('admin/footer', $this->_data);
		
		  }
		  else
		  {
            $this->load->view("admin/404");
          }

    }

    function  editZone($id="")
    {
		
		if(is_granted())
        {
			 $this->_data['msg'] = "";
			 $this->_data['response'] = "";

            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if(isset($_POST['id'])  && is_numeric($_POST['id']) &&  isset($_POST['zone_name']) && isset($_POST['zone_name_arabic'])) {

                    $id = $this->input->post("id", true);

                    if ($_POST['zone_name'] == "" || $_POST['zone_name_arabic'] == "") {
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    } else {


                        $zone_name = (isset($_POST["zone_name"]) && $_POST["zone_name"]!="")?customSanitize($this->input->post("zone_name", true)):"";
                        $zone_name_arabic = (isset($_POST["zone_name_arabic"]) && $_POST["zone_name_arabic"]!="")?customSanitize($this->input->post("zone_name_arabic", true)):"";

                       /* $zone_name = $this->input->post("zone_name", true);
                        $zone_name_arabic = $this->input->post("zone_name_arabic", true);*/

                        if ($this->sql_model->updateRecord('zones', array("zone_name"=>$zone_name, "zone_name_arabic"=>$zone_name_arabic), array("id"=>$id))) {

                            $this->_data['msg'] = "Zone updated successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "Zone updated successfully");
                            redirect("/admin/zones/editZone/".$id);
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }
                }

            }

			if($id!="" &&  is_numeric($id)){

				$this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

				$this->_data["data"] = $this->sql_model->get_table_colums("zones", "*", " WHERE id = ".$id."", true);

				$this->load->view('admin/header', $this->_data);
				$this->load->view('admin/zones/edit_zone', $this->_data);
				$this->load->view('admin/footer', $this->_data);

			}
		
		}else{
			$this->load->view("admin/404");
		}	
       


    }

    function getZoneAssignmentSummaryByID()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $assignedID = $this->input->post("ZoneAssignmentID", true);
                if(isset($assignedID) && $assignedID!="" && is_numeric($assignedID)){
                    $this->_data["data"] =  $this->zone_model->getAssignedZoneDetailsByID($assignedID);
                    $this->load->view('admin/zones/individual_zone_details', $this->_data);
                }else{
                    echo "Access denied";
                }

            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }

    function updateZoneStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = $this->input->post("id", true);
                $status = $this->input->post("status", true);
                if(isset($id) &&  $id!="" && is_numeric($id) && isset($status) && $status!=""){

                    if($this->sql_model->updateRecord("zones", array("zone_status"=>$status), array("id"=>$id))){
                        $this->_data["response"]="success";
                    }else{
                        $this->_data["response"]="error";
                    }

                }else{
                    $this->_data["response"]="error";
                }

            }else{
                $this->_data["response"]="no_access";
            }

            $this->output($this->_data);

        }
		else{
		    echo "Access denied";
        }


    }


    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

