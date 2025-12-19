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

class Epermit extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_permits = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/epermit_model');

        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");

    }


    function getEstablishmentEpermitsListingByEstID(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $this->_permits = array();
            $data = array();
            $establishmentIDs = (isset($_POST["establishmentIDs"]) && $_POST["establishmentIDs"]!="" )?customSanitize($this->input->post("establishmentIDs", true)):"";
            $estLicenseNo = (isset($_POST["estLicenseNo"]) && $_POST["estLicenseNo"]!="" && is_numeric($_POST["estLicenseNo"]))?customSanitize($this->input->post("estLicenseNo", true)):"";
            $permit_start_date = (isset($_POST["permit_start_date"]) && $_POST["permit_start_date"]!="" )?customSanitize($this->input->post("permit_start_date", true)):"";
            $permit_end_date = (isset($_POST["permit_end_date"]) && $_POST["permit_end_date"]!="" )?customSanitize($this->input->post("permit_end_date", true)):"";
            $permit_type = (isset($_POST["permit_type"]) && $_POST["permit_type"]!="" )?customSanitize($this->input->post("permit_type", true)):"";


            if($estLicenseNo!="")
            {
                $estLicenses =  explode(",", $estLicenseNo);
                $request =  array("license_no"=>$estLicenses, "issue_date"=>$permit_start_date, "expiry_date"=>$permit_end_date, "permit_type"=>$permit_type);
                $this->searchEpermit($request);
            }
            else
            {
                $this->_data["response"] = "error";
                $this->output($this->_data);
            }


        }else{
            echo "Access denied";
        }




        /*$data = $this->epermit_model->getFilteredEpermits(array("establishmentIDs"=>$establishmentIDs));
        if(is_array($data) && count($data) >0){
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"] = "error";
        }*/

       // $this->output($this->_data);
    }

    function searchEpermit($request= array(), $response = array())
    {

        if (isset($request["license_no"]) &&  is_array($request["license_no"]) && count($request["license_no"]) > 0)
        {
            $license = array_pop($request["license_no"]);

            if($license!="undefined")
            {

                $parameters = array("licNumber"=>$license, "CompanyName"=>"", "PermitId"=>"", "Issuedate"=>$request["issue_date"], "Expirydate"=>$request["expiry_date"], "PermitType"=>$request["permit_type"],"IncludeExpired"=>"No",  "permitPDF"=>1);
                $tempData   = $this->epermit_model->searchEpermits($parameters);

                if(is_array($tempData) && count($tempData) >0 )
                {
                    if(count($response) >0 )
                    {
                        $response =  array_merge($response, $tempData);
                    }
                    else
                    {
                        $response=  $tempData;
                    }
                }
            }

            if (is_array($request["license_no"]) && count($request["license_no"]) > 0)
            {

                $this->searchEpermit($request, $response);
            }else {

                if(is_array($response) && count($response) >0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $response;
                }
                else{
                    $this->_data["response"] = "error";
                }

                $this->output($this->_data);
            }

        }
        else
        {
            $this->_data["response"] = "error";
            $this->output($this->_data);
        }


    }

    /* get permits from e-permit*/


    function getPermitsFromEPermit()
    {
        $data =  $this->sql_model->get_table_colums("epermit_queue", "*" , " WHERE request_status = 0");

        if(is_array($data) && count($data) >0)
        {
           $this->downloadPermitsByLicenseOrPermit($data);
        }

    }

    function downloadPermitsByLicenseOrPermit($data=array())
    {
        $singlePermitLicense = array_pop($data);
        $request = json_decode($singlePermitLicense["request"], true);

        if(isset($request["Type"]) &&  $request["Type"] == "General")
        {
            $this->getPermitsForLicenseEst($request["Licenses"]);

        }else if(isset($request["Type"]) && $request["Type"] == "Permit")
        {
            $this->getPermitDetailFromEPermit($request["Permits"]);

        }else if( isset($request["Type"]) && $request["Type"] == "SubVenue"){
            $this->getPermitForSubVenues($request["SubVenues"]);
        }

        if(isset($singlePermitLicense["id"]) && $singlePermitLicense["id"]!="" && is_numeric($singlePermitLicense["id"]))
        {
            $this->sql_model->deleteRecord("epermit_queue", array("id"=>$singlePermitLicense["id"]));

        }

        if(is_array($data) && count($data) >0)
        {
            $this->downloadPermitsByLicenseOrPermit($data);
        }
    }


    function getPermitDetailFromEPermit($permits= array())
    {
        $singlePermit = array_pop($permits);
        $parameters = array("licNumber"=>$singlePermit["licenseNo"], "CompanyName"=>"", "PermitId"=>$singlePermit["PermitID"], "Issuedate"=>"", "Expirydate"=>"", "PermitType"=>"All", "permitPDF"=>1, "IncludeExpired"=>"Yes");
        $permitResponse = $this->epermit_model->getPermitDetailByID($parameters);

        if(isset($permitResponse["BusinessLicense"]) && isset($permitResponse["PermitNumber"]) && $permitResponse["BusinessLicense"]!="" && $permitResponse["PermitNumber"]!="")
        {
            $StartDate =  date("Y-m-d", strtotime($permitResponse["StartDate"])); //explode("/", $permitResponse["StartDate"]);
            $EndDate= date("Y-m-d", strtotime($permitResponse["EndDate"]));//explode("/", $permitResponse["EndDate"]);

            $updateFields = array("permitID"=>$permitResponse["PermitNumber"],  "reportID"=>$permitResponse["ReportID"],  "permit_type"=>$permitResponse["PermitCategory"], "issue_date"=>$StartDate, "expire_date"=>$EndDate, "subVenue"=>$permitResponse["SubVenue"]);
            if(isset($permitResponse["Latitude"]) && $permitResponse["Latitude"]!="" && isset($permitResponse["Longitude"]) && $permitResponse["Longitude"]!="")
            {
                $updateFields["latitude"] = $permitResponse["Latitude"];
                $updateFields["longitude"] = $permitResponse["Longitude"];
            }

            if(isset($permitResponse["permit_url"]) && $permitResponse["permit_url"]!="")
            {
                $updateFields["permit_url"] = $permitResponse["permit_url"];
            }

            $this->sql_model->updateRecord("e_permits", $updateFields, array("permitID"=>$singlePermit["PermitID"], "establishmentID"=>$singlePermit["companyID"]));
        }

        if(is_array($permits) && count($permits) >0)
        {
            $this->getPermitDetailFromEPermit($permits);
        }

    }

    function getPermitsForLicenseEst($licenseList=array())
    {

        if (is_array($licenseList) && count($licenseList) >0)
        {
            $start_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " - 365 day"));
            $expiry_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " + 365 day"));
            $parameters = array( "Issuedate"=>$start_date, "Expirydate"=>$expiry_date, "Licenses"=>$licenseList, "PermitType"=>"All", "IncludeExpired"=>"No");
            $response = $this->epermit_model->getPermitsForLicenseEstablishments($parameters);

        }

    }

    function viewPermit($permitNo="", $ReportID="")
    {
        if($permitNo!="")
        {
            $token = $this->epermit_model->getPermitToken();
             $url = DOWNLOAD_PDF_URL."?permitId=".$permitNo."&token=".$token."&reportid=".$ReportID."";
           redirect($url, 'refresh');
			
        }
    }

    function searchPermitByPermitID()
    {
		
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){

            $permitNo = (isset($_POST["permitNo"]) && $_POST["permitNo"]!="")?$this->input->post("permitNo", true):"";
            $permit_type = (isset($_POST["selectCatTxt"]) && $_POST["selectCatTxt"]!="")?$this->input->post("selectCatTxt", true):"";

            if($permitNo!="")
            {
                $permitResponse = array();
                if($permit_type == "Timeshare")
                {
                    $parameters = array("licNumber"=>"", "CompanyName"=>"", "PermitId"=>$permitNo);
                    $permitResponse   = $this->epermit_model->searchTimeshareUnitPermits($parameters);
                }else{
                    $parameters = array( "PermitId"=>$permitNo, "IncludeExpired"=>"Yes");
                    $permitResponse = $this->epermit_model->searchEpermitsBypermitNo($parameters);
                }

                if(is_array($permitResponse) && count($permitResponse) >0)
                {

                    for($a = 0 ; $a < count($permitResponse) ; $a++)
                    {

                        $companyData = $this->sql_model->get_table_colums("companies", "id" , " WHERE license_info = '".$permitResponse[$a]["BusinessLicense"]."'", true);



                        if(is_array($companyData) && count($companyData) > 0 && isset($companyData["id"]) && $companyData["id"]!="")
                        {
                            $permitResponse[$a]["companyID"] =   $companyData["id"];;

                            $permitResponse[$a]["UniqueID"] = $permitResponse[$a]["PermitNumber"].strtotime($permitResponse[$a]["StartDate"]);
                        }
                    }


                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $permitResponse;
                }else{
                    $this->_data["response"] = "error";
                }
            }else{
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }

    function searchPermitsByLicenseNo()
    {
        $result = array();
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $this->_permits = array();
            $data = array();
            $license_no = (isset($_POST["license_no"]) && $_POST["license_no"]!="")? $this->input->post("license_no", true):"";
            $permit_start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")? $this->input->post("start_date", true):"";
            $permit_end_date = (isset($_POST["expiry_date"]) && $_POST["expiry_date"]!="")? $this->input->post("expiry_date", true):"";
            $permit_type = (isset($_POST["type"]) && $_POST["type"]!="")? $this->input->post("type", true):"";
           // $permit_category = (isset($_POST["permit_category"]) && $_POST["permit_category"]!="")? $this->input->post("permit_category", true):"";

          /*  if($permit_type=="Timeshare")
            {
                $permit_type = "HolidayHome";
            }*/


            if($license_no!="")
            {
                //temperary set includeExpire = Yes
                /*
                 * 2017-02-14 11:43 AM
                 * */
                $parameters = array("licNumber"=>$license_no, "CompanyName"=>"", "PermitId"=>"", "Issuedate"=>$permit_start_date, "Expirydate"=>$permit_end_date, "PermitType"=>$permit_type,"IncludeExpired"=>"Yes");
                $data = array();


                if($permit_type == "Timeshare")
                {
                    $data   = $this->epermit_model->searchTimeshareUnitPermits($parameters);
                }else{
                    $data   = $this->epermit_model->searchEpermits($parameters);
                }




                if(is_array($data) && count($data) > 0)
                {
                    if(isset($permit_type) && strtolower($permit_type) == "holidayhome")
                    {
                        foreach ($data as $value)
                        {
                            $LastInspection = $this->admin_model->getLastInspectionOnPermit($value["PermitNumber"], $value["BusinessLicense"]);
                            $value["LastInspection"]=(isset($LastInspection["completed_date"]) && $LastInspection["completed_date"]!="")?date("Y-m-d h:i A", strtotime($LastInspection["completed_date"])):"";
                            $value["DueDate"]=(isset($LastInspection["due_date"]) && $LastInspection["due_date"]!="")?date("Y-m-d h:i A", strtotime($LastInspection["due_date"])):"";
                            $value["LastInspectedBy"]=(isset($LastInspection["task_inspectors"]) && $LastInspection["task_inspectors"]!="")?$LastInspection["task_inspectors"]:"";
                            $value["Status"]=(isset($LastInspection["task_status"]) && $LastInspection["task_status"]!="")?$LastInspection["task_status"]:"";

                           $result[]= $value;
                        }

                        $this->_data["data"] = $result;
                    }else{
                        $this->_data["data"] = $data;
                    }
                    $this->_data["response"] = "success";

                }else{
                    $this->_data["response"] = "error";
                }
            }
            else
            {
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }
    }


    function getPermitForSubVenues($subVenues=array())
    {

        if (is_array($subVenues) && count($subVenues) >0)
        {
            $start_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " - 365 day"));
            $expiry_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " + 365 day"));
            $parameters = array( "Issuedate"=>$start_date, "Expirydate"=>$expiry_date, "Licenses"=>$subVenues, "PermitType"=>"All", "IncludeExpired"=>"Yes");

            $response = $this->epermit_model->getPermitsForLicenseEstablishments($parameters);

        }

    }
    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

