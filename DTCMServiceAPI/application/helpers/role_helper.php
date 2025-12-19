<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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

if (!function_exists('validateUuid')) {
    function validateUuid($uuid="")
    {
        $regex = '/^[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}$/i';
        return preg_match($regex, $uuid);
    }
}


/*
if (!function_exists('customSanitize')) {
    function customSanitize($string="")
    {
        $remove[] = "'";
        $remove[] = '"';
        return str_replace( $remove, "", $string );

    }
}
*/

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


if (!function_exists('getViolationAmountIfExists')) {
    function getViolationAmountIfExists($data= array(), $violationCode="")
    {
     $violationAmount = 0;
     if($violationCode!="" && is_array($data) && count($data) > 0)
     {
        foreach ($data as $value)
        {
            if(isset($value["OffenceCode"]) && $value["OffenceCode"]!="" && $value["OffenceCode"]==$violationCode)
            {
                $violationAmount= (isset($value["OriginalAmount"]) && $value["OriginalAmount"]!="")?$value["OriginalAmount"]:0;
                break;
            }
        }
     }

     return $violationAmount;

    }
}

if (!function_exists('decryptByPrivateKey')) {
    function decryptByPrivateKey($query="")
    {
        $decrypted = "";
        openssl_private_decrypt(base64_decode($query), $out, PRIVATE_KEY);
        $decrypted =  $out;
        return $decrypted;
    }
}

