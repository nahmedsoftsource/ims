<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('is_granted')) {
    function is_granted($role="bsadmin")
    {
        $ci =& get_instance();

        //$user_roles = $ci->session->userdata('user_roles');
        $user_data = $ci->session->userdata('admin_profile');
        // $ci->load->model('admin_model');

        if (isset($user_data['role']) && $user_data['role'] == $role) {
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('getCategoryTitle')) {
    function getCategoryTitle($id, $data=array(), $site_lang="english")
    {
        $title = "";
        foreach ($data as $value)
        {
            if($value["id"]==$id)
            {
                if($site_lang=="english")
                {
                    $title= $value["name"];
                }else{
                    $title= $value["name_arabic"];
                }
            }
        }
        return $title;
    }
}

if (!function_exists('validateDate')) {
    function validateDate($date="")
    {
        if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date)) {
            return true;
        } else {
            return false;
        }
    }
}

if (!function_exists('validateDateTime')) {
    /**
     * Validates a date-time string in the format 'YYYY-MM-DD HH AM/PM'.
     *
     * @param string $dateTime The date-time string to validate.
     * @return bool True if valid, false otherwise.
     */
    function validateDateTime($dateTime) {
        // Expected format
        $format = 'Y-m-d h A';
        
        // Attempt to create a DateTime object
        $dateTimeObj = DateTime::createFromFormat($format, $dateTime);
        
        // Validate the object and ensure the formatted date matches the original input
        if ($dateTimeObj && $dateTimeObj->format($format) === $dateTime) {
            return true;
        }
        return false;
    }
}

if (!function_exists('customSanitize')) {
    function customSanitize($string="", $truncate_flag = false, $length=99)
    {
        if(!is_array($string))
        {
            $sanitizedString= "";
            $remove[] = "'";
            $remove[] = '"';
            if($truncate_flag)
            {
                $string= (strlen($string) >$length)?substr($string, 0, $length ):$string;
                $sanitizedString =  strip_tags(str_replace( $remove, "", $string ));
            }
            else{
                $sanitizedString =  strip_tags(str_replace( $remove, "", $string ));
            }

            return $sanitizedString;
        }else{
            return $string;
        }

    }
}


if (!function_exists('has_permisisons')) {
    function has_permisisons($permission)
    {
        $ci =& get_instance();
        
      
        //$user_roles = $ci->session->userdata('user_roles');
        $hos_permisisons = $ci->session->userdata('hos_permissions');
       
        // $ci->load->model('admin_model');
        
        if (isset($hos_permisisons) && is_array($hos_permisisons) && count($hos_permisisons) > 0) {
           $retrnValue = false;
            foreach ($hos_permisisons as $key)
            {
                if($key["permission_key"] == $permission)
                {
                    $retrnValue =   true;
                    
                }
            }
            return $retrnValue;
          
        } else {
            return false;
        }
    }
}


if (!function_exists('validateName')) {
    /**
     * Validates a name string to ensure it contains only alphanumeric characters, spaces, hyphens, and Arabic characters.
     *
     * @param string $name The name to validate.
     * @return bool True if the name is valid, false otherwise.
     */
    function validateName($name) {
        // Regex pattern to match alphanumeric characters, spaces, hyphens, and Arabic characters
        return preg_match('/^[a-zA-Z0-9\s\-ء-ي]+$/u', $name) === 1;
    }
}


if (!function_exists('get_sla_hours')) {
    function get_sla_hours($ini_str,$end_str)
    {
        $returnSla = "0";
        //config
        $ini_time = [8,0]; //hr, min
        $end_time = [17,0]; //hr, min
        
         $sDate = date("Y-m-d", strtotime($ini_str));
        $startData = $sDate." 08:00:00";
        $startData1 = date("Y-m-d H:i:s", strtotime($startData));
        $startData2 = date("Y-m-d H:i:s", strtotime($sDate." 17:00:00"));
        
        $sDate = date("Y-m-d", strtotime($end_str));
        $endData = $sDate." 08:00:00";
        $endData1 = date("Y-m-d H:i:s", strtotime($endData));
        $endData2 = date("Y-m-d H:i:s", strtotime($sDate." 17:00:00"));
        
        
        /*     $endDate = date("Y-m-d", strtotime($end_str));
         $endDate = $endDate." 17:00:00";
         $endDate = date("Y-m-d H:i:s", strtotime($endDate));*/
        
        
        if(strtotime($ini_str) <  strtotime($startData1))
        {
            $ini_str = $startData1;
        }else if(strtotime($ini_str) > strtotime($startData2) )
        {
            $ini_str = $startData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        if(strtotime($end_str) <  strtotime($endData1))
        {
            $end_str = $endData1;
        }else if(strtotime($end_str) > strtotime($endData2) )
        {
            $end_str = $endData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        
        
        
        //date objects
        $ini = date_create($ini_str);
        
        
        
        $ini_wk = date_time_set(date_create($ini_str),$ini_time[0],$ini_time[1]);
        
        $end = date_create($end_str);
        
        $end_wk = date_time_set(date_create($end_str),$end_time[0],$end_time[1]);
        
        
        
        //days
        $workdays_arr = get_all_workdays($ini,$end);
        
        
        $workdays_count = count($workdays_arr);
        
        $workday_seconds = (($end_time[0] * 60 + $end_time[1]) - ($ini_time[0] * 60 + $ini_time[1])) * 60;
        
        
        //get time difference
        $ini_seconds = 0;
        $end_seconds = 0;
        
        if(in_array($ini->format('Y-m-d'),$workdays_arr)) {
            $ini_seconds = $ini->format('U') - $ini_wk->format('U');
            
        }
        
        if(in_array($end->format('Y-m-d'),$workdays_arr)){
            $end_seconds = $end_wk->format('U') - $end->format('U');
            
        }
        
        
        
        $seconds_dif = $ini_seconds > 0 ? $ini_seconds : 0;
        
        
        if($end_seconds > 0) {
            $seconds_dif += $end_seconds;
        }
        //final calculations
        $working_seconds = ($workdays_count * $workday_seconds) - $seconds_dif;
        
        if($working_seconds > 0)
        {
           
             $returnSla = convert_sla_time(($working_seconds / 60));
           
             
        }else{
            $returnSla =   "0 hour(s) and 0 minute(s).";
        }
        //  $ini_str.' - '.$end_str.'; Working Hours:'.($working_seconds / 3600).b();
        return $returnSla; //return hrs
        
    }
}


if (!function_exists('get_all_workdays')) {
    function get_all_workdays($ini,$end)
    {
        //config
        $skipdays = [6,0]; //saturday:6; sunday:0
        $skipdates = []; //eg: ['2016-10-10'];
        //vars
        $current = clone $ini;
        $current_disp = $current->format('Y-m-d');
        $end_disp = $end->format('Y-m-d');
        $days_arr = [];
        //days range
        while($current_disp <= $end_disp){
            if(!in_array($current->format('w'),$skipdays) && !in_array($current_disp,$skipdates)){
                $days_arr[] = $current_disp;
            }
            $current->add(new DateInterval('P1D')); //adds one day
            $current_disp = $current->format('Y-m-d');
        }
        return $days_arr;
    }
}

if (!function_exists('convert_sla_time')) {
    function convert_sla_time($time)
    {
        
        $num = $time;
        $hours = ($num / 60);
         $rhours = floor($hours);
       
        $minutes = ($hours - $rhours) * 60;
        $rminutes = round($minutes);
        return  $rhours ." hour(s) and " . $rminutes . " minute(s).";
    }
}



// application/helpers/config_helper.php



