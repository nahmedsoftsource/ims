<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Exporter extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public  function __construct()
    {
        parent::__construct();

        $this->session->set_userdata('current_controller', 'attendance');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/vms_model');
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
        echo "access denied";
    }

    function export_checklist()
    {
        header('Content-Type: text/html; charset=utf-8');
        error_reporting(1);
        require_once(APPPATH . 'libraries/PHPExcel.php');


        //$inputFileType = 'Excel2007';
        $inputFileName = './export/checklist.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 5;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            $worksheets = $worksheet->toArray();
        }

/*echo '<pre>';print_r($worksheets );echo '</pre>';
die('Call');*/

        $labels  =  array(0=>'مطابق', 1=>'مخالف', 2=>'انذار', 3=>'طلب حضور', 4=>'توجيه اداري');
        foreach ($worksheets as $sheet) {
            if ($sheet[0] != "" && $sheet[1] != "") {
                $question_id = $this->sql_model->insertRecord('questions', array('question_desc' => $sheet[0], 'list_id' => 14));

                $violation_code_id = '';
                $violation_data = $this->sql_model->get_table_colums('violations', 'id', " WHERE violation_code = ".$sheet[1]."", true);

                if(is_array($violation_data) && count($violation_data)>0)
                {
                    $violation_code_id = $violation_data['id'];
                }

                $fieldArray = array(
                    'radio-1'=>array( array('value'=>'مطابق', 'select'=>'', 'violation'=>'')),
                    'radio-2'=>array( array('value'=>'مخالف', 'select'=>'', 'violation'=>$violation_code_id)));

                $insert_counter =0;
              foreach($fieldArray as $key=>$op_type)
              {
                  $extract_key = explode("-", $key);
                  $key = $extract_key[0];
                  $required = 0;
                   /*if($req[$insert_counter]==1)
                       $required = 1;*/

                $fields = array('question_id'=>$question_id,  'option_type'=>$key, 'is_required'=>$required, 'option_label'=>$labels[$insert_counter]);

                  /*if ($key == "flag") {
                      if (is_array($flag_code) && count($flag_code) > 0) {
                          $fields['violation_code'] = array_pop($flag_code);
                      }
                  }*/

                 $option_id =  $this->sql_model->insertRecord('question_options', $fields);
                  if ($key == "radio" || $key == "checkbox" || $key == "drop_down")
                  {

                      foreach($op_type as $extra_opt)
                      {

                          if(isset($extra_opt['value']) && $extra_opt['value']!="")
                          {
                              $is_selected= 0;
                              if($extra_opt['select']==1)
                                  $is_selected = 1;
                              $extra_fields = array('option_id'=>$option_id,'value'=>$extra_opt['value'], 'is_selected'=>$is_selected, 'violation_id'=>$extra_opt['violation']);
                              $this->sql_model->insertRecord('question_extra_option', $extra_fields);
                          }
                      }
                  }

               $insert_counter++;
              }

            }
        }

    }
     function export_violation()
    {
        header('Content-Type: text/html; charset=utf-8');
        error_reporting(1);
        require_once(APPPATH . 'libraries/PHPExcel.php');


        //$inputFileType = 'Excel2007';
        $inputFileName = './export/ViolationMasterCode.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            $worksheets = $worksheet->toArray();
        }


        foreach($worksheets as $sheet)
        {
            if ($sheet['1'] != "" && $sheet[2] != "" && $sheet[11] != "" && $sheet[5] != "" && $sheet[6] != "") {
                $fieldArray = array('violation_name' => $sheet[5], 'violation_name_arabic' => $sheet[6], 'violation_code' => $sheet[11], 'violation_id' => $sheet[13], 'first_amount' => $sheet[14], 'second_amount' => $sheet[15], 'third_amount' => $sheet[16], 'fourth_amount' => $sheet[17]);
                $this->sql_model->insertRecord('violations', $fieldArray);
            }

        }


    }
    function import_inspectors()
    {
        header('Content-Type: text/html; charset=utf-8');
        error_reporting(1);
        require_once(APPPATH . 'libraries/PHPExcel.php');


        //$inputFileType = 'Excel2007';
        $inputFileName = './export/inspectors&shifts-Jan14.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            $worksheets = $worksheet->toArray();
        }


        foreach($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            if ($sheet[0] != "" && $sheet[1]!="" && $sheet[4]!="") {

                $hos_data = array();
                $jobData = array();

                if($sheet[2]!="")
                    $hos_data = $this->sql_model->get_table_colums('inspection_hos', 'id', " WHERE hos_id=".$sheet[5]."", true);

                 if($sheet[4]!="")
                $jobData = $this->sql_model->get_table_colums('jobs', 'id', " WHERE jobTitle='" . $sheet[2] . "'", true);

                $fieldArray = array('first_name' => $sheet[1],  'employee_id' => $sheet[4], 'detail_id' => $sheet[0], 'email'=>$sheet[6], 'contact_no'=>$sheet[7] );
                if (is_array($hos_data) && count($hos_data) > 0) {
                    $fieldArray['hos_id'] = $hos_data['id'];
                }

                if (is_array($jobData) && count($jobData) > 0) {
                    $fieldArray['job_id'] = $jobData['id'];
                }

                $id = $this->sql_model->insertRecord('inspectors', $fieldArray);
                $shift = $sheet[10];

                if($shift!="")
                {
                    $shift_id = "";
                    if($shift=="morning")
                        $shift_id = 3;
                    else if($shift=="night")
                        $shift_id = 5;
                    else
                        $shift_id = 4;

                    $this->sql_model->insertRecord('assigned_group', array('inspector_id'=>$id, 'group_id'=>$shift_id));


                }

            }


           /* if($sheet[4]!="")
            {
                $insData = $this->sql_model->get_table_colums('inspectors', 'id', " WHERE employee_id='" . $sheet[4] . "'", true);

                if(is_array($insData) && count($insData)>0)
                {
                    $departmentData = $this->sql_model->get_table_colums('departments', 'id', " WHERE departmentName='" . $sheet[3] . "'", true);
                    $jobData = $this->sql_model->get_table_colums('jobs', 'id', " WHERE jobTitle='" . $sheet[2] . "'", true);

                    if(is_array($jobData) && count($jobData)>0 && is_array($departmentData) && count($departmentData)>0)
                    {
                        $insField = array('job_id'=>$jobData['id'], 'department_id'=>$departmentData['id']);
                        $this->sql_model->updateRecord('inspectors', $insField, array('id'=>$insData['id']));
                    }
                }
            }*/

           /* if($sheet[3]!="")
            {
                $departmentData = $this->sql_model->get_table_colums('departments', 'id', " WHERE departmentName='" . $sheet[3] . "'", true);
                if (!isset($departmentData['id'])) {
                    $this->sql_model->insertRecord('departments', array('departmentName' => $sheet[3]));
                }

            }*/

           /* if($sheet[2]!="")
            {
                $jobData = $this->sql_model->get_table_colums('jobs', 'id', " WHERE jobTitle='" . $sheet[2] . "'", true);
                if (!isset($jobData['id'])) {
                    $this->sql_model->insertRecord('jobs', array('jobTitle' => $sheet[2]));
                }

            }*/


        }


    }

    function exportEstablishment($filename)
    {
        header("Content-Type: text/html; charset=utf-8");

       // ini_set("max_execution_time", 900000000000000000000);
        //ini_set("memory_limit", "7044M");
		
		    @ini_set("output_buffering", "Off");
			@ini_set('implicit_flush', 1);
			@ini_set('zlib.output_compression', 0);
			@ini_set('max_execution_time', 0);



       // $lastRecord = $this->sql_model->get_table_colums("companies", "license_info", " ORDER BY id desc LIMIT 0, 1", true);


       $blank_counter = 0;
        $dumpCounter= 0;
        $file = "";

        if(file_exists('./Import/csv/'.$filename.'.csv'))
        {

            $file = fopen('./Import/csv/'.$filename.'.csv', 'r');  // Don't forget to change This as per the CSV Name

            $sizes = array();
            $insert_flag =  true;
            $flag = true;

            while (($sheet = fgetcsv($file)) !== FALSE){


                if ($sheet[0] != "" ) {

                    if($insert_flag){
                        $activityCode = $sheet[3];
                        $activityCodeData = array();
                        if($activityCode && $activityCode!="")
                        {
                            $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);

                        }

                        $companyData = $this->sql_model->get_table_colums("companies", "id", " WHERE license_info = ".$sheet[0]."", true);

                        if(is_array($companyData) && count($companyData)>0)
                        {
                            $insert_activity_flag =  true;
                            if(isset($activityCodeData["id"]))
                            {
                                $activityData = $this->sql_model->get_table_colums("company_activity_code", "id", " WHERE 	company_id = ".$companyData["id"]." AND activity_id = ".$activityCodeData["id"]."", true);
                                if(is_array($activityData) && count($activityData)>0)
                                {
                                    $insert_activity_flag = false;
                                }

                                if($insert_activity_flag)
                                    $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$companyData["id"], "activity_id"=>$activityCodeData["id"]));

                            }


                        }
                        else
                        {
                            $latitude = 0;
                            $longitude = 0;
                            $landline = 0;
                            $phoneno = 0;
                            $emailErr = "";
                            $address= $sheet[17];

                            /*  if(strlen($sheet[17]) > 250)
                              {
                                  $address =  substr($sheet[17], 0, 250);
                              }*/


                            if(is_numeric($sheet[12]))
                            {
                                $landline = $sheet[12];
                            }
                            if(is_numeric($sheet[13]))
                            {
                                $phoneno = $sheet[13];
                            }
                            if(is_numeric($sheet[18]) && is_numeric($sheet[19]))
                            {
                                $latitude = $sheet[18];
                                $longitude = $sheet[19];
                            }

                            if (filter_var($sheet[16], FILTER_VALIDATE_EMAIL)) {
                                $emailErr = $sheet[16];
                            }


                            $fieldArray = array('company_name' => $sheet[1], 'company_name_arabic' => $sheet[2], 'license_info' => $sheet[0], 'license_issue_date' => date("Y-m-d", strtotime($sheet[11])), 'license_expire_date'=> date("Y-m-d", strtotime($sheet[8])),'address'=>$address,
                                'landline'=>$landline, 'phone_no'=>$phoneno, 'email_address'=>$emailErr, 'latitude'=>$latitude, 'longitude'=>$longitude,
                                'category_name'=>$sheet[4], 'category_name_arb'=>$sheet[5], 'created_date'=>date("Y-m-d H:i:s", strtotime($sheet[9])));



                            $companyID = $this->sql_model->insertRecord('companies', $fieldArray);

                            if(isset($activityCodeData["id"]))
                                $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$companyID, "activity_id"=>$activityCodeData["id"]));

                        }


                        $dumpCounter++;

                    }

                }
                else{
                    $blank_counter++;
                }
                $dumpCounter++;


            }


            echo $dumpCounter;

        }
        else
        {
            die("no file found");
        }

     }

    function exportNonLicensedEst()
    {
        $fieldArray = array("company_name"=>$_GET["cname"], "company_name_arabic"=>$_GET["cnamea"], "alternativeNumber"=>$_GET["atnno"], "activityType"=>$_GET["ac"], "activityType_Arb"=>$_GET["ac"], "sync_with_vms"=>1);
        $this->sql_model->insertRecord("companies", $fieldArray);
    }

    protected function dumpInDb($sheetData) {

       print_r($sheetData);
    }

    protected function getFileList($dataFolderPath) {
        if (!is_dir($dataFolderPath)) {
            throw new Exception("Directory " . $dataFolderPath . " is not exist");
        }
        $root = scandir($dataFolderPath);
        $fileList = array();
        foreach ($root as $value) {
            if ($value === '.' || $value === '..') {
                continue;
            }
            if (is_file("$dataFolderPath/$value")) {
                $fileList[] = "$dataFolderPath/$value";
                continue;
            }
        }
        return $fileList;
    }



    function exportActivityCodes()
    {
         require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/ActivityList.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }


        $dumpCounter = 0;
        $newActivityCodes = array();
       foreach($worksheets as $key=>$value)
       {

           if($key==0)
               continue;

           if($value[0]!="" && is_numeric($value[0]))
           {
               $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code=".trim($value[0])."", true);
                if(!$activityCodeData && !isset($activityCodeData["id"]))
                {
                    $fieldArray = array("activity_code"=>trim($value[0]), "activity_name"=>trim($value[1]), "activity_name_arabic"=>$value[2]);
                    if($this->sql_model->insertRecord("activity_codes", $fieldArray))
                        $dumpCounter++;
                    $newActivityCodes[] = $value[0];
                }
           }
       }

       echo json_encode($newActivityCodes);

   // echo $dumpCounter;

    }

    function exportHHCheckListStandrad()
    {


        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/standrad.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }



        $typeID = $this->sql_model->insertRecord("company_types", array("id"=>16,"type_name"=>"معايير التصنيف لفئة السياحية"));
        $listID = $this->sql_model->insertRecord("questionnaire_list", array("id"=>17,"category_id"=>$typeID,"list_title"=>"معايير التصنيف لفئة السياحية"));




        foreach ($worksheets as $key=>$sheet)
       {
           if($key==0 || $key==1)
               continue;

           if(trim($sheet[1])!="" && trim($sheet[2])!="" && trim($sheet[5])!="" )
           {

               $violationCode = $sheet[5];

               $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

               if(is_array($vioData) && count($vioData) >0)
               {
                   $questionArray = array('question_desc' => $sheet[1], 'list_id' => $listID);

                   $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                   if($questionID)
                   {
                       $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                       $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                       $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                       $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                       $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                       $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$vioData["id"]);

                       $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                       $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                   }



               }

           }
       }


    }

    function exportHHCheckListDuplex()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/duplex.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }



        $typeID = $this->sql_model->insertRecord("company_types", array("id"=>15,"type_name"=>"معايير التصنيف لفئة الفخمة"));
        $listID = $this->sql_model->insertRecord("questionnaire_list", array("id"=>16,"category_id"=>$typeID,"list_title"=>"معايير التصنيف لفئة الفخمة"));





        foreach ($worksheets as $key=>$sheet)
       {
           if($key==0 || $key==1)
               continue;

           if(trim($sheet[1])!="" && trim($sheet[2])!="" && trim($sheet[5])!="" )
           {

               $violationCode = $sheet[5];
               $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

               if(is_array($vioData) && count($vioData) >0)
               {
                   $questionArray = array('question_desc' => $sheet[1], 'list_id' => $listID);

                   $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                   if($questionID)
                   {
                       $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                       $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                       $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                       $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                       $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                       $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$vioData["id"]);

                       $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                       $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                   }



               }

           }
       }


    }

