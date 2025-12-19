<?php
class Permits_info_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    // sprint 18
    // get permits info with driver and vehicle
    function getPermitsInfo()
    {
        $result = array();
        $sql = "SELECT *, 
            CONVERT(varchar(11),ExpiryDate,103) AS 'ExpiryDate' , 
            CONVERT(varchar(11),StartDate,103) AS 'StartDate' , 
            CONVERT(varchar(11),EndDate,103) AS 'EndDate' ,
            CONVERT(varchar(11),IssuedDate,103) AS 'IssuedDate' 
            FROM permits_info";
        //$sql = "SELECT *  FROM permits_info WHERE ExpiryDate > DATE(DATE_ADD(NOW(), INTERVAL -7 DAY))";
        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $key=>$permit){
                $permitId = $permit['id'];
                $permit['permit_driver_info'] = $this->getPermitDriverInfo($permitId);
                $permit['permit_vehicle_info'] = $this->getPermitVehicleInfo($permitId);
                $result[] = $permit;
            }
        }
        return $result;
    }



    function getPermitDriverInfo($permitId)
    {
        $sql = "SELECT *, CONVERT(varchar(11),DrLicIssue,103)  AS 'DrLicIssue', 
          CONVERT(varchar(11),DrLicExpiry,103) AS 'DrLicExpiry' 
          FROM permit_driver_info WHERE PermitId = ".$permitId;
        return $this->runQuery($sql);
    }

    function getPermitVehicleInfo($permitId)
    {
        $sql = "SELECT *, CONVERT(varchar(11),LicIssue,103) AS 'LicIssue' , 
         CONVERT(varchar(11),LicExpiry,103) AS 'LicExpiry' ,
         CONVERT(varchar(11),PermitExpiry,103) AS 'PermitExpiry'  FROM permit_vehicle_info WHERE PermitId = ".$permitId;
        return $this->runQuery($sql);
    }

    /*
     * insert 1000 dummy record of permits
     */

    function insertPermits(){
        for($per = 1; $per <= 1000; $per++){
            $BusinessLicense = "LIC-".$per;
            $OrganizerName   = "DTCM-".$per;
            $PermitNumber    = "PNO-".$per;
            $date            = date('Y-m-d', time());
            $ExpiryDate = date('Y-m-d', strtotime('+2 years'));
            $CoordinatorName = "SOFT-".$per;
            $permitArray = array(
                "BusinessLicense"=>$BusinessLicense,
                "OrganizerName"=>$OrganizerName,
                "ExpiryDate"=>$ExpiryDate,
                "PermitNumber"=>$PermitNumber,
                "StartDate"=>$date,
                "EndDate"=>$ExpiryDate,
                "CoordinatorName"=>$CoordinatorName,
                "ContactNumber"=>'2342424325',
                "AppComment"=>'App comment',
                "IssuedDate"=>$date,
                "Error"=>'Error',
            );

            $permitId = $this->insertRecord('permits_info', $permitArray);
            for ($dr = 1; $dr <= 10; $dr++){
                $Driver = "Waheed-".$dr;
                $DrLicNo = "Waheed-".$dr.$permitId;
                $Ddate            = date('Y-m-d', time());
                $driverArray = array(
                    "Driver"=>$Driver,
                    "Nationality"=>"UAE",
                    "DrLicNo"=>$DrLicNo,
                    "DrLicIssue"=>$Ddate,
                    "DrLicExpiry"=>$ExpiryDate,
                    "DrComment"=>"Driver Comment",
                    "IsFirstAid"=>"yes",
                    "PermitId"=>$permitId
                );
                $this->insertRecord('permit_driver_info', $driverArray);
            }

            for ($vc = 1; $vc <= 10; $vc++){
                $TradeMarkname = "ANA-".$vc;
                $PlateNo = "UAE-D".$vc.$permitId;
                $ldate = date('Y-m-d', time());
                $vechleArray = array(
                    "TradeMarkname"=>$TradeMarkname,
                    "OwnerName"=>"DADA",
                    "PlateNo"=>$PlateNo,
                    "LicIssue"=>$ldate,
                    "LicExpiry"=>$ExpiryDate,
                    "BusLicExpiryDate"=>$ldate,
                    "VehComment"=>"vehcle Comment",
                    "ModelYear"=>"2017",
                    "PlaceofIssue"=>"UAE",
                    "VehicleType"=>"Type",
                    "PermitExpiry"=>$ExpiryDate,
                    "PermitId"=>$permitId
                );
                $this->insertRecord('permit_vehicle_info', $vechleArray);
            }
        }
    }


}
?>