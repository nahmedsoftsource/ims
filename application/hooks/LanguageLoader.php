<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class LanguageLoader
{
    function initialize() {
        $ci =& get_instance();
        $ci->load->helper('language');
        $site_lang = $ci->session->userdata('site_lang');
        $language_file = $ci->session->userdata('current_controller');


        if ($site_lang) {
        $ci->lang->load($language_file ,$site_lang);
        $ci->lang->load('navigation' ,$site_lang);
        if($language_file=="dashboard")
        {
            $ci->lang->load('task' ,$site_lang);
        }
        } else {
            if ($language_file != "") {
                $ci->lang->load($language_file, 'english');
                $ci->lang->load('navigation', 'english');

                if($language_file=="dashboard")
                {
                    $ci->lang->load('task' ,'english');
                }

            }

        }
    }
}