/*
 *
 *  Description : Export the TD checklist by Amolakh
 *  Date        : 24-01-2017
 *
 */

    function exportTDCheckList()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tdCode.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }



        $typeID = $this->sql_model->insertRecord("company_types", array("id"=>17,"type_name"=>"الدرهم السياحي"));
        $listID = $this->sql_model->insertRecord("questionnaire_list", array("id"=>18,"category_id"=>$typeID,"list_title"=>"الدرهم السياحي"));



        foreach ($worksheets as $key=>$sheet)
        {

            if(trim($sheet[0])!="")
            {

                $violationCode = trim($sheet[0]);

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                if(is_array($vioData) && count($vioData) >0)
                {


                    $questionArray = array('question_desc' => $vioData["violation_name_arabic"], 'list_id' => $listID);

                    $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                    if($questionID)
                    {
                        $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                        $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                        $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                        $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                        $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                        $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$vioData["id"]);

                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                    }



                }

            }
        }


    }

    function importAdditionalViolations()
    {



        $violationList = array(

               array
                (
                    "ViolationID" => 311,
            "OffenceCode" => 9362,
            "Violation_Description" => "بيع تذاكر لا تحتوي على الرمز الإلكتروني أو بيعها من قبل جهة غير مشتركة في نظام التذاكر الإلكتروني"
        ),

  array
    (
        "ViolationID" => 312,
            "OffenceCode" => 9363,
        "Violation_Description"=> "إعادة بيع التذاكر المستخدمة"
        )
,
    array
    (
        "ViolationID" => 313,
            "OffenceCode" => 9364,
            "Violation_Description" => "صرف أو توزيع التذاكر المجانية بمقابل"
        ),

    array
    (
        "ViolationID" => 314,
            "OffenceCode" => 9365,
            "Violation_Description" => "عدم رد قيمة التذكرة للعميل في حال إلغاء الفعالية في الموعد المحدد"
        ),

    array
    (
        "ViolationID" => 315,
            "OffenceCode" => 9366,
            "Violation_Description" => "عدم تسديد الرسم المقرر على صرف التذاكر خلال المدة التي تحددها الدائرة"
        ),

    array
    (
        "ViolationID" => 316,
            "OffenceCode" => 9367,
            "Violation_Description" => "القيام بتوزيع التذاكر من قبل جهة غير مصرح لها بذلك من الدائرة"
        ),

    array
    (
        "ViolationID" => 317,
            "OffenceCode" => 9368,
            "Violation_Description" => "إدخال بيانات في نظام التذاكر الإلكتروني من أشخاص غير مصرح لهم بذلك"
        ),

    array
    (
        "ViolationID" => 318,
            "OffenceCode" => 9369,
            "Violation_Description" => "تقديم بيانات غير صحيحة في نظام التذاكر الإلكتروني أو نظام الترخيص الإلكتروني"
        ),

   array
    (
        "ViolationID" => 319,
            "OffenceCode" => 9370,
            "Violation_Description" => "إقامة فعالية قبل إدخالها في نظام  الترخيص الإلكتروني وصدور الموافقة على إقامتها"
        ),

    array
    (
        "ViolationID" => 320,
            "OffenceCode" => 9371,
            "Violation_Description" => "ربط الحاسوب الخاص بنظام الترخيص الإلكتروني أو نظام التذاكر الإلكتروني بنظام أو برنامج آخر قبل الحصول على موافقة الدائرة المسبقة على ذلك"
        ),

    array
    (
        "ViolationID" => 321,
            "OffenceCode" => 9372,
            "Violation_Description" => "عدم قيام الجهات التي تقوم بتنظيم أو تنفيذ الفعاليات أو تسويق أو توزيع أو صرف التذاكر بتوفيق أوضاعها وفقاً لأحكام المرسم رقم (25) لسنة 2013 المشار إليه"
        ));


        $typeID =13;
        $listID =14;
        $counter = 0;


        foreach ($violationList as $violation){

           $violationID = "";
            $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violation["OffenceCode"]."" , true);

            if(is_array($vioData) && isset($vioData["id"]) && $vioData["id"]!="")
            {
                $violationID = $vioData["id"];
            }else{
                $violationID =  $this->sql_model->insertRecord("violations", array("violation_name"=>$violation["Violation_Description"], "violation_name_arabic"=>$violation["Violation_Description"], "violation_id"=>$violation["ViolationID"], "violation_code"=>$violation["OffenceCode"]));
            }

            if($violationID)
            {
                $questionData  = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = '".$violation["Violation_Description"]."'  AND list_id = ".$listID."" , true);
                if(!isset($questionData["id"])){

                    $questionArray = array('question_desc' => $violation["Violation_Description"], 'list_id' => $listID);


                    $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                    if($questionID)
                    {
                        $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                        $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                        $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                        $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                        $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                        $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);

                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                        $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                        $counter++;
                    }

                }



            }


        }

        echo "Question added: ".$counter;

    }

    function importAC(){

        $activity_codes = array(
            array('id' => '2229','activity_code' => '5','activity_name' => 'Holiday Homes','activity_name_arabic' => 'بيوت العطلات'),
            array('id' => '2230','activity_code' => '6','activity_name' => 'Time Share','activity_name_arabic' => 'وحدات بتقسيم الوقت'),
            array('id' => '2231','activity_code' => '551002','activity_name' => 'Four Stars Hotel','activity_name_arabic' => 'فندق فئة الاربع نجوم'),
            array('id' => '2232','activity_code' => '551003','activity_name' => 'Three Stars Hotel','activity_name_arabic' => 'فندق فئة الثلاث  نجوم'),
            array('id' => '2233','activity_code' => '602202','activity_name' => 'Transport By Tour Buses','activity_name_arabic' => 'نقل الركاب بالحافلات السياحية'),
            array('id' => '2234','activity_code' => '630403','activity_name' => 'Sea Shipping Lines Agents','activity_name_arabic' => 'وكيل خطوط ملاحية بحرية'),
            array('id' => '2235','activity_code' => '630405','activity_name' => 'Tour Services','activity_name_arabic' => 'تنظيم الرحلات السياحية وتنشيطها'),
            array('id' => '2236','activity_code' => '630406','activity_name' => 'Hajj & Umra Organizing','activity_name_arabic' => 'تنظيم رحلات  الحج والعمرة'),
            array('id' => '2237','activity_code' => '630407','activity_name' => 'International Airline Representative Office','activity_name_arabic' => 'مكتب خطوط طيران دولية'),
            array('id' => '2238','activity_code' => '630409','activity_name' => 'Falconry Tour Services','activity_name_arabic' => 'تنظيم الرحلات السياحيه للصيد بالصقور'),
            array('id' => '2239','activity_code' => '630410','activity_name' => 'Air Cargo Agent','activity_name_arabic' => 'وكيل خطوط شحن جوي '),
            array('id' => '2240','activity_code' => '630413','activity_name' => 'Educational & Recreational Tours Organizing','activity_name_arabic' => 'تنظيم الرحلات التربوية والترفيهية'),
            array('id' => '2241','activity_code' => '630414','activity_name' => 'Land Transport Agent','activity_name_arabic' => 'وكيل وسائل النقل البري'),
            array('id' => '2242','activity_code' => '701007','activity_name' => 'Renting of Residential Units on Time-Sharing Bases','activity_name_arabic' => 'خدمات تأجير الوحدات السكنية بنظام اقتسام الوقت'),
            array('id' => '2243','activity_code' => '701008','activity_name' => 'Shopping Center (Mall)','activity_name_arabic' => 'مركز تسوق'),
            array('id' => '2244','activity_code' => '701010','activity_name' => 'Offshore Mobile accommodation Platforms Rental','activity_name_arabic' => 'تأجير منصات السكن البحرية'),
            array('id' => '2245','activity_code' => '701011','activity_name' => 'Pre-Fabricated Houses Rental','activity_name_arabic' => 'تأجير الأبنية الجاهزة وأجزائها'),
            array('id' => '2246','activity_code' => '701012','activity_name' => 'Leasing Property Brokerage Agents','activity_name_arabic' => 'الوساطة في تأجير العقارات'),
            array('id' => '2247','activity_code' => '701014','activity_name' => 'Leasing & Management of Self- Owned Property','activity_name_arabic' => 'خدمات تأجير وإدارة العقارات الخاصة'),
            array('id' => '2248','activity_code' => '701016','activity_name' => 'Cultural Center','activity_name_arabic' => 'مركز ثقافي'),
            array('id' => '2249','activity_code' => '701017','activity_name' => 'Business Center','activity_name_arabic' => 'مركز الأعمال'),
            array('id' => '2250','activity_code' => '702001','activity_name' => 'Real Estate buying & selling Brokerage','activity_name_arabic' => 'الوساطة في بيع العقارات وشرائها'),
            array('id' => '2251','activity_code' => '702002','activity_name' => 'Brokers of Renting Residential Units on Time-Sharing Bases','activity_name_arabic' => 'وسيط تأجير الوحدات السكنية بنظام إقتسام الوقت'),
            array('id' => '2252','activity_code' => '702003','activity_name' => 'Leasing Property Brokerage Agents','activity_name_arabic' => 'الوساطة في تأجير العقارات'),
            array('id' => '2253','activity_code' => '702004','activity_name' => 'Real Estate Representative Office','activity_name_arabic' => 'مكتب تمثيل عقاري'),
            array('id' => '2254','activity_code' => '702005','activity_name' => 'Real Estate Valuation  Services','activity_name_arabic' => 'خدمات تثمين العقارات'),
            array('id' => '2255','activity_code' => '702006','activity_name' => 'Real Estate Management Supervision Services','activity_name_arabic' => 'خدمات الإشراف الإداري للعقارات'),
            array('id' => '2256','activity_code' => '702007','activity_name' => 'Marina Management','activity_name_arabic' => 'إدارة المراسي              '),
            array('id' => '2257','activity_code' => '702008','activity_name' => 'Management & Supervision Services for Owners Associations','activity_name_arabic' => 'خدمات الإشراف الإداري لجمعيات الملاك'),
            array('id' => '2258','activity_code' => '711101','activity_name' => 'Motorcycles Rental','activity_name_arabic' => 'تأجير الدراجات النارية '),
            array('id' => '2259','activity_code' => '711102','activity_name' => 'Cargo Containers Rental','activity_name_arabic' => 'تأجير احوية الشحن'),
            array('id' => '2260','activity_code' => '711103','activity_name' => 'Caravans Renting','activity_name_arabic' => 'تأجير البيوت المقطورة'),
            array('id' => '2261','activity_code' => '711104','activity_name' => 'Driving Test Vehicles Rental','activity_name_arabic' => 'تأجير مركبات فحص السواقة'),
            array('id' => '2262','activity_code' => '711105','activity_name' => 'Car Rental','activity_name_arabic' => 'تأجير السيارات'),
            array('id' => '2263','activity_code' => '711106','activity_name' => 'Buses Rental','activity_name_arabic' => 'تأجير الحافلات'),
            array('id' => '2264','activity_code' => '711107','activity_name' => 'Transportation Vehicles Rental','activity_name_arabic' => 'تأجير الشاحنات العامة'),
            array('id' => '2265','activity_code' => '711108','activity_name' => 'Specialized Vehicles Rental','activity_name_arabic' => 'تأجير المركبات المتخصصة'),
            array('id' => '2266','activity_code' => '711109','activity_name' => 'Racing Cars Rental','activity_name_arabic' => 'تأجير سيارات السباق'),
            array('id' => '2267','activity_code' => '711111','activity_name' => 'Bicycles Rental','activity_name_arabic' => 'تأجير الدراجات الهوائية'),
            array('id' => '2268','activity_code' => '711112','activity_name' => 'Off Road Motorcycles Rental','activity_name_arabic' => 'تأجير الدراجات النارية الترفيهية'),
            array('id' => '2269','activity_code' => '711114','activity_name' => 'Trikke Scooters Rental','activity_name_arabic' => 'تأجير الدراجات الكهربائية'),
            array('id' => '2270','activity_code' => '711116','activity_name' => 'Shopping carts Rental & Retrieval services','activity_name_arabic' => 'خدمات تأجير عربات التسوق وإدارتها'),
            array('id' => '2271','activity_code' => '711117','activity_name' => 'Wastewater Disposal Vehicles  Rental','activity_name_arabic' => 'تأجير مركبات نقل مياه الصرف الصحي'),
            array('id' => '2272','activity_code' => '712101','activity_name' => 'Agricultural Equipment & Machinery Rental','activity_name_arabic' => 'تأجير الآلات  والمعدات  الزراعية'),
            array('id' => '2273','activity_code' => '712201','activity_name' => 'Construction Equipment & Machinery Rental','activity_name_arabic' => 'تأجير معدات وآليات التشييد والبناء'),
            array('id' => '2274','activity_code' => '712202','activity_name' => 'Handling  Loading & Lifting Equipment Rental','activity_name_arabic' => 'تأجير معدات وآلات التحميل والرفع'),
            array('id' => '2275','activity_code' => '712203','activity_name' => 'Pumps  Engines and generators Rental','activity_name_arabic' => 'تأجير المضخات والمحركات والمولدات'),
            array('id' => '2276','activity_code' => '712204','activity_name' => 'Scaffolds Rental','activity_name_arabic' => 'تأجير السقالات'),
            array('id' => '2277','activity_code' => '712205','activity_name' => 'Heavy & Light Machinery & Equipment Rental','activity_name_arabic' => NULL),
            array('id' => '2278','activity_code' => '712301','activity_name' => 'Accounting & Office Machinery Rental','activity_name_arabic' => 'تأجير الآلات  المحاسبية والمكتبية'),
            array('id' => '2279','activity_code' => '712302','activity_name' => 'Telecommunications Equipment Rental','activity_name_arabic' => 'تأجير اجهزة ومعدات الاتصال السلكي'),
            array('id' => '2280','activity_code' => '712901','activity_name' => 'Converting Industries Equipments & Machinery Rental','activity_name_arabic' => 'تأجير آلات  ومعدات  الصناعات  التحويلية'),
            array('id' => '2281','activity_code' => '712902','activity_name' => 'Extracting & Drilling Equipments & Machinery Rental','activity_name_arabic' => 'تأجير آلات  ومعدات  استخراج الثروة الطبيعية'),
            array('id' => '2282','activity_code' => '712903','activity_name' => 'Medical Gas Compressors Rental','activity_name_arabic' => 'تأجير أجهزة الغازات الطبية'),
            array('id' => '2283','activity_code' => '712904','activity_name' => 'Film Equipment Rental','activity_name_arabic' => 'تأجير معدات تصوير الافلام'),
            array('id' => '2284','activity_code' => '712905','activity_name' => 'Medical Equipment Rental','activity_name_arabic' => 'تأجير المعدات الطبية            '),
            array('id' => '2285','activity_code' => '712906','activity_name' => 'Sleeping Cabins Rental','activity_name_arabic' => ' تأجير كبائن النوم'),
            array('id' => '2286','activity_code' => '712907','activity_name' => 'Testing Equipment Rental','activity_name_arabic' => 'تأجير معدات وأجهزة الفحص والاختبار'),
            array('id' => '2287','activity_code' => '713001','activity_name' => 'Watersport Equipment Rental','activity_name_arabic' => 'تأجير معدات وآلات رياضية (والمائية)'),
            array('id' => '2288','activity_code' => '713002','activity_name' => 'Electrical & Electronic Appliances Rental','activity_name_arabic' => 'تأجير الاجهزة والادوات  الكهربائية والالكترونية'),
            array('id' => '2289','activity_code' => '713003','activity_name' => 'Furniture Rental','activity_name_arabic' => 'تأجير الاثاث'),
            array('id' => '2290','activity_code' => '713004','activity_name' => 'Costumes & Uniforms Rental','activity_name_arabic' => 'تأجير الملابس  الجاهزة'),
            array('id' => '2291','activity_code' => '713005','activity_name' => 'Children Carts Rental','activity_name_arabic' => 'تأجيرعربات الاطفال'),
            array('id' => '2292','activity_code' => '713006','activity_name' => 'Jet Ski Rental','activity_name_arabic' => 'تأجير الدراجات المائية'),
            array('id' => '2293','activity_code' => '713007','activity_name' => 'Off Road Karts Rental','activity_name_arabic' => 'تأجير العربات النارية'),
            array('id' => '2294','activity_code' => '713008','activity_name' => 'Outdoor Rides & Games Rental','activity_name_arabic' => 'تأجير العاب الاطفال'),
            array('id' => '2295','activity_code' => '713009','activity_name' => 'Jewellery Rental','activity_name_arabic' => 'تأجير الحلي والمجوهرات'),
            array('id' => '2296','activity_code' => '713011','activity_name' => 'Blankets  Towels & Linens Rental','activity_name_arabic' => 'تأجير البطانيات والمناشف والمفارش'),
            array('id' => '2297','activity_code' => '713012','activity_name' => 'Leisure & Sport Equipment Rental','activity_name_arabic' => 'تأجير المعدات والآلات الرياضية والترفيهية'),
            array('id' => '2298','activity_code' => '713013','activity_name' => 'Mobile Phones Rental','activity_name_arabic' => 'تأجير الهواتف  المتحركة'),
            array('id' => '2299','activity_code' => '713014','activity_name' => 'Tents Rental','activity_name_arabic' => 'تأجير الخيام'),
            array('id' => '2300','activity_code' => '721001','activity_name' => 'Computer Consultancies','activity_name_arabic' => 'استشارات اجهزة الحاسب الآلي'),
            array('id' => '2301','activity_code' => '721002','activity_name' => 'Network Consultancies','activity_name_arabic' => 'استشارات الشبكات الالكترونية'),
            array('id' => '2302','activity_code' => '721003','activity_name' => 'Information Technology Consultants','activity_name_arabic' => 'استشارات تقنية المعلومات'),
            array('id' => '2303','activity_code' => '721004','activity_name' => 'Internet Consultancy','activity_name_arabic' => 'استشارات الإنترنت'),
            array('id' => '2304','activity_code' => '722001','activity_name' => 'Computer Software House','activity_name_arabic' => 'تصميم نظم الحاسب  الآلي'),
            array('id' => '2305','activity_code' => '722002','activity_name' => 'Electronic Chips Programming','activity_name_arabic' => 'برمجة الرقائق الالكترونية'),
            array('id' => '2306','activity_code' => '722003','activity_name' => 'Information Technology Consultants','activity_name_arabic' => 'استشارات تقنية المعلومات'),
            array('id' => '2307','activity_code' => '722004','activity_name' => 'Internet Consultancy','activity_name_arabic' => 'استشارات الإنترنت'),
            array('id' => '2308','activity_code' => '722005','activity_name' => 'Web-Design','activity_name_arabic' => 'تصميم مواقع الشبكة المعلوماتية ( الانترنت)'),
            array('id' => '2309','activity_code' => '722006','activity_name' => 'Internet Content Provider','activity_name_arabic' => 'امداد مواقع الشبكة المعلوماتية ( الإنترنت) بالمحتويات'),
            array('id' => '2310','activity_code' => '722901','activity_name' => 'Software House','activity_name_arabic' => 'تصميم نظم الحاسب الآلي وأجهزة الإتصال'),
            array('id' => '2311','activity_code' => '722902','activity_name' => 'Electronic Chips Programming','activity_name_arabic' => 'برمجة الرقائق الالكترونية'),
            array('id' => '2312','activity_code' => '722903','activity_name' => 'Web-Design','activity_name_arabic' => 'تصميم مواقع الشبكة المعلوماتية ( الانترنت)'),
            array('id' => '2313','activity_code' => '722904','activity_name' => 'Internet Content Provider','activity_name_arabic' => 'امداد مواقع الشبكة المعلوماتية ( الإنترنت) بالمحتويات'),
            array('id' => '2314','activity_code' => '722905','activity_name' => 'Education & Training Computer Software','activity_name_arabic' => 'تصميم نظم الحاسب الآلي التعليمية والتدريبية'),
            array('id' => '2315','activity_code' => '722906','activity_name' => 'Computer Graphic Design Services','activity_name_arabic' => 'خدمات التصميم بالحاسب الآلي'),
            array('id' => '2316','activity_code' => '723001','activity_name' => 'Data Entry Services','activity_name_arabic' => 'خدمات ادخال البيانات'),
            array('id' => '2317','activity_code' => '724001','activity_name' => 'IT Infrastructure','activity_name_arabic' => 'انشاء البنية التحتية لتقنية المعلومات'),
            array('id' => '2318','activity_code' => '724002','activity_name' => 'Portal Building','activity_name_arabic' => 'بناء مجمعات التعامل الإلكتروني'),
            array('id' => '2319','activity_code' => '724003','activity_name' => 'Portal','activity_name_arabic' => 'مجمع للتعامل الإلكتروني'),
            array('id' => '2320','activity_code' => '724004','activity_name' => 'Internet Services','activity_name_arabic' => 'خدمات الانترنت'),
            array('id' => '2321','activity_code' => '724005','activity_name' => 'Online Competition Services','activity_name_arabic' => 'خدمات المسابقات على الانترنت'),
            array('id' => '2322','activity_code' => '724006','activity_name' => 'Electronic Business','activity_name_arabic' => 'الاعمال الإلكترونية'),
            array('id' => '2323','activity_code' => '724007','activity_name' => 'Electronic Management','activity_name_arabic' => 'الادارة الإلكترونية'),
            array('id' => '2324','activity_code' => '724008','activity_name' => 'Online Discount Services','activity_name_arabic' => 'عرض الأسعار المخفضة عبر الإنترنت'),
            array('id' => '2325','activity_code' => '725001','activity_name' => 'Computer Repairing & Maintenance','activity_name_arabic' => 'اصلاح اجهزة الحاسب  الآلي وصيانتها'),
            array('id' => '2326','activity_code' => '725002','activity_name' => 'Typewriters & Calculators Repairing & Maintenance','activity_name_arabic' => 'اصلاح الآلات  الكاتبة والحاسبة وصيانتها'),
            array('id' => '2327','activity_code' => '725003','activity_name' => 'Photocopiers Repairing & Maintenance','activity_name_arabic' => 'اصلاح آلات  ومعدات  التصوير والنسخ وصيانتها'),
            array('id' => '2328','activity_code' => '726001','activity_name' => 'Electronic Trading Center','activity_name_arabic' => 'مجمع للتعامل الإلكتروني'),
            array('id' => '2329','activity_code' => '726002','activity_name' => 'Electronic Business','activity_name_arabic' => 'الاعمال الإلكترونية'),
            array('id' => '2330','activity_code' => '729001','activity_name' => 'Public Networking Services','activity_name_arabic' => 'خدمات شبكات تقنية المعلومات'),
            array('id' => '2331','activity_code' => '729002','activity_name' => 'Computer Systems Housing Services','activity_name_arabic' => 'خدمات ايواء اجهزة ونظم المعلومات'),
            array('id' => '2332','activity_code' => '729003','activity_name' => 'Data Entry Services','activity_name_arabic' => 'خدمات ادخال البيانات'),
            array('id' => '2333','activity_code' => '729004','activity_name' => 'IT Infrastructure','activity_name_arabic' => 'انشاء البنية التحتية لتقنية المعلومات'),
            array('id' => '2334','activity_code' => '729005','activity_name' => 'Portal Building','activity_name_arabic' => 'بناء مجمعات التعامل الإلكتروني'),
            array('id' => '2335','activity_code' => '729006','activity_name' => 'Portal','activity_name_arabic' => 'مجمع للتعامل الإلكتروني'),
            array('id' => '2336','activity_code' => '729007','activity_name' => 'Internet Services','activity_name_arabic' => 'خدمات الانترنت'),
            array('id' => '2337','activity_code' => '731000','activity_name' => 'Research & Experimental Development On Natural Science','activity_name_arabic' => 'دراسات  العلوم التطبيقية'),
            array('id' => '2338','activity_code' => '731001','activity_name' => 'Pharmaceutical Researches  & Studies','activity_name_arabic' => 'الدراسات  والبحوث  الصيدلانية'),
            array('id' => '2339','activity_code' => '731002','activity_name' => 'Environmental  Consultants & Studies','activity_name_arabic' => 'الاستشارات  والدراسات  البيئية'),
            array('id' => '2340','activity_code' => '731004','activity_name' => 'Renewable Energy Consultancy','activity_name_arabic' => 'إستشارات الطاقة المتجددة'),
            array('id' => '2341','activity_code' => '731005','activity_name' => 'Technological Aspects  of Aircrafts Development','activity_name_arabic' => 'التطوير التكنولوجي للأنظمة الدقيقة الخاصة بالطائرات'),
            array('id' => '2342','activity_code' => '731006','activity_name' => 'Veterinary Research Center','activity_name_arabic' => 'مركز أبحاث بيطري'),
            array('id' => '2343','activity_code' => '732000','activity_name' => 'Research & Experimental Development On Social Science','activity_name_arabic' => 'دراسات  العلوم الاجتماعية'),
            array('id' => '2344','activity_code' => '732001','activity_name' => 'Award Rendering  Program','activity_name_arabic' => 'هيئة لمنح الجوائز العلمية'),
            array('id' => '2345','activity_code' => '732002','activity_name' => 'Educational Technologies Research & Development','activity_name_arabic' => 'البحث والتطوير في مجال تقنيات التعليم'),
            array('id' => '2346','activity_code' => '741101','activity_name' => 'Lawyers & Advocates','activity_name_arabic' => 'اعمال المحاماة'),
            array('id' => '2347','activity_code' => '741102','activity_name' => 'Legal Consultants','activity_name_arabic' => 'الاستشارات  القانونية'),
            array('id' => '2348','activity_code' => '741103','activity_name' => 'Patent & Industrial Property Agent','activity_name_arabic' => 'وكيل تسجيل براءات الاختراع والرسوم والنماذج الصناعية'),
            array('id' => '2349','activity_code' => '741104','activity_name' => 'Quality & Standardization Certificates Issuing Services','activity_name_arabic' => 'خدمات اصدار شهادات الجودة والمعايرة والتقييس'),
            array('id' => '2350','activity_code' => '741105','activity_name' => 'Trade Marks Registration Agent','activity_name_arabic' => 'وكيل تسجيل العلامات التجارية'),
            array('id' => '2351','activity_code' => '741106','activity_name' => 'Intellectual Property Registration Agent','activity_name_arabic' => 'وكيل تسجيل المصنفات الفكرية'),
            array('id' => '2352','activity_code' => '741107','activity_name' => 'Barcode Services','activity_name_arabic' => 'خدمات الترميز بالاعمدة (باركود)'),
            array('id' => '2353','activity_code' => '741109','activity_name' => 'Authors copyrights & neighboring rights collective managment services','activity_name_arabic' => 'خدمات الادارة الجماعية لحقوق المولف والحقوق المجاورة'),
            array('id' => '2354','activity_code' => '741111','activity_name' => 'Medical Billing Services','activity_name_arabic' => 'خدمات استعادة مطالبات المرافق الصحية '),
            array('id' => '2355','activity_code' => '741112','activity_name' => 'Early Learning Center','activity_name_arabic' => 'مركز تعليم مبكر'),
            array('id' => '2356','activity_code' => '741114','activity_name' => 'Sports Agent','activity_name_arabic' => 'وكيل لاعبين'),
            array('id' => '2357','activity_code' => '741115','activity_name' => 'Private Notary Public Services','activity_name_arabic' => 'خدمات الكاتب العدل الخاص'),
            array('id' => '2358','activity_code' => '741201','activity_name' => 'Auditing Of Accounts','activity_name_arabic' => 'مراجعة الحسابات'),
            array('id' => '2359','activity_code' => '741202','activity_name' => 'Accounting & Bookkeeping','activity_name_arabic' => 'تنظيم السجلات والدفاتر المحاسبية ومسكها'),
            array('id' => '2360','activity_code' => '741203','activity_name' => 'Verification of Compliance of Islamic Banking with Shari\'a','activity_name_arabic' => 'خدمات المراجعة الشرعية لمعاملات المؤسسات المالية الإسلامية'),
            array('id' => '2361','activity_code' => '741301','activity_name' => 'Marketing Research & Consultancies','activity_name_arabic' => 'استشارات ودراسات تسويقية'),
            array('id' => '2362','activity_code' => '741302','activity_name' => 'Marketing Management','activity_name_arabic' => 'الادارة التسويقية'),
            array('id' => '2363','activity_code' => '741304','activity_name' => 'Natural Gas Technology Marketing','activity_name_arabic' => 'تسويق تكنولوجيا الغاز الطبيعي'),
            array('id' => '2364','activity_code' => '741305','activity_name' => 'Foreign Securities Promotion','activity_name_arabic' => 'ترويج الأوراق المالية الأجنبية'),
            array('id' => '2365','activity_code' => '741306','activity_name' => 'Public Opinion Polling Services','activity_name_arabic' => 'خدمات إجراء إستطلاعات الرأي'),
            array('id' => '2366','activity_code' => '741401','activity_name' => 'Transport Consultancies','activity_name_arabic' => 'استشارات  النقل')
        );
        $counter = 0;

        foreach ($activity_codes as $ac){

            $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code=".trim($ac["activity_code"])."", true);
            if(!$activityCodeData && !isset($activityCodeData["id"]))
            {
                $fieldArray = array("activity_code"=>trim($ac["activity_code"]), "activity_name"=>trim($ac["activity_name"]), "activity_name_arabic"=>$ac["activity_name_arabic"]);
                if($this->sql_model->insertRecord("activity_codes", $fieldArray)){
                    $counter++;
                }


            }
        }

        echo $counter;
    }

    function importHOS()
    {
        $this->vms_model->dumpHOS();
    }

    function checkIfValueExists($source, $compareValue)
    {
        $compareFlag = false;
        if(is_array($source) && count($source) >0)
        {
            foreach ($source as $value)
            {
                if($value["LicenseNumber"] ==$compareValue["LicenseNumber"] && $value["subVenue"] ==$compareValue["subVenue"]){
                    $compareFlag = true;
                    break;
                }
            }
        }


        return $compareFlag;
    }

    function importSubVenues()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');
        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/VenuesList_V2.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();
        }

        $subVenuesListing = array();
        $duplicateValues = 0;
        $updated = 0;
        $inserted= 0;
        $ignored = 0;
        foreach ($worksheets as $key=>$sheet){
            if ($key == 0)
                continue;

            if(trim($sheet[0])!=""){
                if(!$this->checkIfValueExists($subVenuesListing, array("LicenseNumber"=>trim($sheet[0]), "subVenue"=>trim($sheet[2]))))
                {
                    $subVenuesListing[] =  array("LicenseNumber"=>trim($sheet[0]), "subVenue"=>trim($sheet[2]));
                }else{
                    $duplicateValues++;
                }
            }else{
                $ignored++;
            }
        }
        foreach ($subVenuesListing as $key=>$sheet)
        {
            $licenseNo = (isset($sheet["LicenseNumber"])  && $sheet["LicenseNumber"]!="")?trim($sheet["LicenseNumber"]):"";

            if($licenseNo!="")
            {
                $parameters = array("subVenue"=>trim($sheet["subVenue"]), "licenseNumber"=>$licenseNo);
                $companyID =  $this->sql_model->get_table_colums('companies', 'id', " WHERE license_info = '".$licenseNo."'", true);

                if(isset($companyID["id"]) && $companyID["id"]!=""){
                    $parameters["establishmentID"] =  $companyID["id"];
                    $venueData = $this->sql_model->get_table_colums('subvenues', 'id', " WHERE licenseNumber = '".$licenseNo."' and subVenue = '".$parameters["subVenue"]."'", true);

                    if(isset($venueData["id"]) && $venueData["id"]!=""){
                        $this->sql_model->updateRecord("subvenues", $parameters, array("id"=>$venueData["id"]));
                        $updated++;
                    }else{
                        $this->sql_model->insertRecord("subvenues", $parameters);
                        $inserted++;
                    }
                }else{

                    $venueData = $this->sql_model->get_table_colums('subvenues', 'id', " WHERE licenseNumber = '".$licenseNo."' and subVenue = '".$parameters["subVenue"]."'", true);

                    if(isset($venueData["id"]) && $venueData["id"]!=""){
                        $this->sql_model->updateRecord("subvenues", $parameters, array("id"=>$venueData["id"]));
                        $updated++;
                    }else{
                        $this->sql_model->insertRecord("subvenues", $parameters);
                        $inserted++;
                    }

                   /* $this->sql_model->insertRecord("subvenues", $parameters);
                    $ignored++;*/

                }
            }else{
                $ignored++;
            }
        }

        echo "Records inserted : ".$inserted."<br>";
        echo "Records updated : ".$updated."<br>";
        echo "Records ignored : ".$ignored."<br>";
        echo "Duplkicate Record : ".$duplicateValues."<br>";

        echo $this->sql_model->countRecord("subvenues", "id");
    }

    function ImportContactEmails()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');
        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/hcd.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();
        }

        $updated = 0;

        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

           if(trim($sheet[0])!=""){

              $licenseNo =  trim($sheet[0]);
              //$companyID =  $this->sql_model->get_table_colums('companies', 'id', " WHERE license_info = '".$licenseNo."'", true);
               $fieldArray = array("pro_name"=>"Contact from DED", "contact_designation"=>1, "contact_provider_name"=>"Contact from Classification", "contact_provided_by"=>5);
               $fieldArray["pro_name"] = trim($sheet[7]);
               $fieldArray["pro_email"] =trim($sheet[9]);
               $fieldArray["pro_contact_no"] = trim($sheet[10]);

              $companyData = $this->sql_model->get_table_colums("companies", "id , pro_name , pro_email, pro_contact_no" , " WHERE license_info = '".$licenseNo."'", true);

              if(is_array($companyData)  && isset($companyData["id"]) && $companyData["id"]!="" && trim($companyData["pro_name"])=="" && trim($companyData["pro_email"])=="" && trim($companyData["pro_contact_no"])==""){
                  $this->sql_model->updateRecord("companies",$fieldArray, array("id"=>$companyData["id"]));
                  $updated++;
              }

           }
        }
        echo "Records updated : ".$updated."<br>";

    }

    function ImportAreas()
    {
        require_once(APPPATH . 'libraries/PHPExcel.php');
        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/Areas.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();
        }

        $areaListing = $worksheets;
        $selectedAreas = array();

        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            $selectedAreas[] = array("area_name"=>trim($sheet[1]),"area_name_arabic"=>trim($sheet[2]) );
        }
        //select unique areas
        $areas = $this->multi_unique($selectedAreas);//array_unique($selectedAreas);
        if(is_array($areas) && count($areas) > 0)
        {
           $this->saveAreasAndAssignToEstablishments($areas, $areaListing);
            /* foreach ($areas as $area)
            {
                $this->sql_model->insertRecord("areas", array("area_name"=>$area["area_name"], "area_name_arabic"=>$area["area_name_arabic"]));
            }*/
        }
    }

    function saveAreasAndAssignToEstablishments($areas, $areaListing)
    {
        if(is_array($areas) && count($areas) >0)
        {
               $area = array_pop($areas);

               $areaData = $this->sql_model->get_table_colums('areas', 'id', " WHERE area_name = N'".$area["area_name"]."'", true);
            if(is_array($areaData) && count($areaData) > 0)
            {
                $areaID = $areaData["id"];

            }else{
                $areaID = $this->sql_model->insertRecord("areas", array("area_name"=>$area["area_name"], "area_name_arabic"=>$area["area_name_arabic"]));

            }

               if($areaID!="")
               {
                   $companiesLicenses = $this->getAreaCompanies($areaListing, $area);
                   if(is_array($companiesLicenses) && count($companiesLicenses) >0)
                   {
                       foreach ($companiesLicenses as $companyLicense)
                       {
                           $this->sql_model->updateRecord("companies", array("area_id"=>$areaID), array("license_info"=>$companyLicense));
                       }
                   }
               }

            if(is_array($areas) && count($areas) >0){
                $this->saveAreasAndAssignToEstablishments($areas, $areaListing);
            }
        }
    }

    function getAreaCompanies($areaListing, $area){
        $license = array();

        foreach ($areaListing as $value)
        {
            if(trim($value[1]) == $area["area_name"] && trim($value[2]) ==$area["area_name_arabic"])
            {
                $license[] = trim($value[0]);
            }
        }
        return $license;
    }

    private function multi_unique($src){
        $output = array_map("unserialize",
            array_unique(array_map("serialize", $src)));
        return $output;
    }

    function ImportEstablishments()
    {
        require_once(APPPATH . 'libraries/PHPExcel.php');
        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/updated_establishments.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();
        }

        $insertedRecords = 0;
        $updatedRecords = 0;

        if (is_array($worksheets) && count($worksheets)>0) {

            foreach($worksheets as $key=>$establishment)
            {
                if($key==0)
                    continue;

                if(trim($establishment[0])!="" && is_numeric(trim($establishment[0])))
                {
                    $activityCode = trim($establishment[3]);

                    $activityCodeData = array();
                    if($activityCode!="" && is_numeric($activityCode)){
                        $activityCodeData = $this->sql_model->get_table_colums('activity_codes', 'id', " WHERE activity_code='".$activityCode."'", true);

                    }

                    $latitude = 0;
                    $longitude = 0 ;
                    $est_name = trim($establishment[1]);
                    $est_name_arabic = trim($establishment[2]);

                    if(strlen($est_name)>250)
                    {
                        $exploded_name = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name));

                        if(isset($exploded_name[0]))
                        {
                            $est_name = $exploded_name[0];
                        }
                    }

                    if(strlen($est_name_arabic)>250)
                    {
                        $exploded_name_arabic = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name_arabic));

                        if(isset($exploded_name_arabic[0]))
                        {
                            $est_name_arabic = $exploded_name_arabic[0];
                        }
                    }

                    $fieldArray = array('company_name' => $est_name, 'company_name_arabic' =>$est_name_arabic, 'license_info' =>trim($establishment[0]), 'license_issue_date' => date("Y-m-d", strtotime(trim($establishment[11]))), 'license_expire_date'=> date("Y-m-d", strtotime(trim($establishment[8]))),'address'=>trim($establishment[17]),
                        'landline'=>trim($establishment[12]), 'phone_no'=>trim($establishment[13]), 'email_address'=>trim($establishment[16]),
                        'category_name'=>trim($establishment[4]), 'category_name_arb'=>trim($establishment[5]), 'created_date'=>date("Y-m-d H:i:s", strtotime(trim($establishment[9]))));


                    if(trim($establishment[18]) != "" && is_numeric(trim($establishment[18]) ) && strpos(trim($establishment[18]) , ".") && strpos(trim($establishment[18]) , ".") ==2)
                    {
                        $latitude =  floatval(trim($establishment[18]))?trim($establishment[18]):0;
                    }

                    if(trim($establishment[19]) != "" && is_numeric(trim($establishment[19])) && strpos(trim($establishment[19]), ".") && strpos(trim($establishment[19]), ".") ==2)
                    {
                        $longitude =  floatval(trim($establishment[19]))?trim($establishment[19]):0;
                    }
                    $companyData = $this->sql_model->get_table_colums("companies", "id, latitude , longitude", " WHERE license_info = '".trim($establishment[0])."'", true);

                    if(is_array($companyData) && count($companyData)>0 && isset($companyData["id"]) && $companyData["id"]!="")
                    {
                        if($companyData["latitude"] < 1 && $companyData["longitude"]  < 1)
                        {
                            $fieldArray["latitude"] = $latitude;
                            $fieldArray["longitude"] = $longitude;
                        }

                        $this->sql_model->updateRecord('companies', $fieldArray, array("id"=>$companyData["id"]));


                        $insert_activity_flag =  true;

                        if(isset($activityCodeData["id"]) && $activityCodeData["id"]!="")
                        {
                            $activityData = $this->sql_model->get_table_colums("company_activity_code", "id", " WHERE 	company_id = ".$companyData["id"]." AND activity_id = ".$activityCodeData["id"]."", true);
                            if(is_array($activityData) && count($activityData)>0)
                            {
                                $insert_activity_flag = false;
                            }

                            if($insert_activity_flag){
                                $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$companyData["id"], "activity_id"=>$activityCodeData["id"]));

                            }



                        }

                        $updatedRecords++;
                    }
                    else
                    {
                        $fieldArray["latitude"] = $latitude;
                        $fieldArray["longitude"] = $longitude;
                        $companyID  =  $this->sql_model->insertRecord('companies', $fieldArray);

                        if(isset($activityCodeData["id"])) {
                            $this->sql_model->insertRecord("company_activity_code", array("company_id" => $companyID, "activity_id" => $activityCodeData["id"]));
                        }
                        $insertedRecords++;
                    }

                }

            }

            echo "updated: ".$updatedRecords."<br> Inserted: ".$insertedRecords;
        }
        else{
            echo "no record found";
        }


        $this->sql_model->insertRecord("vms_logs", array("type"=>"establishment",  "recordInserted"=>$insertedRecords, "recordUpdated"=>$updatedRecords, "lastCreatedDateTime"=>date("Y-m-d h:i:s", time())));



    }


    // ##################################Add Question#####################################################

    function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

