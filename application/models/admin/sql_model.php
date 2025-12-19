<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sql_model extends CI_Model
{

	function  __construct()
    {
        parent::__construct();
    }

	/******************************.................General Functions.............................***********************/

    // insert function
/*
    function insertRecord($table, $colums)
    {
        $insertColumns = "";
        $insertValues = "";

        if(isset($colums) && is_array($colums) &&  count($colums) >0 && isset($table) && $table!="")
        {
            foreach ($colums as $key=>$value)
            {
                $value =  customSanitize($value);
                $key =  customSanitize($key);

                $insertColumns.=($insertColumns!="")?',"'.$key.'"':'"'.$key.'"';
                $insertValues.=($insertValues!="")?", N".$this->db->escape((String)$value)."":"N".$this->db->escape((String)$value)."";
            }

            if($insertValues!="" && $insertColumns!="")
            {
                $insertValues =  "(".$insertValues.")";
                $insertColumns = "(".$insertColumns.")";
            }

            if($insertColumns!="" && $insertColumns!="")
            {
                   $sql = ' INSERT INTO "'.$table.'"'.$insertColumns." VALUES ".$insertValues."";

			  
                if($this->db->query($sql)) return $this->db->insert_id();
                else return false;
            }else
            {
                return false;
            }

        }
        else
        {
            return false;
        }

    }*/
    
    function insertRecord($table, $columns, $isXml = false)
    {
        $insertColumns = "";
        $insertValues  = "";
        
        if (isset($columns) && is_array($columns) && count($columns) > 0 && isset($table) && $table != "") {
            foreach ($columns as $key => $value) {
                
                // Always sanitize column names
                $key = customSanitize($key);
                
                if ($isXml) {
                    // Clean XML but don't remove tags
                    $cleanValue = (string)$value;
                    
                    // Normalize dangerous chars (optional hardening)
                    $cleanValue = str_replace(["\r", "\n", "\t"], " ", $cleanValue); // normalize whitespace
                    $cleanValue = preg_replace('/[\x00-\x1F\x7F]/u', '', $cleanValue); // remove control chars
                } else {
                    // Normal string handling
                    $cleanValue = customSanitize($value);
                }
                
                // Escape safely for SQL Server NVARCHAR
                $escapedValue = "N" . $this->db->escape($cleanValue);
                
                $insertColumns .= ($insertColumns != "") ? ',"' . $key . '"' : '"' . $key . '"';
                $insertValues  .= ($insertValues != "") ? "," . $escapedValue : $escapedValue;
            }
            
            if ($insertValues != "" && $insertColumns != "") {
                $insertValues  = "(" . $insertValues . ")";
                $insertColumns = "(" . $insertColumns . ")";
            }
            
            if ($insertColumns != "" && $insertValues != "") {
                $sql = 'INSERT INTO "' . $table . '"' . $insertColumns . " VALUES " . $insertValues;
                
                if ($this->db->query($sql)) {
                    return $this->db->insert_id();
                } else {
                    return false;
                }
            } else {
                return false;
            }
            
        } else {
            return false;
        }
    }
    
    

    function insertBatchRecord($table, $columns, $colValues)
    {
        if($table!="" && is_array($columns) && count($columns) >0 && is_array($colValues) && count($colValues) >0)
        {
            $rowValues = "";
            $rowColumns = "";

            foreach ($columns as $columnName)
            {
                $rowColumns.=($rowColumns!="")?',"'.customSanitize($columnName).'"':'"'.customSanitize($columnName).'"';
            }
            foreach ($colValues as $row)
            {
                $insertColumns = "";
                $insertValues = "";


                foreach ($row as $key=>$value)
                {
                    $value =  customSanitize($value);
                    $insertValues.=($insertValues!="")?", N".$this->db->escape((String)$value)."":"N".$this->db->escape((String)$value)."";
                }

                $rowValues.=  "(".$insertValues."),";
                $insertValues = "";
            }

            if($rowValues!="")
                $rowValues =  substr($rowValues, 0, -1);

            if($rowColumns!="")
                $rowColumns =  " ( ".$rowColumns." )";

            if($rowColumns!="" && $rowValues!="")
            {
                $sql = ' INSERT INTO "'.$table.'"'.$rowColumns." VALUES ".$rowValues."";


                if($this->db->query($sql))
                    return true;
                else
                    return false;
            }else
            {
                return false;
            }

        }else{
            return false;
        }


    }

    // update function

    function updateRecord($table, $colums, $condition)
    {

        if($table!="" && is_array($colums) && count($colums) > 0 && is_array($condition) && count($condition) >0)
        {

            $updateColumns = "";
            $updateCondition = "";

            foreach ($colums as $key=>$value)
            {
                $value = customSanitize($value);
                $key = customSanitize($key);

                $updateColumns.=($updateColumns!="")?', "'.$key.'"'."=N".$this->db->escape((String)$value)."":' "'.$key.'"'."=N".$this->db->escape((String)$value)."";
            }

            foreach ($condition as $keyCond=>$valueCondion)
            {
                $updateCondition.=($updateCondition!="")?' AND "'.$keyCond.'"'."='".$valueCondion."'":' "'.$keyCond.'"'."='".$valueCondion."'";
            }

            if($updateColumns!="" && $updateCondition!="")
            {
                $sql = ' UPDATE "'.$table.'" SET '.$updateColumns.' WHERE '.$updateCondition;
                return $this->db->query($sql);
            }else
            {
                return false;
            }

        }else{
            return false;
        }

    }

    // delete function

    function deleteRecord($table, $condition)
    {
        if($table!="" && is_array($condition) && count($condition) >0)
        {
            if ($this->db->delete($table, $condition)) return true;
            else return false;
        }else
        {
            return false;
        }

    }

    function runQuery($sql, $flag = '')
    {
        if($sql!="")
        {
            $this->result = $this->db->query($sql);
            if ($flag) return $this->result->row_array();
            else return $this->result->result_array();
        }else
        {
            return false;
        }


    }

    // ..............................count record

    function countRecord($table, $id, $subq = '')
    {
        if($table!="" && $id!="")
        {
            $result = $this->runQuery("select   count($id) as 'record' from $table " . $subq, true);
            return $result['record'];
        }else
        {
            return false;
        }

    }

    function get_table_colums($table, $colums = "*", $where = "", $is_single = false)
    {
        if($table!="")
        {
             $sql = "SELECT " . $colums . " FROM " . $table ." ".$where . "";
         
          return $this->runQuery($sql, $is_single);
        }else
        {
            return false;
        }

    }

    function get_searched_companies($parameters)
    {
        $result  = array();

        $nameColm = (isset($parameters["site_lang"]) && $parameters["site_lang"] =="english")?"concat(company_name , ' (', license_info, ')')":" concat('(', license_info, ') ', company_name_arabic)";

        if($parameters["query"]!=""){

             $sql = "select  id , ".$nameColm."  as 'text'
               from companies where  license_info like '%".$parameters["query"]."%'  OR  contains  (company_name , '\"*".trim($parameters["query"])."*\"') or contains  (company_name_arabic , '\"*".trim($parameters["query"])."*\"') order by id  offset 0  rows fetch next 30 rows only";
            $data =  $this->runQuery($sql);

            if(is_array($data) && count($data) >0){
                $result = $data;
            }else{

                 $sql = "select id , ".$nameColm."  as 'text'
               from companies where  license_info like '%".$parameters["query"]."%'  OR company_name like N'".$parameters["query"]."%' or company_name_arabic like N'".$parameters["query"]."%' order by id  offset 0  rows fetch next 30 rows only";

                $result =  $this->runQuery($sql);

            }
        }else{
            $sql = "select id , ".$nameColm."  as 'text'  from companies  order by id  offset 0  rows fetch next 30 rows only";
            $result =  $this->runQuery($sql);
        }


        return $result;
    }

    function sendNotifications($deviceToken, $message, $badge_no)
    {
		
     /*   $this->load->library('apn');
        $this->apn->payloadMethod = 'enhance'; // включите этот метод для отладки
        $this->apn->connectToPush();
        $send_result =  $this->apn->sendMessage($deviceToken, $message, $badge_no);
        $this->apn->disconnectPush();
        return $send_result;*/
     return true;
		
    }

}

?>
