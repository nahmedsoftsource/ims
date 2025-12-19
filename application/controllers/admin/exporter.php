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
                $parameters = array("subVenue"=>customSanitize(trim($sheet["subVenue"])), "licenseNumber"=>customSanitize($licenseNo));
                $companyID =  $this->sql_model->get_table_colums('companies', 'id', " WHERE license_info = N'".customSanitize($licenseNo)."'", true);

                if(isset($companyID["id"]) && $companyID["id"]!=""){
                    $parameters["establishmentID"] =  $companyID["id"];
                    $venueData = $this->sql_model->get_table_colums('subvenues', 'id', " WHERE licenseNumber = N'".customSanitize($licenseNo)."' and subVenue = N'".customSanitize($parameters["subVenue"])."'", true);

                    if(isset($venueData["id"]) && $venueData["id"]!=""){
                        $this->sql_model->updateRecord("subvenues", $parameters, array("id"=>$venueData["id"]));
                        $updated++;
                    }else{
                        $this->sql_model->insertRecord("subvenues", $parameters);
                        $inserted++;
                    }
                }else{

                    $venueData = $this->sql_model->get_table_colums('subvenues', 'id', " WHERE licenseNumber = N'".customSanitize($licenseNo)."' and subVenue = N'".customSanitize($parameters["subVenue"])."'", true);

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
        echo "Duplicate Record : ".$duplicateValues."<br>";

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

    private function saveAreasAndAssignToEstablishments($areas, $areaListing)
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

    private function getAreaCompanies($areaListing, $area){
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

    function importElectronicCheckList()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/electronicCheckList.xlsx';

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





        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'مخالفات الربط الالكتروني' AND group_id=1", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'مخالفات الربط الالكتروني'", true);

        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"مخالفات الربط الالكتروني" , "group_id"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"مخالفات الربط الالكتروني"));

        }

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 || $key==1)
                continue;

            if(trim($sheet[0])!="" && trim($sheet[2])!="" )
            {
                $violationCode = $sheet[2];
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                if(is_array($vioData) && count($vioData) >0)
                {
                    $questionArray = array('question_desc' => trim($sheet[0]), 'list_id' => $listID);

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

    function importClassificationCheckList()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/classificationCheckList.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 1;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }


        $classificationCategories = array("اندية صحية" , "لوحات" , "مزاولة نشاط" , "معايير تصنيف");

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."'", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory));
            }


        }

       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'مخالفات ترخيص وتصنيف' AND group_id=1 AND classification_flag=1", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'مخالفات ترخيص وتصنيف'", true);

       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"مخالفات ترخيص وتصنيف" , "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"مخالفات ترخيص وتصنيف"));

       }


      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 || $key==1)
                continue;

            if(trim($sheet[1])!="" && trim($sheet[5])!="" && trim($sheet[6])!="" )
            {
                $violationCode = trim($sheet[6]);
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[3]), "violation_name_arabic"=>trim($sheet[1]), "violation_id"=>trim($sheet[5]), "violation_code"=>trim($sheet[6]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[1]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[7])."'", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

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
                        $questionCount++;
                    }
                }

            }
        }

        echo $questionCount." questions inserted";


    }

    function importDTCM_DST_Checklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/DST_classification_checklist.xlsx';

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


       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = 'DST Checklist' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = 'DST Checklist'", true);
       $DST_CategoriesListing = $this->sql_model->get_table_colums("dst_category_list");
        $typeID= "";
        $listID="";

       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"DST Checklist", "group_id"=>1, "is_dst_category"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"DST Checklist"));

       }


        $checklistConfigurationsRecord = $this->sql_model->get_table_colums("checklist_configurations", "id", " where checklist_id = ".$listID."", true);

       if(!isset($checklistConfigurationsRecord["id"]))
       {
           $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0, "followup_days"=>30));
       }

        $questionCount = 0;
        $questionCountUpdated = 0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[0])!=""  )
            {
                $Question_DST_Categories = array();

                $dst_question_arabic = (isset($sheet[0]) && trim($sheet[0])!="")?customSanitize(trim($sheet[0])):"";
                $dst_question = (isset($sheet[1]) && trim($sheet[1])!="")?customSanitize(trim($sheet[1])):"";
                $dst_category_arabic = (isset($sheet[2]) && trim($sheet[2])!="")?customSanitize(trim($sheet[2])):"";
                $dst_category = (isset($sheet[3]) && trim($sheet[3])!="")?customSanitize(trim($sheet[3])):"";

                $Question_DST_Categories[] = (isset($sheet[4]) && trim($sheet[4])!="")?customSanitize(trim($sheet[4])):"";
                $Question_DST_Categories[] = (isset($sheet[5]) && trim($sheet[5])!="")?customSanitize(trim($sheet[5])):"";
                $Question_DST_Categories[] = (isset($sheet[6]) && trim($sheet[6])!="")?customSanitize(trim($sheet[6])):"";
                $Question_DST_Categories[] = (isset($sheet[7]) && trim($sheet[7])!="")?customSanitize(trim($sheet[7])):"";
                $Question_DST_Categories[] = (isset($sheet[8]) && trim($sheet[8])!="")?customSanitize(trim($sheet[8])):"";
                $Question_DST_Categories[] = (isset($sheet[9]) && trim($sheet[9])!="")?customSanitize(trim($sheet[9])):"";
                $Question_DST_Categories[] = (isset($sheet[10]) && trim($sheet[10])!="")?customSanitize(trim($sheet[10])):"";
                $Question_DST_Categories[] = (isset($sheet[11]) && trim($sheet[11])!="")?customSanitize(trim($sheet[11])):"";
                $Question_DST_Categories[] = (isset($sheet[12]) && trim($sheet[12])!="")?customSanitize(trim($sheet[12])):"";
                $Question_DST_Categories[] = (isset($sheet[13]) && trim($sheet[13])!="")?customSanitize(trim($sheet[13])):"";
                $Question_DST_Categories[] = (isset($sheet[14]) && trim($sheet[14])!="")?customSanitize(trim($sheet[14])):"";
                $Question_DST_Categories[] = (isset($sheet[15]) && trim($sheet[15])!="")?customSanitize(trim($sheet[15])):"";
                $Question_DST_Categories[] = (isset($sheet[16]) && trim($sheet[16])!="")?customSanitize(trim($sheet[16])):"";
                $Question_DST_Categories[] = (isset($sheet[17]) && trim($sheet[17])!="")?customSanitize(trim($sheet[17])):"";
                $Question_DST_Categories[] = (isset($sheet[18]) && trim($sheet[18])!="")?customSanitize(trim($sheet[18])):"";
                $Question_DST_Categories[] = (isset($sheet[19]) && trim($sheet[19])!="")?customSanitize(trim($sheet[19])):"";
                $Question_DST_Categories[] = (isset($sheet[20]) && trim($sheet[20])!="")?customSanitize(trim($sheet[20])):"";


                if(isset($dst_question) &&  $dst_question!="")
                {

                    $questionArray = array('question_desc' => trim($dst_question_arabic), "question_desc_en"=>trim($dst_question), 'list_id' => $listID);

                    $dstQuestionCategoryData = $this->sql_model->get_table_colums("classification_categories", "id", " where name = '".$dst_category."'", true);

                    if(isset($dstQuestionCategoryData["id"]) && $dstQuestionCategoryData["id"]!="" && is_numeric($dstQuestionCategoryData["id"]) && $dstQuestionCategoryData["id"]>0)
                    {
                        $this->sql_model->updateRecord("classification_categories", array("name"=>$dst_category, "name_arabic"=>$dst_category_arabic, "categoryID"=>$typeID), array("id"=>$dstQuestionCategoryData["id"]));
                        $questionArray["classification_category_id"]=  $dstQuestionCategoryData["id"];
                    }else{
                        $questionArray["classification_category_id"] = $this->sql_model->insertRecord("classification_categories", array("name"=>$dst_category, "name_arabic"=>$dst_category_arabic, "categoryID"=>$typeID));

                    }

                    $QuestionRecord  = $this->sql_model->get_table_colums("questions", "id", " WHERE question_desc_en = N'".$dst_question."'", true);

                    if(isset($QuestionRecord["id"]) && $QuestionRecord["id"]!="" && is_numeric($QuestionRecord["id"]) && $QuestionRecord["id"]>0) {
                        $this->sql_model->updateRecord("questions", $questionArray, array("id"=>$QuestionRecord["id"]));

                        if(isset($Question_DST_Categories) && is_array($Question_DST_Categories) && count($Question_DST_Categories)>0)
                        {
                            foreach ($Question_DST_Categories as $QuestionCat)
                            {
                                $DST_cat_ID = $this->checkIfCategoryPresent($DST_CategoriesListing,$QuestionCat );

                                if(isset($DST_cat_ID) && $DST_cat_ID!="" && $DST_cat_ID>0)
                                {
                                    $dstQuestionData  = $this->sql_model->get_table_colums("dst_questions_category", "id", " where question_id = ".$QuestionRecord["id"]." AND dst_category_id=".$DST_cat_ID." ", true);
                                    if(!isset($dstQuestionData["id"]))
                                    {
                                        $this->sql_model->insertRecord("dst_questions_category",array("question_id"=>$QuestionRecord["id"], "dst_category_id"=>$DST_cat_ID) );

                                    }
                                }
                            }
                        }


                        $questionCountUpdated++;
                    }else{

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Met");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"Met" );
                            $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"Unmet", "is_media"=>1);

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;


                            if(isset($Question_DST_Categories) && is_array($Question_DST_Categories) && count($Question_DST_Categories)>0)
                            {
                                foreach ($Question_DST_Categories as $QuestionCat)
                                {
                                    $DST_cat_ID = $this->checkIfCategoryPresent($DST_CategoriesListing,$QuestionCat );

                                    if(isset($DST_cat_ID) && $DST_cat_ID!="" && $DST_cat_ID>0)
                                    {
                                        $this->sql_model->insertRecord("dst_questions_category",array("question_id"=>$questionID, "dst_category_id"=>$DST_cat_ID) );
                                    }
                                }
                            }
                        }

                    }
                }




            }
        }

        if(isset($typeID) && $typeID!="" && is_numeric($typeID))
        {

            $ac1 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=1 ", true);
            if(!isset($ac1["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>1));
            }

            $ac2 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=2 ", true);
            if(!isset($ac2["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>2));
            }

            $ac3 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=5 ", true);
            if(!isset($ac3["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>5));
            }

            $ac4 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=13 ", true);
            if(!isset($ac4["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>13));
            }



        }

        echo " Total inserted: ".$questionCount."<br>Total updated: ".$questionCountUpdated;


    }

    private  function checkIfCategoryPresent($DST_CategoriesListing,$QuestionCat )
    {
        $DST_CategoryID = "";
        foreach ($DST_CategoriesListing as $value)
        {
            if(isset($value["title"]) && strtolower(trim($value["title"])) == strtolower(trim($QuestionCat)))
            {
                $DST_CategoryID =  $value["id"];
                break;
            }
        }

        return $DST_CategoryID;
    }

    function importDTCM_DST_Categories()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/DST_classification_checklist.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 1;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }

        $inserted=0;
        $updated=0;

        foreach ($worksheets  as $key=>$category)
        {
            if($key==0)
            {
                continue;
            }

              $CategoryTitle = (isset($category[0]) &&  trim($category[0])!="")?customSanitize(trim($category[0])):"";
              $CategoryTitleArabic = (isset($category[1]) &&  trim($category[1])!="")?customSanitize(trim($category[1])):"";


              if($CategoryTitle!="")
              {
                  $DST_data = $this->sql_model->get_table_colums("dst_category_list", "id", " WHERE title=N'".$CategoryTitle."'", true);
                  if(isset($DST_data["id"]) && $DST_data["id"]!="" && is_numeric($DST_data["id"]) && $DST_data["id"] >0)
                  {
                      $this->sql_model->updateRecord("dst_category_list", array("title"=>$CategoryTitle, "title_arabic"=>$CategoryTitleArabic), array("id"=>$DST_data["id"]));
                    $updated++;
                  }else
                  {
                      $this->sql_model->insertRecord("dst_category_list", array("title"=>$CategoryTitle, "title_arabic"=>$CategoryTitleArabic));
                    $inserted++;
                  }
              }

        }

        echo "Total added: ".$inserted."<br>Total updated: ".$updated;

    }

    function importSustList()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/DTCM_Hotel_Classification.xlsx';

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




        $classificationCategories = array("1 Public Areas", "2 Food & Beverage", "5 Leisure", "3 Conference & Banqueting", "4 Services");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = 'Assessment Area Checklist' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = 'Assessment Area Checklist'", true);

       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"Assessment Area Checklist", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"Assessment Area Checklist"));

       }

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."'", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[4])!="" && trim($sheet[30])!="" && trim($sheet[33])!="" )
            {
                $violationCode = trim($sheet[30]);
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[33]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[4])."'", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    //$QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[33])."' " , true);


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
                            $questionCount++;
                        }

                        $inserted++;




                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

    // ##################################Add Question#####################################################

    function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }


    function importHotelDetails($hotelNo="0070")
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/'.$hotelNo.'.xlsx';

        $pathInfo = pathinfo($inputFileName);
        $inputFileType = $pathInfo['extension'] == 'xlsx' ? 'Excel2007' : 'Excel5';

        $sheetIndex = 0;

        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
        $sheetnames = $objReader->listWorksheetNames($inputFileName);
        //$objReader->setLoadSheetsOnly($sheetname);
        $objReader->setLoadSheetsOnly($sheetnames[$sheetIndex]);
        $objPHPExcel = $objReader->load($inputFileName);

        $Dateofvisit= "";
        $Inspected= "";
        $RPNo = "";
        $HotelName = "";
        $HotelClassification = "";
        $DEDNo="";
        $HotelCoordinates="";
        $DEWACollectiveAccountNo="";
        $HotelRepresentative="";
        $HotelRepresentativeDesignation="";
        $ResultOfCommunication="";
        $NumbersOfMetersOnSite ="";
        $Electricity ="";
        $Water ="";
        $DistrictCooling ="";
        $PremisesNumber ="";
        $AccountNo ="";
        $BusinessPartnerNo ="";





        foreach ($objPHPExcel->getWorksheetIterator() as $key=>$worksheet) {
            $worksheets = $worksheet->toArray();

        }



        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            if(strtolower(trim($sheet[0])) ==strtolower("Date of visit"))
            {
                $Dateofvisit=  trim($sheet[1]);
            }

            //Inspected
            if (strpos(trim($sheet[2]), 'Inspected') !== false) {
               $inspectedData= explode(":", trim($sheet[2]));
               if(isset($inspectedData[1]))
               {
                   $Inspected= $inspectedData[1];
               }
            }
            //Date of visit
            if(strtolower(trim($sheet[0])) ==strtolower("Date of visit"))
            {
                $Dateofvisit=  trim($sheet[1]);
            }
            // RP No.
            if(strtolower(trim($sheet[3])) ==strtolower("RP No."))
            {
                $RPNo=  trim($sheet[4]);
            }

            // Hotel Name
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Name"))
            {
                $HotelName=  trim($sheet[1]);
            }

            // Hotel Classification
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Classification"))
            {
                $HotelClassification=  trim($sheet[1]);
            }

            // Hotel Classification
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Classification"))
            {
                $HotelClassification=  trim($sheet[1]);
            }
            // DED No.
            if(strtolower(trim($sheet[3])) ==strtolower("DED No."))
            {
                $DEDNo=  trim($sheet[4]);
            }

            // Hotel Coordinates
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Coordinates"))
            {
                $HotelCoordinates=  trim($sheet[1]);
            }

            // Hotel Representative
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Representative"))
            {
                $HotelRepresentative=  trim($sheet[1]);
            }

            // Hotel Representative
            if(strtolower(trim($sheet[0])) ==strtolower("Hotel Representative Designation"))
            {
                $HotelRepresentativeDesignation=  trim($sheet[1]);
            }

            // Hotel Representative
            if(strtolower(trim($sheet[0])) ==strtolower("Result of Communication"))
            {
                $ResultOfCommunication=  trim($sheet[1]);
            }

            // Hotel Representative
            if(strtolower(trim($sheet[0])) ==strtolower("Result of Communication"))
            {
                $ResultOfCommunication=  trim($sheet[1]);
            }

            // DEWA Collective Account No.
            if(strtolower(trim($sheet[3])) ==strtolower("DEWA Collective Account No."))
            {
                $DEWACollectiveAccountNo=  trim($sheet[4]);
            }

            // Electricity
            if( strtolower(trim($sheet[0])) ==strtolower("Numbers of Meters on site") && strtolower(trim($sheet[1])) ==strtolower("Electricity"))
            {
                $Electricity=  trim($worksheets[($key+1)][1]);
            }

            // Water
            if(strtolower(trim($sheet[0])) ==strtolower("Numbers of Meters on site") &&  strtolower(trim($sheet[3])) ==strtolower("Water"))
            {
                $Water=  trim($worksheets[($key+1)][3]);
            }

            // District Cooling
            if(strtolower(trim($sheet[0])) ==strtolower("Numbers of Meters on site") && strtolower(trim($sheet[5])) ==strtolower("District Cooling"))
            {
                $DistrictCooling=  trim($worksheets[($key+1)][5]);
            }

            // Premises Number
            if(strtolower(trim($sheet[0])) ==strtolower("Premises Number"))
            {
                $sheetData = array();
                $sheetData= $sheet;
                foreach ($sheetData as $PremiseKey =>$PremisesValue)
                {
                    if($PremiseKey==0)
                        continue;

                    if(trim($PremisesValue)!="")
                    {
                        $PremisesNumber.= ($PremisesNumber!="")?", ".$PremisesValue:$PremisesValue;
                    }

                }
            }

            // Account No.
            if(strtolower(trim($sheet[0])) ==strtolower("Account No."))
            {
                $sheetData = array();
                $sheetData= $sheet;
                $AccountType = $worksheets[($key-1)];

                foreach ($sheetData as $accountKey =>$accountValue)
                {
                    if($accountKey==0)
                        continue;

                    if(trim($accountValue)!="")
                    {
                        $AccountNo.= ($AccountNo!="")?", ".$accountValue."-".$AccountType[$accountKey]:$accountValue."-".$AccountType[$accountKey];
                    }

                }
            }

            // Business Partner No.
            if(strtolower(trim($sheet[0])) ==strtolower("Business Partner No."))
            {
                $sheetData = array();
                $sheetData= $sheet;
                foreach ($sheetData as $bpKey =>$bpValue)
                {
                    if($bpKey==0)
                        continue;

                    if(trim($bpValue)!="")
                    {
                        $BusinessPartnerNo.= ($BusinessPartnerNo!="")?", ".$bpValue:$bpValue;
                    }

                }
            }
        }

        echo "<b>Inspected Date:</b> ".$Dateofvisit;
        echo "<br>";
        echo "<b>Inspected: </b>".$Inspected;
        echo "<br>";
        echo "<b>RP No: </b>".$RPNo;
        echo "<br>";
        echo "<b>Hotel Name: </b>".$HotelName;
        echo "<br>";
        echo "<b>Hotel Classification: </b>".$HotelClassification;
        echo "<br>";
        echo "<b>DED No.: </b>".$DEDNo;
        echo "<br>";
        echo "<b>Hotel Coordinates:</b> ".$HotelCoordinates;
        echo "<br>";
        echo "<b>Hotel Representative:</b> ".$HotelRepresentative;
        echo "<br>";
        echo "<b>Hotel Representative Designation: </b>".$HotelRepresentativeDesignation;

        echo "<br>";
        echo "<b>Result of Communication: </b>".$ResultOfCommunication;

        echo "<br>";
        echo "<b>Electricity: </b>".$Electricity;
        echo "<br>";
        echo "<b>Water:</b> ".$Water;
        echo "<br>";
        echo "<b>District Cooling: </b>".$DistrictCooling;

        echo "<br>";
        echo "<b>Premises Number:</b>".$PremisesNumber;
        echo "<br>";
        echo "<b>Account No.:</b> ".$AccountNo;
        echo "<br>";
        echo "<b>Business Partner No.:</b> ".$BusinessPartnerNo;
    }


    function importNewCheckList()
    {

        $violationList = array(

            array
            (
                "ViolationID" => 311,
                "OffenceCode" => 9362,
                "Violation_Description" => "بيع تذاكر لا تحتوي على الرمز الإلكتروني أو بيعها من قبل جهة غير مشتركة في نظام التذاكر الإلكتروني" ),

            array
            (
                "ViolationID" => 312,
                "OffenceCode" =>9363 ,
                "Violation_Description"=> "إعادة بيع التذاكر المستخدمة"
            ),
            array
            (
                "ViolationID" => 313,
                "OffenceCode" => 9364,
                "Violation_Description"=> "صرف أو توزيع التذاكر المجانية بمقابل"
            ),
            array
            (
                "ViolationID" =>314 ,
                "OffenceCode" => 9365,
                "Violation_Description"=> "عدم رد قيمة التذكرة للعميل في حال إلغاء الفعالية في الموعد المحدد"
            ),
            array
            (
                "ViolationID" =>315 ,
                "OffenceCode" => 9366,
                "Violation_Description"=> "عدم تسديد الرسم المقرر على صرف التذاكر خلال المدة التي تحددها الدائرة"
            ),
            array
            (
                "ViolationID" => 316,
                "OffenceCode" => 9367,
                "Violation_Description"=> "القيام بتوزيع التذاكر من قبل جهة غير مصرح لها بذلك من الدائرة"
            ),
            array
            (
                "ViolationID" => 317,
                "OffenceCode" => 9368,
                "Violation_Description"=> "إدخال بيانات في نظام التذاكر الإلكتروني من أشخاص غير مصرح لهم بذلك"
            ),
            array
            (
                "ViolationID" => 318,
                "OffenceCode" => 9369,
                "Violation_Description"=> "تقديم بيانات غير صحيحة في نظام التذاكر الإلكتروني أو نظام الترخيص الإلكتروني"
            ),
            array
            (
                "ViolationID" => 319,
                "OffenceCode" => 9370,
                "Violation_Description"=> "إقامة فعالية قبل إدخالها في نظام  الترخيص الإلكتروني وصدور الموافقة على إقامتها"
            ),
            array
            (
                "ViolationID" => 320,
                "OffenceCode" => 9371,
                "Violation_Description"=> "ربط الحاسوب الخاص بنظام الترخيص الإلكتروني أو نظام التذاكر الإلكتروني بنظام أو برنامج آخر قبل الحصول على موافقة الدائرة المسبقة على ذلك"
            ),
            array
            (
                "ViolationID" =>321 ,
                "OffenceCode" => 9372,
                "Violation_Description"=> "عدم قيام الجهات التي تقوم بتنظيم أو تنفيذ الفعاليات أو تسويق أو توزيع أو صرف التذاكر بتوفيق أوضاعها وفقاً لأحكام المرسم رقم (25) لسنة 2013 المشار إليه"
            ));


        $typeID ="";
        $listID ="";
        $counter = 0;

        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'الرقابة على فعاليات الاعمال وغيرها'", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'الرقابة على فعاليات الاعمال وغيرها'", true);

        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"الرقابة على فعاليات الاعمال وغيرها" , "group_id"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"الرقابة على فعاليات الاعمال وغيرها"));

        }


        if($listID!="" && $typeID!="")
        {
            $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));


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
                    $questionData  = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".$violation["Violation_Description"]."'  AND list_id = ".$listID."" , true);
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
        }



        echo "Question added: ".$counter;

    }


    function importDMChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/DM_Checklist.xlsx';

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


        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'بلدية دبي' AND group_id=1", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'بلدية دبي'", true);

        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"بلدية دبي", "group_id"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"بلدية دبي"));

        }

        $checkListConfiguration = $this->sql_model->get_table_colums("checklist_configurations", "id", " where checklist_id = ".$listID."", true);

        if(!isset($checkListConfiguration["id"]))
        {
            $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0, "send_email_flag"=>0));
        }


        $added = 0;
        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            if(isset($sheet[0]) &&  trim($sheet[0])!="" && isset($sheet[1]) &&  trim($sheet[1])!="" && isset($sheet[2]) &&  trim($sheet[2])!="" )
            {
                $questionDesc = (isset($sheet[0]) && $sheet[0]!="")?customSanitize(trim($sheet[0])):"";
                $questionDescArabic = (isset($sheet[1]) && $sheet[1]!="")?customSanitize(trim($sheet[1])):"";
                $violationCode = (isset($sheet[2]) && $sheet[2]!="")?customSanitize(trim($sheet[2])):"";
                $VMS_ViolationID = (isset($sheet[3]) && $sheet[3]!="")?customSanitize(trim($sheet[3])):"";

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);
                $ViolationID = "";

                if(isset($vioData["id"]) && $vioData["id"]!="" && is_numeric($vioData["id"]) && $vioData["id"] > 0)
                {
                    $ViolationID = $vioData["id"];
                }else{
                    $ViolationID=  $this->sql_model->insertRecord("violations",array("violation_name"=>$questionDesc, "violation_name_arabic"=>$questionDescArabic, "violation_id"=>$VMS_ViolationID, "violation_code"=>$violationCode, "first_amount"=>0, "second_amount"=>0, "third_amount"=>0, "fourth_amount"=>0 ) );
                }
                if(isset($ViolationID) && $ViolationID!="" && is_numeric($ViolationID))
                {

                    $questionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".$questionDesc."' AND list_id=".$listID."" , true);

                    if(!isset($questionData["id"]))
                    {
                        $questionArray = array('question_desc' => $questionDescArabic, 'question_desc_en' => $questionDesc, 'list_id' => $listID);


                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        $added++;
                        if(isset($questionID) && $questionID!="" && is_numeric($questionID))
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                            $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$ViolationID);

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                        }
                    }

                }

            }
        }

        if(isset($typeID) && $typeID!="" && is_numeric($typeID))
        {

            $ActivityCodes = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17);

            foreach ($ActivityCodes as $activityCodeID)
            {
                $catAC_Data = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id= ".$activityCodeID."", true);

                if(!isset($catAC_Data["id"]))
                {
                    $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>$activityCodeID));
                }
            }



        }



        echo "Questions added: ".$added."";

    }

    function importCovidChecklist()
    {

        $added= 0;
        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/covid19.xlsx';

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




        $typeID= "";
        $listID = "";
        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = 'COVID-19' AND group_id=1", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = 'COVID-19'", true);

        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"COVID-19" , "group_id"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"COVID-19"));

        }

        $checkListConfiguration = $this->sql_model->get_table_colums("checklist_configurations", "id", " where checklist_id = ".$listID."", true);

        if(!isset($checkListConfiguration["id"]))
        {
            $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0, "send_email_flag"=>0));
        }

       // $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[3])!="" )
            {
                 $violationCode = trim($sheet[0]);

               // $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);


                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $ViolationID = "";

                if(isset($vioData["id"]) && $vioData["id"]!="" && is_numeric($vioData["id"]) && $vioData["id"] > 0)
                {
                    $ViolationID = $vioData["id"];
                }else{
                    $ViolationID=  $this->sql_model->insertRecord("violations",array("violation_name"=>trim($sheet[3]), "violation_name_arabic"=>trim($sheet[4]), "violation_id"=>$violationCode, "violation_code"=>$violationCode, "first_amount"=>trim($sheet[6]), "second_amount"=>0, "third_amount"=>0, "fourth_amount"=>0 ) );


                }

                if(isset($ViolationID) && is_numeric($ViolationID) && $ViolationID > 0)
                {
                    //$questionArray = array('question_desc' => trim($sheet[4]), 'question_desc_en'=>trim($sheet[3]),   'list_id' => $listID);

                    //$questionID = $this->sql_model->insertRecord("questions", $questionArray);


                    $questionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc_en = N'".trim($sheet[3])."' AND list_id=".$listID."" , true);

                    if(!isset($questionData["id"]))
                    {
                        $questionArray = array('question_desc' => htmlspecialchars(trim($sheet[4])), 'question_desc_en'=>htmlspecialchars(trim($sheet[3])),   'list_id' => $listID);


                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        $added++;
                        if(isset($questionID) && $questionID!="" && is_numeric($questionID))
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                            $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$ViolationID);

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );

                        }
                    }




                }

            }
        }

        if(isset($typeID) && $typeID!="" && is_numeric($typeID))
        {

            $ac1 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=1 ", true);
            if(!isset($ac1["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>1));
            }

            $ac2 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=2 ", true);
            if(!isset($ac2["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>2));
            }

            $ac3 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=3 ", true);
            if(!isset($ac3["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>3));
            }

            $ac4 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=4 ", true);
            if(!isset($ac4["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>4));
            }

            $ac5 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=5 ", true);
            if(!isset($ac5["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>5));
            }

            $ac6 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=6 ", true);
            if(!isset($ac6["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>6));
            }

            $ac7 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=7 ", true);
            if(!isset($ac7["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>7));
            }

            $ac8 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=8 ", true);
            if(!isset($ac8["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>8));
            }

            $ac9 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=9 ", true);
            if(!isset($ac9["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>9));
            }

            $ac10 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=10 ", true);
            if(!isset($ac10["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>10));
            }

            $ac11 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=11 ", true);
            if(!isset($ac11["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>11));
            }

            $ac12 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=12 ", true);
            if(!isset($ac12["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>12));
            }
            $ac13 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=13 ", true);
            if(!isset($ac13["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>13));
            }
            $ac14 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=14 ", true);
            if(!isset($ac14["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>14));
            }

            $ac15 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=15 ", true);
            if(!isset($ac15["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>15));
            }
            $ac16 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=16 ", true);
            if(!isset($ac16["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>16));
            }

            $ac17 = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id = '".$typeID."' AND activity_id=17 ", true);
            if(!isset($ac17["id"]))
            {
                $this->sql_model->insertRecord("category_activity_code", array("category_id"=>$typeID, "activity_id"=>17));
            }



        }


        echo "Questions added: ".$added;
    }


    function AddExtraWarningAttributeInCovid()
    {
        $added = 0;
        $data =  $this->sql_model->get_table_colums("questions", "id", " where list_id = 24");
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $question)
            {
                if(isset($question["id"]) && $question["id"]!= "" && $question["id"] > 0)
                {
                    $optionData =  $this->sql_model->get_table_colums("question_options", "id", " where question_id = ".$question["id"]." AND option_label='Warning'", true);

                    if(!isset($optionData["id"]))
                    {
                        $questionFields1 = array('question_id'=>$question["id"],  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Warning");

                        $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );

                        $extraOptionData =  $this->sql_model->get_table_colums("question_extra_option", "id", " where option_id = ".$optionID1." AND value='Warning'", true);

                        if(!isset($extraOptionData["id"]))
                        {
                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"Warning" );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $added++;
                        }
                    }

                }
            }
        }

        echo "Total options added: ".$added;

    }

    private function checkIfCatNotExists($name="", $categories = array())
    {
        $existsFlag = true;
        if($name!="" && is_array($categories) && count($categories) > 0)
        {
            foreach ($categories as $cat)
            {
                if(strtolower(trim($name)) == strtolower(trim($cat["name"])))
                {
                    $existsFlag = false;
                    break;
                }
            }
        }

        return $existsFlag;
    }

    function getQuestionCategory($name="" , $categories= array())
    {
        $categoryId = "";

        if($name!="" && count($categories) > 0)
        {
            foreach ($categories as $category)
            {
                if(strtolower(trim($category["name"])) ==  strtolower(trim($name)))
                {
                    $categoryId =  $category["id"];
                }
            }
        }

        return $categoryId;
    }
    function importUpdatedCovidChecklist()
    {

        $added= 0;
        $updated = 0;
        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/updated_covid19_checklist.xlsx';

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





        $typeID= "";
        $listID = "";
        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = 'COVID-19'", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = 'COVID-19'", true);

        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
            $this->sql_model->updateRecord("company_types", array("classification_flag"=>1), array("id"=>$typeID));
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"COVID-19" , "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"COVID-19"));

        }

        $checkListConfiguration = $this->sql_model->get_table_colums("checklist_configurations", "id", " where checklist_id = ".$listID."", true);

        if(!isset($checkListConfiguration["id"]))
        {
            $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0, "send_email_flag"=>0));
        }

        // $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));

        $categories = array();
        $categoriesListing = $worksheets;

        foreach ($categoriesListing as  $itemKey=>$item)
        {
            if($itemKey==0)
                continue;
            $name = customSanitize(trim($item[4]));
            $nameArb = customSanitize(trim($item[5]));
            if($this->checkIfCatNotExists($name, $categories))
            {
                $categories[] = array("name"=>$name , "nameArb"=>$nameArb);
            }


        }

       if(is_array($categories) && count($categories) >0 )
       {
           foreach ($categories as $category)
           {
               $catData = $this->sql_model->get_table_colums("classification_categories", "id", " where name = N'".$category["name"]."' and categoryID = ".$typeID."", true);
                if(isset($catData) &&  isset($catData["id"]) && $catData["id"]!="")
                {
                    $this->sql_model->updateRecord("classification_categories", array("name"=>$category["name"], "name_arabic"=>$category["nameArb"] ), array("id"=>$catData["id"]));

                }else{
                   $this->sql_model->insertRecord("classification_categories", array("name"=>$category["name"] , "name_arabic"=>$category["nameArb"],"categoryID"=>$typeID ));

                }
           }
       }

       $questionsCategories  = $this->sql_model->get_table_colums("classification_categories", "*", " where categoryID = ".$typeID."");



        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0)
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[3])!="" )
            {
                $violationCode = trim($sheet[0]);

                // $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);


                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $ViolationID = "";

                if(isset($vioData["id"]) && $vioData["id"]!="" && is_numeric($vioData["id"]) && $vioData["id"] > 0)
                {
                    $ViolationID = $vioData["id"];
                    $this->sql_model->updateRecord("violations", array("violation_name"=>customSanitize(trim($sheet[1])),"violation_name_arabic"=>customSanitize(trim($sheet[3])) , "first_amount"=>customSanitize(trim($sheet[2]))), array("id"=>$vioData["id"]));


                }else{
                    $ViolationID=  $this->sql_model->insertRecord("violations",array("violation_name"=>customSanitize(trim($sheet[1])), "violation_name_arabic"=>customSanitize(trim($sheet[3])), "violation_id"=>$violationCode, "violation_code"=>$violationCode, "first_amount"=>customSanitize(trim($sheet[2])), "second_amount"=>0, "third_amount"=>0, "fourth_amount"=>0 ) );


                }

                if(isset($ViolationID) && is_numeric($ViolationID) && $ViolationID > 0)
                {
                    //$questionArray = array('question_desc' => trim($sheet[4]), 'question_desc_en'=>trim($sheet[3]),   'list_id' => $listID);

                    //$questionID = $this->sql_model->insertRecord("questions", $questionArray);


                $questionData = $this->admin_model->getQuestionIdByViolationCode($violationCode);


                    //$questionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc_en = N'".trim($sheet[3])."' AND list_id=".$listID."" , true);

                    if(!isset($questionData["id"]))
                    {
                        $questionCatId = $this->getQuestionCategory(customSanitize(trim($sheet[4])), $questionsCategories);

                        $questionArray = array('question_desc' => htmlspecialchars(trim($sheet[3])), 'question_desc_en'=>htmlspecialchars(trim($sheet[1])),   'list_id' => $listID);

                        if(isset($questionCatId) && $questionCatId!="" && $questionCatId > 0)
                        {
                            $questionArray["classification_category_id"]= $questionCatId;
                        }
                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        $added++;
                        if(isset($questionID) && $questionID!="" && is_numeric($questionID))
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"تحذير");


                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                            $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$ViolationID);
                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"تحذير" );


                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );

                        }
                    }else{

                        $questionCatId = $this->getQuestionCategory(customSanitize(trim($sheet[4])), $questionsCategories);

                        $questionArr = array('question_desc' => htmlspecialchars(trim($sheet[3])), 'question_desc_en'=>htmlspecialchars(trim($sheet[1])) );
                        if($questionCatId!="" && $questionCatId > 0)
                        {
                            $questionArr["classification_category_id"] = $questionCatId;
                        }

                        $this->sql_model->updateRecord("questions", $questionArr, array("id"=>$questionData["id"]));

                        $updated++;

                    }




                }

            }
        }



        echo "Questions added: ".$added."<br> Updated: ".$updated;
    }


    function generateCovidScript()
    {
        $violations = $this->sql_model->get_table_colums("violations", "*", "WHERE violation_id >= 342 and violation_id <= 387 order by id asc");

        foreach ($violations as $violation)
        {
            echo "
            
                
             IF (NOT EXISTS(SELECT * FROM violations WHERE violation_id = ".$violation["violation_id"].") 
               ) 
            BEGIN 
                INSERT INTO violations(violation_name, violation_name_arabic, violation_id,violation_code, first_amount , second_amount, third_amount, fourth_amount) 
                VALUES(N'".$violation["violation_name"]."',  N'".$violation["violation_name_arabic"]."', ".$violation["violation_id"].", ".$violation["violation_id"].", ".$violation["first_amount"].", ".$violation["second_amount"]." , ".$violation["third_amount"].", ".$violation["fourth_amount"].") 
            END 
            ELSE 
            BEGIN 
                UPDATE violations 
                SET violation_name =N'".$violation["violation_name"]."',
                violation_name_arabic = N'".$violation["violation_name_arabic"]."',
                violation_id = ".$violation["violation_id"].",
                violation_code = ".$violation["violation_code"].",
                first_amount = ".$violation["first_amount"].",
                second_amount = ".$violation["second_amount"].",
                third_amount = ".$violation["third_amount"].",
                fourth_amount = ".$violation["fourth_amount"]."
                WHERE  violation_id = ".$violation["violation_id"]."
            END ; 
            
            "; }

    }

    function importCovidQuestions()
    {
        $questions = $this->sql_model->get_table_colums("questions", "*", "WHERE list_id = 24 order by id asc");

       foreach ($questions as $question)
       {
           echo "
            
                
             IF (NOT EXISTS(SELECT * FROM questions WHERE id = ".$question["id"]." AND list_id= ".$question["list_id"]." ) 
               ) 
            BEGIN 
                INSERT INTO questions(list_id, question_desc, classification_category_id,question_desc_en) 
                VALUES(".$question["list_id"].",  N'".$question["question_desc"]."', ".$question["classification_category_id"].", N'".$question["question_desc_en"]."') 
            END 
            ELSE 
            BEGIN 
                UPDATE questions 
                SET list_id =".$question["list_id"].",
                question_desc = N'".$question["question_desc"]."',
                classification_category_id = ".$question["classification_category_id"].",
                question_desc_en = N'".$question["question_desc_en"]."'
                WHERE  id = ".$question["id"]."
            END ; 
            
            ";
       }

    }

    function generateOptionScript()
    {
        $options = $this->admin_model->getOptionListByListId(24);

        foreach ($options as $option)
        {
            echo "
            
                
             IF (NOT EXISTS(SELECT * FROM question_options WHERE id = ".$option["id"]." AND question_id= ".$option["question_id"]." ) 
               ) 
            BEGIN 
                INSERT INTO question_options(question_id, option_label, option_type,is_required) 
                VALUES(".$option["question_id"].",  N'".$option["option_label"]."', N'".$option["option_type"]."', ".$option["is_required"].") 
            END 
            ELSE 
            BEGIN 
                UPDATE question_options 
                SET question_id =".$option["question_id"].",
                option_label = N'".$option["option_label"]."',
                option_type = N'".$option["option_type"]."',
                is_required = ".$option["is_required"]."
                WHERE  id = ".$option["id"]."
            END ; 
            
            ";
        }


    }


    function generateExtraOptionScript()
    {
        $extraOptions = $this->admin_model->getExtraOptionListByListId(24);

        foreach ($extraOptions as $extraOption)
        {
            $violationId = ($extraOption["violation_id"] > 0 )?$extraOption["violation_id"]:0;
            echo "
            
                
             IF (NOT EXISTS(SELECT * FROM question_extra_option  WHERE id = ".$extraOption["id"]." AND option_id= ".$extraOption["option_id"]." ) 
               ) 
            BEGIN 
                INSERT INTO question_extra_option(option_id, value, violation_id) 
                VALUES(".$extraOption["option_id"].",  N'".$extraOption["value"]."', ".$violationId.") 
            END 
            ELSE 
            BEGIN 
                UPDATE question_extra_option 
                SET option_id =".$extraOption["option_id"].",
                value = N'".$extraOption["value"]."',
                violation_id = ".$violationId."
               
                WHERE  id = ".$extraOption["id"]."
            END ; 
            
            ";
        }


    }


    function updateViolationList()
    {
        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');


        //$inputFileType = 'Excel2007';
        $inputFileName = './Import/ViolationList.xlsx';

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


        if(isset($worksheets) && count($worksheets) > 0)
        {
            $added = 0;
            $updated = 0;

            foreach ($worksheets as $key=>$sheet)
            {
                if($key==0)
                    continue;

                if( trim($sheet[0])!="" && trim($sheet[3])!="" && trim($sheet[4])!="" && trim($sheet[3])!="" )
                {
                    //$fields = array("violation_name"=> trim(customSanitize($sheet[3])) , "violation_name_arabic"=>trim(customSanitize($sheet[4])), "first_amount"=>trim($sheet[6]), "fourth_amount"=>trim($sheet[7]))  ;


                    $violationCode = trim($sheet[0]);

                    // $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);


                    $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_id = ".$violationCode."" , true);

                    $ViolationID = "";

                    if(isset($vioData["id"]) && $vioData["id"]!="" && is_numeric($vioData["id"]) && $vioData["id"] > 0)
                    {
                        $ViolationID = $vioData["id"];
                        $this->sql_model->updateRecord("violations", array("violation_name"=>customSanitize(trim($sheet[1])),"violation_name_arabic"=>customSanitize(trim($sheet[3])) , "first_amount"=>customSanitize(trim($sheet[2]))), array("id"=>$vioData["id"]));


                    }else{
                        $ViolationID=  $this->sql_model->insertRecord("violations",array("violation_name"=>customSanitize(trim($sheet[3])), "violation_name_arabic"=>customSanitize(trim($sheet[4])), "violation_id"=>$violationCode, "violation_code"=>$violationCode, "first_amount"=>customSanitize(trim($sheet[6])), "second_amount"=>0, "third_amount"=>0, "fourth_amount"=>0 ) );


                    }

                    if(isset($ViolationID) && is_numeric($ViolationID) && $ViolationID > 0)
                    {
                        //$questionArray = array('question_desc' => trim($sheet[4]), 'question_desc_en'=>trim($sheet[3]),   'list_id' => $listID);

                        //$questionID = $this->sql_model->insertRecord("questions", $questionArray);


                        $questionData = $this->admin_model->getQuestionIdByViolationCode($violationCode);


                        //$questionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc_en = N'".trim($sheet[3])."' AND list_id=".$listID."" , true);

                        if(!isset($questionData["id"]))
                        {
                            //$questionCatId = $this->getQuestionCategory(customSanitize(trim($sheet[4])), $questionsCategories);

                            $questionArray = array('question_desc' => htmlspecialchars(trim($sheet[3])), 'question_desc_en'=>htmlspecialchars(trim($sheet[4])),   'list_id' => 24 , "classification_category_id"=> 29);

                            if(isset($questionCatId) && $questionCatId!="" && $questionCatId > 0)
                            {
                                $questionArray["classification_category_id"]= $questionCatId;
                            }
                            $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                            $added++;
                            if(isset($questionID) && $questionID!="" && is_numeric($questionID))
                            {
                                $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                                $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                                $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"تحذير");


                                $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                                $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                                $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );

                                $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$ViolationID);
                                $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"تحذير" );


                                $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                                $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                                $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );

                            }
                        }else{

                            $questionCatId = 29;//$this->getQuestionCategory(customSanitize(trim($sheet[4])), $questionsCategories);

                            $questionArr = array('question_desc' => htmlspecialchars(trim($sheet[3])), 'question_desc_en'=>htmlspecialchars(trim($sheet[4])) );
                            if($questionCatId!="" && $questionCatId > 0)
                            {
                                $questionArr["classification_category_id"] = $questionCatId;
                            }

                            $this->sql_model->updateRecord("questions", $questionArr, array("id"=>$questionData["id"]));

                            $updated++;

                        }




                    }

                }
            }



            echo "Questions added: ".$added."<br> Updated: ".$updated;


        }


    }
	
	
	function importHHStandardChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/standard.xlsx';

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


		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'سياحي' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'سياحي'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"سياحي", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"سياحي"));

       }
	   
	  

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND  categoryID=".$typeID."", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]),'question_desc_en' => trim($sheet[2]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  = ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						 $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                            if($violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );

							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);

							}
							
							
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;
					}
					
					}

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

	
	
	//duplex


	function importHHDuplexChecklist()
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

		

		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","غرفة نوم ","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'كمالي' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'كمالي'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"كمالي", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"كمالي"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[2]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

					}

                      



                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

	
	function importHHFarmChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/Farmer.xlsx';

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

		

		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'مزارع' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'مزارع'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"مزارع", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"مزارع"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if(trim($violationTxt) == "رئيسي")
				{
					  $violationCode ="8125";
				}else if(trim($violationTxt) == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                     $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					 if(!isset( $QuestionData["id"]))
					 {
						 
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;
					 }

                       




                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }
	
	
	
	//checklist -1 tourism apartments
	
	function importTourismApartmentChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tourismApartments.xlsx';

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

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");

       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'شقق سياحة' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'شقق سياحة'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"شقق سياحة", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"شقق سياحة"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

					}

                      



                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }
	
	
	
	//checklist -2 luxury apartments
	
	function importLuxeryApartmentChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/luxuryApartments.xlsx';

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

		

		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","غرفة نوم ","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'شقق فخمة' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'شقق فخمة'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"شقق فخمة", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"شقق فخمة"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

					}

                      



                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }
	
	
	//checklist - 3 Tourism Villas
	
	function importTourismVillasChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tourismVillas.xlsx';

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

		

		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'فلل سياحة' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'فلل سياحة'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"فلل سياحة", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"فلل سياحة"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

					}

                      



                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }
	
	
	//checklist - 4 luxury villas
	
	function importLuxuryVillasChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/luxuryVillas.xlsx';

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

		

		

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","غرفة نوم ","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



       $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'فلل فخمة' ", true);
       $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'فلل فخمة'", true);

	  
       if(isset($companyTypesRecord["id"]))
       {
           $typeID=  $companyTypesRecord["id"];
       }else{
           $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"فلل فخمة", "group_id"=>1, "classification_flag"=>1));

       }
       if(isset($QuestionnaireList["id"]))
       {
           $listID=  $QuestionnaireList["id"];
       }else{
           $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"فلل فخمة"));

       }
	   
	 

        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



      /* if($typeID!="")
       {
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

           if(!isset($classificationACHotelRecord["id"]))
           {
              $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
           }
           $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
           if(!isset($classificationACHotelRecord["id"]))
           {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
           }
       }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
				 $violationTxt = trim($sheet[1]);
				 
                $violationCode ="8124";
				
				if($violationTxt == "رئيسي")
				{
					  $violationCode ="8125";
				}else if($violationTxt == "فرعي")
				{
					  $violationCode ="8126";
				}
				
                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
				
				/*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

					if(!isset($QuestionData["id"]))
					{
						
						  $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
							
							if(  $violationCode =="8124")
							{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
							}else{
								$extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
							}
                            

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

					}

                      



                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

    function importNewTDViolations()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/td_checklist.xlsx';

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



        $listID = 18;
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {


                $violationCode =trim($sheet[0]);
                $questionDesc_Eng =trim($sheet[3]);
                $questionDesc_Arb =trim($sheet[4]);
                $amount =trim($sheet[5]);



                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
                else{
                    $violationFieldArray = array("violation_name"=>$questionDesc_Eng, "violation_name_arabic"=>$questionDesc_Arb, "violation_id"=>$violationCode, "violation_code"=>$violationCode);
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }

                if($violationID !="")
                {
                    $questionArray = array('question_desc' =>  $questionDesc_Arb, 'question_desc_en' =>  $questionDesc_Eng, 'list_id' => $listID);


                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".$questionDesc_Arb."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }


                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }


    function importCryptoChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/VARA.xlsx';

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

        $typeID = 0;
        $listID = 0;
        $questionCount = 0;
        $inserted=0;


        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'VARA' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'VARA'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"VARA", "group_id"=>1, "classification_flag"=>0));

        }
            if(isset($QuestionnaireList["id"]))
            {
                $listID=  $QuestionnaireList["id"];
            }else{
                $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"VARA"));

            }








        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {

                $vmsViolationId =trim($sheet[0]);
                $violationCode =trim($sheet[1]);
                $questionDesc_Eng =preg_replace('/\s+/', ' ', trim($sheet[3]));
                $questionDesc_Arb = preg_replace('/\s+/', ' ', trim($sheet[4]));
                $comments = preg_replace('/\s+/', ' ', trim($sheet[9]));
                $amount =trim($sheet[6]);
                $maxAmount =trim($sheet[7]);

                $violationID  = "";

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
                else{
                    $violationFieldArray = array("violation_name"=>$questionDesc_Eng, "violation_name_arabic"=>$questionDesc_Arb, "violation_id"=>$vmsViolationId, "violation_code"=>$violationCode, "first_amount"=>$amount, "fourth_amount"=>$maxAmount, "notes"=>$comments);
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }

                if($violationID !="")
                {
                    $questionArray = array('question_desc' =>  $questionDesc_Arb, 'question_desc_en' =>  $questionDesc_Eng, 'list_id' => $listID);


                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc_en = N'".$questionDesc_Eng."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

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
                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }


    function importTimeshareChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/TimeShareViolation.xlsx';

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

        $typeID = 0;
        $listID = 0;
        $questionCount = 0;
        $inserted=0;


        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'Timeshare' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'Timeshare'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"Timeshare", "group_id"=>1, "classification_flag"=>0));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"Timeshare"));

        }








        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {

                $vmsViolationId =trim($sheet[0]);
                $violationCode =trim($sheet[1]);
                $questionDesc_Eng =preg_replace('/\s+/', ' ', trim($sheet[3]));
                $questionDesc_Arb = preg_replace('/\s+/', ' ', trim($sheet[4]));
                $comments = preg_replace('/\s+/', ' ', trim($sheet[9]));
                $amount =trim($sheet[6]);
                $maxAmount =trim($sheet[7]);

                $violationID  = "";

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }
                else{
                    $violationFieldArray = array("violation_name"=>$questionDesc_Eng, "violation_name_arabic"=>$questionDesc_Arb, "violation_id"=>$vmsViolationId, "violation_code"=>$violationCode, "first_amount"=>$amount, "fourth_amount"=>$maxAmount, "notes"=>$comments);
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }

                if($violationID !="")
                {
                    $questionArray = array('question_desc' =>  $questionDesc_Arb, 'question_desc_en' =>  $questionDesc_Eng, 'list_id' => $listID);


                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc_en = N'".$questionDesc_Eng."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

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
                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }



    //Classification - 1 tourism apartments

    function importClassificationApartmentChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tourismApartments.xlsx';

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

        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");

        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'شقق سياحة - قائمة تفتيش' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'شقق سياحة - قائمة تفتيش'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"شقق سياحة - قائمة تفتيش", "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"شقق سياحة - قائمة تفتيش"));

        }



        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



        /* if($typeID!="")
         {
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

             if(!isset($classificationACHotelRecord["id"]))
             {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
             }
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
             if(!isset($classificationACHotelRecord["id"]))
             {
                  $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
             }
         }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
                $violationTxt = trim($sheet[1]);

                $violationCode ="8124";

                if($violationTxt == "رئيسي")
                {
                    $violationCode ="8125";
                }else if($violationTxt == "فرعي")
                {
                    $violationCode ="8126";
                }

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }

                /*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);


                    if(!isset($QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );


                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }

                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );

                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );
                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }


    //checklist -2 luxury apartments

    function importClassifictaionLuxeryApartmentChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/luxuryApartments.xlsx';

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





        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","غرفة نوم ","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'شقق فخمة - قائمة تفتيش' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'شقق فخمة - قائمة تفتيش'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"شقق فخمة - قائمة تفتيش", "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"شقق فخمة - قائمة تفتيش"));

        }



        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



        /* if($typeID!="")
         {
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

             if(!isset($classificationACHotelRecord["id"]))
             {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
             }
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
             if(!isset($classificationACHotelRecord["id"]))
             {
                  $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
             }
         }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
                $violationTxt = trim($sheet[1]);

                $violationCode ="8124";

                if($violationTxt == "رئيسي")
                {
                    $violationCode ="8125";
                }else if($violationTxt == "فرعي")
                {
                    $violationCode ="8126";
                }

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }

                /*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");

                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );


                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }

                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );
                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );
                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;
    }

    function importClassificationTourismVillasChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/tourismVillas.xlsx';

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





        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'فلل سياحة - قائمة تفتيش' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'فلل سياحة - قائمة تفتيش'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"فلل سياحة - قائمة تفتيش", "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"فلل سياحة - قائمة تفتيش"));

        }



        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



        /* if($typeID!="")
         {
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

             if(!isset($classificationACHotelRecord["id"]))
             {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
             }
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
             if(!isset($classificationACHotelRecord["id"]))
             {
                  $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
             }
         }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
                $violationTxt = trim($sheet[1]);

                $violationCode ="8124";

                if($violationTxt == "رئيسي")
                {
                    $violationCode ="8125";
                }else if($violationTxt == "فرعي")
                {
                    $violationCode ="8126";
                }

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }

                /*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");


                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }

                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );
                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );

                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

    //checklist - 4 luxury villas

    function importClassificationLuxuryVillasChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/luxuryVillas.xlsx';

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





        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","غرفة نوم ","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'فلل فخمة - قائمة تفتيش' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'فلل فخمة - قائمة تفتيش'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"فلل فخمة - قائمة تفتيش", "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"فلل فخمة - قائمة تفتيش"));

        }



        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



        /* if($typeID!="")
         {
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

             if(!isset($classificationACHotelRecord["id"]))
             {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
             }
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
             if(!isset($classificationACHotelRecord["id"]))
             {
                  $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
             }
         }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
                $violationTxt = trim($sheet[1]);

                $violationCode ="8124";

                if($violationTxt == "رئيسي")
                {
                    $violationCode ="8125";
                }else if($violationTxt == "فرعي")
                {
                    $violationCode ="8126";
                }

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }

                /*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

                    if(!isset($QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );

                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }

                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );
                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );

                            $questionCount++;
                        }

                        $inserted++;

                    }





                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }

    function importClassificationHHFarmChecklist()
    {

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/Farmer.xlsx';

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





        $classificationCategories = array("الوحدة","حجرة المعيشة ","غرفة نوم","حمام ","حمام","مطبخ / مطبخ تحضيري","غرفة العامل المساعد","معايير فنيه","معايير استدامة");



        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'مزارع - قائمة تفتيش' ", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'مزارع - قائمة تفتيش'", true);


        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"مزارع - قائمة تفتيش", "group_id"=>1, "classification_flag"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"مزارع - قائمة تفتيش"));

        }



        foreach ($classificationCategories  as $classificationCategory)
        {
            $ClassifcationData = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name=N'".$classificationCategory."' AND categoryID = ".$typeID." ", true);
            if(!isset($ClassifcationData["id"]))
            {
                $this->sql_model->insertRecord("classification_categories", array("name"=>$classificationCategory, "name_arabic"=>$classificationCategory, "categoryID"=>$typeID));
            }


        }



        /* if($typeID!="")
         {
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id = 5", true);

             if(!isset($classificationACHotelRecord["id"]))
             {
                $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>5));
             }
             $classificationACHotelRecord = $this->sql_model->get_table_colums("category_activity_code", "id", " where category_id=".$typeID." AND activity_id =13", true);
             if(!isset($classificationACHotelRecord["id"]))
             {
                  $this->sql_model->insertRecord("category_activity_code",array("category_id"=>$typeID, "activity_id"=>13));
             }
         }*/

        $this->sql_model->insertRecord("checklist_configurations", array("checklist_id"=>$listID, "automatic_location_flag"=>0, "contact_detail_flag"=>0, "task_starting_loc_flag"=>0, "contact_edit_flag"=>0));
        $questionCount = 0;
        $inserted=0;


        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 )
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" )
            {
                 $violationTxt = trim($sheet[1]);


                $violationCode ="8124";

                if($violationTxt == "رئيسي")
                {
                    $violationCode ="8125";

                }else if($violationTxt == "فرعي")
                {
                    $violationCode ="8126";
                }

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code =  '".$violationCode."'" , true);


                $violationID= "";
                if(is_array($vioData) && count($vioData) >0)
                {
                    $violationID= $vioData["id"];
                }

                /*else{
                    $violationFieldArray = array("violation_name"=>trim($sheet[33]), "violation_name_arabic"=>trim($sheet[33]), "violation_id"=>trim($sheet[30]), "violation_code"=>trim($sheet[30]));
                    $violationID= $this->sql_model->insertRecord("violations", $violationFieldArray);
                }*/

                if($violationID !="")
                {
                    $questionArray = array('question_desc' => trim($sheet[2]), 'question_desc_en' => trim($sheet[3]), 'list_id' => $listID);
                    $ClassificationCategoriesRecord = $this->sql_model->get_table_colums("classification_categories", "id", " WHERE name = N'".trim($sheet[0])."'  AND  categoryID  =  ".$typeID."", true);
                    if(isset($ClassificationCategoriesRecord["id"]) && $ClassificationCategoriesRecord["id"] > 0)
                    {
                        $questionArray["classification_category_id"]= $ClassificationCategoriesRecord["id"];
                    }

                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[2])."'  AND  list_id = ".$listID."" , true);

                    if(!isset( $QuestionData["id"]))
                    {

                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");


                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );


                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );

                            if(  $violationCode =="8124")
                            {
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" );
                            }else{
                                $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$violationID);
                            }

                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );
                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );

                            $questionCount++;
                        }

                        $inserted++;
                    }






                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }


    function importHHClassificationCheckList()
    {


        require_once(APPPATH . 'libraries/PHPExcel.php');


        $cacheMethod = PHPExcel_CachedObjectStorageFactory:: cache_to_phpTemp;
        $cacheSettings = array( ' memoryCacheSize ' => '1024MB');
        PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);

        //$inputFileType = 'Excel2007';
        $inputFileName = './import/HolidayHomeOperatorChecklist.xlsx';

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



        $companyTypesRecord = $this->sql_model->get_table_colums("company_types", "id", " where type_name = N'بيوت العطلات - قائمة تفتيش'", true);
        $QuestionnaireList = $this->sql_model->get_table_colums("questionnaire_list", "id", " where list_title = N'بيوت العطلات - قائمة تفتيش'", true);

        $listID = "";
        $typeID ="";
        if(isset($companyTypesRecord["id"]))
        {
            $typeID=  $companyTypesRecord["id"];
        }else{
            $typeID = $this->sql_model->insertRecord("company_types", array("type_name"=>"بيوت العطلات - قائمة تفتيش", "group_id"=>1));

        }
        if(isset($QuestionnaireList["id"]))
        {
            $listID=  $QuestionnaireList["id"];
        }else{
            $listID = $this->sql_model->insertRecord("questionnaire_list", array("category_id"=>$typeID,"list_title"=>"بيوت العطلات - قائمة تفتيش"));

        }



        $questionCount = 0;
        $inserted = 0;
        foreach ($worksheets as $key=>$sheet)
        {
            if($key==0 || $key==1)
                continue;

            if(trim($sheet[0])!="" && trim($sheet[1])!="" && trim($sheet[2])!="" && trim($sheet[3])!="" )
            {

                $violationCode = trim($sheet[3]);

                $vioData = $this->sql_model->get_table_colums("violations", " id, violation_name, violation_name_arabic, violation_id , violation_code", " WHERE violation_code = ".$violationCode."" , true);

                if(is_array($vioData) && count($vioData) >0)
                {


                    $QuestionData = $this->sql_model->get_table_colums("questions", " id", " WHERE question_desc = N'".trim($sheet[1])."'  AND  list_id = ".$listID."" , true);


                    if(!isset( $QuestionData["id"]))
                    {
                        $questionArray = array('question_desc' => $sheet[1],  'question_desc_en' => $sheet[0], 'list_id' => $listID);


                        $questionID = $this->sql_model->insertRecord("questions", $questionArray);
                        if($questionID)
                        {
                            $questionFields1 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مستوفي");
                            $questionFields2 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"مخالف");
                            $questionFields3 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"Unmet");
                            $questionFields4 = array('question_id'=>$questionID,  'option_type'=>"radio", 'is_required'=>0, 'option_label'=>"N/A");

                            $optionID1 =  $this->sql_model->insertRecord("question_options",$questionFields1 );
                            $optionID2 =  $this->sql_model->insertRecord("question_options",$questionFields2 );
                            $optionID3 =  $this->sql_model->insertRecord("question_options",$questionFields3 );
                            $optionID4 =  $this->sql_model->insertRecord("question_options",$questionFields4 );


                            $extraOptionField1 = array("option_id"=>$optionID1, "value"=>"مستوفي" );
                            $extraOptionField2 = array("option_id"=>$optionID2, "value"=>"مخالف" , "violation_id"=>$vioData["id"]);
                            $extraOptionField3 = array("option_id"=>$optionID3, "value"=>"Unmet" );
                            $extraOptionField4 = array("option_id"=>$optionID4, "value"=>"N/A" );

                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField1 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField2 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField3 );
                            $this->sql_model->insertRecord("question_extra_option",$extraOptionField4 );
                            $questionCount++;
                        }

                        $inserted++;
                    }




                }

            }
        }

        echo $questionCount." Total inserted questions: ".$inserted;


    }









}

