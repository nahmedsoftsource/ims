<?php
class Freelance_driver_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	
    function searchDriverByName($parameters = array())
    {
        $subq = "";
        if(isset($parameters["driverName"]) && $parameters["driverName"]!="")
        {
            $subq.= ($subq!="")? " AND (fd.fullName like N'%".$parameters["driverName"]."%' OR fd.fullName_Arabic  like N'%".$parameters["driverName"]."%')":"  (fd.fullName like '%".$parameters["driverName"]."%' OR fd.fullName_Arabic  like N'%".$parameters["driverName"]."%')";
        }

        if(isset($parameters["driverNumber"]) && $parameters["driverNumber"]!="")
        {
            $subq.= ($subq!="")?" AND (fd.emiratesID LIKE '%".$parameters["driverNumber"]."%' OR fd.drivingLicenseNo LIKE '%".$parameters["driverNumber"]."%' OR fd.passportNumber LIKE '%".$parameters["driverNumber"]."%')":"  (fd.emiratesID LIKE '%".$parameters["driverNumber"]."%' OR fd.drivingLicenseNo LIKE '%".$parameters["driverNumber"]."%' OR fd.passportNumber LIKE '%".$parameters["driverNumber"]."%')";
        }

        if($subq!="")
        {
            $subq = " Where ".$subq;
        }

         $sql = "SELECT 
            fd.fullName , fd.fullName_Arabic , fd.drivingLicenseNo , fd.emiratesID , fd.passportNumber ,  fd.contactNumber, fd.email, fd.countryCode
            FROM freelance_drivers fd ".$subq."";

        return $this->runQuery($sql);
    }
    

    function getDriverDetails($parameters= array())
    {
        $subq = "";
        $passportQuery = "";

        if(isset($parameters["emiratesID"]) && $parameters["emiratesID"]!="")
        {
            $subq.= ($subq!="")? " OR emiratesID = '".$parameters["emiratesID"]."'":"  emiratesID = '".$parameters["emiratesID"]."'";
        }

        if(isset($parameters["passportNumber"]) && $parameters["passportNumber"]!="")
        {
            $subq.= ($subq!="")? " OR passportNumber = '".$parameters["passportNumber"]."'":"  passportNumber = '".$parameters["passportNumber"]."'";

            if(isset($parameters["countryCode"]) && $parameters["countryCode"]!="")
            {
                $passportQuery= "  AND (countryCode = '".$parameters["countryCode"]."' )";

            }
        }

        if(isset($parameters["drivingLicenseNo"]) && $parameters["drivingLicenseNo"]!="")
        {
            $subq.= ($subq!="")? " OR drivingLicenseNo = '".$parameters["drivingLicenseNo"]."'":"  drivingLicenseNo = '".$parameters["drivingLicenseNo"]."'";
        }

        if($subq!="")
        {
            $subq= " WHERE (".$subq.") ".$passportQuery."";
        }

        $sql = "SELECT id FROM freelance_drivers ".$subq;

        return $this->runQuery($sql, true);
    }
    
    
    function searchIndividuals($parameters = array())
    {
       
        $subq = "";
        if(isset($parameters["driverName"]) && $parameters["driverName"]!="")
        {
            $subq.= ($subq!="")? " AND (fd.fullName like N'%".$parameters["driverName"]."%' OR fd.fullName_Arabic  like N'%".$parameters["driverName"]."%')":"  (fd.fullName like '%".$parameters["driverName"]."%' OR fd.fullName_Arabic  like N'%".$parameters["driverName"]."%')";
        }
        
        if(isset($parameters["driverNumber"]) && $parameters["driverNumber"]!="")
        {
            $subq.= ($subq!="")?" AND (fd.tourismCode LIKE '%".$parameters["driverNumber"]."%'  OR  fd.emiratesID LIKE '%".$parameters["driverNumber"]."%' OR fd.drivingLicenseNo LIKE '%".$parameters["driverNumber"]."%' OR fd.passportNumber LIKE '%".$parameters["driverNumber"]."%')":"  (fd.tourismCode LIKE '%".$parameters["driverNumber"]."%'  OR fd.emiratesID LIKE '%".$parameters["driverNumber"]."%' OR fd.drivingLicenseNo LIKE '%".$parameters["driverNumber"]."%' OR fd.passportNumber LIKE '%".$parameters["driverNumber"]."%')";
        }
        
        if($subq!="")
        {
            $subq = " Where ".$subq;
        }
        
         $sql = "SELECT
            fd.id, fd.fullName , fd.fullName_Arabic , fd.drivingLicenseNo , fd.emiratesID , fd.passportNumber ,  fd.contactNumber, fd.email,  fd.tourismCode, fd.countryCode
            FROM freelance_drivers fd ".$subq."";
        
        return $this->runQuery($sql);
    }
    
     

}
?>