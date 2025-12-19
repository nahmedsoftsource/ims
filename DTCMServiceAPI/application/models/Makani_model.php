<?php
class Makani_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}


	function getmakaniDetailsMakaniNumber($MakaniNumber)
    {
        $result = array();

        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
               <soapenv:Header/>
               <soapenv:Body>
                  <tem:GetMakaniDetails>
                     <!--Optional:-->
                     <tem:makanino>'.$MakaniNumber.'</tem:makanino>
                     <!--Optional:-->
                     <tem:remarks></tem:remarks>
                  </tem:GetMakaniDetails>
               </soapenv:Body>
            </soapenv:Envelope>';

        $data = $this->getMakaniDetailsByNumber($request);
        if(isset($data) && $data!="")
        {
            $makaniData = json_decode($data, true);
            if(isset($makaniData["MAKANI"]) && isset($makaniData["MAKANI_INFO"][0]) && is_array($makaniData["MAKANI_INFO"][0]) && count($makaniData["MAKANI_INFO"][0]) > 0)
            {
                $result =  $makaniData["MAKANI_INFO"][0];
            }
        }

        return $result;
    }


     private  function getMakaniDetailsByNumber($request_parameters)
    {


        $responseObj =  false;

        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . MAKANI_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

        );
        $soap_do = curl_init();
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,

            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            //CURLOPT_VERBOSE        => true,
            CURLOPT_URL => MAKANI_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);

        if($response && $response!="")
        {
            $soap = simplexml_load_string($response);
         $responseObj = $soap->children('s', true)->Body->children()->GetMakaniDetailsResponse->GetMakaniDetailsResult;

        }

          return $responseObj;

    }






}
?>