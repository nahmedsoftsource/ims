<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Migration_model extends Sql_model
{
    protected $db2;
    function __construct()
    {
        parent::__construct();

        $CI =   &get_instance();
        $this->db2 = $CI->load->database('db2', TRUE); //doolaly
    }

    function migrateData()
    {
        $sql = "SELECT * FROM tasks WHERE id > 10403";
        $data = $this->runQuery($sql);


        if(is_array($data) && count($data) > 0)
        {
          foreach ($data as $value)
          {
              $fieldArray = array('company_id'=>$value["company_id"], 'list_id'=>$value["list_id"],  'task_notes'=>$value["task_notes"], 'priority'=>$value["priority"], 'inspection_type_id'=>$value["inspection_type_id"], 'start_date_time'=>$value["start_date_time"], 'due_date'=>$value["due_date"], "inspection_type"=>$value["inspection_type"], "permit_ID"=>$value["permit_ID"], "establishment_violation_id"=>$value["establishment_violation_id"], "task_status"=>$value["task_status"], "started_time"=>$value["started_time"], "completed_date"=>$value["completed_date"], "unfinished_note"=>$value["unfinished_note"], "is_pool_task"=>$value["is_pool_task"], "poolID"=>$value["poolID"], "created_datetime"=>$value["created_datetime"]);
              $this->db2->insert("tasks", $fieldArray);
               $taskID =  $this->db2->insert_id();


              //get task inspections notes
              $inspectionNotesQuery  = "SELECT * FROM inspection_notes WHERE taskID =  ".$value["id"]."";
              $inspectionNotes = $this->runQuery($inspectionNotesQuery);



              if(is_array($inspectionNotes) && count($inspectionNotes) >0 )
              {
                  foreach ($inspectionNotes as $notes){
                      $notesArray  = array("taskID"=>$taskID, "inspectorID"=>$notes["inspectorID"], "taskNotes"=>$notes["taskNotes"], "taskDuration"=>$notes["taskDuration"], "onWayDuration"=>$notes["onWayDuration"], "startDateTime"=>$notes["startDateTime"], "completedDateTime"=>$notes["completedDateTime"]);
                      $this->db2->insert("inspection_notes", $notesArray);
                  }
              }

              //get task inspectors
              $taskInspectorsQuery  = "SELECT * FROM task_inspectors WHERE taskID = ".$value["id"]."";
              $taskInspectorData = $this->runQuery($taskInspectorsQuery);


              if(is_array($taskInspectorData) && count($taskInspectorData) >0 )
              {

                  foreach ($taskInspectorData as $inspector){
                      $inspectorArray   = array("taskID"=>$taskID, "inspectorID"=>$inspector["inspectorID"], "release_date"=>$inspector["release_date"], "grab_time"=>$inspector["grab_time"], "book_datetime"=>$inspector["book_datetime"]);
                       $this->db2->insert("task_inspectors", $inspectorArray);
                  }
              }

              //get task results
              $taskResultQuery  = "SELECT * FROM results WHERE task_id = ".$value["id"]."";
              $taskResultData = $this->runQuery($taskResultQuery);

              if(is_array($taskResultData) && count($taskResultData) >0 )
              {

                  foreach ($taskResultData as $result){
                      $resultArray    = array("task_id"=>$taskID, "inspector_id"=>$result["inspector_id"], "question_id"=>$result["question_id"], "option_id"=>$result["option_id"], "extra_option_id"=>$result["extra_option_id"], "violation_code"=>$result["violation_code"] , "notes"=>$result["notes"], "entry_datetime"=>$result["entry_datetime"], "td_amount"=>$result["td_amount"], "media_id"=>$result["media_id"]);
                       $this->db2->insert("results", $resultArray);
                      $resultID = $this->db2->insert_id();

                      //get task violation history
                      $violationHistoryQuery  = "SELECT * FROM violation_history WHERE result_id =  ".$result["id"]."";
                      $vhisotry = $this->runQuery($violationHistoryQuery, true);
                      if(is_array($vhisotry) && count($vhisotry) >0 )
                      {
                          $vhisotryArray    = array("company_id"=>$vhisotry["company_id"], "inspector_id"=>$vhisotry["inspector_id"], "violation_id"=>$vhisotry["violation_id"], "task_id"=>$taskID, "result_id"=>$resultID, "question_id"=>$vhisotry["question_id"], "violationPayStatusId"=>$vhisotry["violationPayStatusId"], "violationPayStatusName"=>$vhisotry["violationPayStatusName"], "violationPayStatusName_Arb"=>$vhisotry["violationPayStatusName_Arb"], "inspectionStatusID"=>$vhisotry["inspectionStatusID"], "inspectionStatusName"=>$vhisotry["inspectionStatusName"], "inspectionStatusName_Arb"=>$vhisotry["inspectionStatusName_Arb"], "remarks"=>$vhisotry["remarks"], "remarks_Arb"=>$vhisotry["remarks_Arb"], "appealStatusID"=>$vhisotry["appealStatusID"], "appealStatusName"=>$vhisotry["appealStatusName"], "appealStatusName_Arb"=>$vhisotry["appealStatusName_Arb"], "is_canceled"=>$vhisotry["is_canceled"], "entry_datetime"=>$vhisotry["entry_datetime"] );
                          $this->db2->insert("violation_history", $vhisotryArray);
                      }


                      //get user uploaded media

                      $userMediaQuery = "SELECT * FROM user_uploaded_media WHERE result_id = ".$result["id"]."";
                      $mediaData = $this->runQuery($userMediaQuery);

                      if(is_array($mediaData) && count($mediaData) >0)
                      {
                          foreach ($mediaData as $umedia){
                              $this->db2->insert("user_uploaded_media", array("result_id"=>$resultID, "media_id"=>$umedia["media_id"]));
                          }
                      }

                  }
              }


          }
          echo "Done";

        }else{
            echo "No record to migrate";
        }
        //$sql2 = "SELECT * FROM tasks WHERE id > 8928";
        //$data2 =  $this->db2->query($sql2)->result_array();

    }


    function migrateInspectorsLog()
    {
        //18366
        $sql = "SELECT * FROM inspector_log WHERE id > 18366";
        $data = $this->runQuery($sql);

        if(is_array($data) && count($data) > 0)
        {
            foreach ($data as $value)
            {
                $logArray = array("inspector_id"=>$value["inspector_id"], "time_start"=>$value["time_start"], "time_end"=>$value["time_end"], "latitude"=>$value["latitude"], "longitude"=>$value["longitude"], "reason"=>$value["reason"], "type"=>$value["type"], "entry_datetime"=>$value["entry_datetime"]);
                $this->db2->insert("inspector_log", $logArray);

            }
            echo "Done";
        }else{

            echo "No record found";
        }

    }

    function migratePushInspectionToVMS()
    {
        $sql = "SELECT * FROM push_ins_to_vms_log WHERE id = 78";
        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data) >0)
        {
            $log = array("request"=>$data["request"], "response"=>$data["response"], "type"=>$data["type"], "entry_datetime"=>$data["entry_datetime"]);
            $this->db2->insert("push_ins_to_vms_log", $log);
            echo "Done";
        }else{
            echo "No recod found";
        }
    }

    function migrateTourismMedia()
    {
        $sql = "SELECT * FROM tourism_media WHERE id > 271";
        $data = $this->runQuery($sql);


        if(is_array($data) && count($data) > 0)
        {
            foreach ($data as $value)
            {
                $logArray = array("media_path"=>$value["media_path"], "media_type"=>$value["media_type"], "entry_datetime"=>$value["entry_datetime"]);
                $this->db2->insert("tourism_media", $logArray);

            }
            echo "Done";
        }else{

            echo "No record found";
        }


    }

    ///inspector reports



}
?>