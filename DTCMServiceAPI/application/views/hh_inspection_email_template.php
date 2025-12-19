

<?php
$imssite_url = "http://dev.einspection.net/";
$violationList = $expected_violations;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <!-- NAME: SOPHISTICATED -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTCM</title>

    <style type="text/css">

        @font-face {
            font-family: 'DroidArabicKufi';
            src: url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.eot');
            src: url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.eot?#iefix') format('embedded-opentype'),
            url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.woff2') format('woff2'),
            url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.woff') format('woff'),
            url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.ttf') format('truetype'),
            url('<?php echo $imssite_url?>css/fonts/DroidArabicKufi.svg#DroidArabicKufi') format('svg');
            font-weight: normal;
            font-style: normal;

        }

        body,#bodyTable,#bodyCell{
            font-family: tahoma,arial;
            height:100% !important;
            margin:0;
            padding:0;
            width:100% !important;
        }
        table{
            border-collapse:collapse;
        }
        img,a img{
            border:0;
            outline:none;
            text-decoration:none;
        }
        h1,h2,h3,h4,h5,h6{
            margin:0;
            padding:0;
        }
        p{
            margin:1em 0;
            padding:0;
        }
        a{
            word-wrap:break-word;
        }

        a, a:hover, a:visited{
            color:#F05A1A;
        }

        .ReadMsgBody{
            width:100%;
        }
        .ExternalClass{
            width:100%;
        }
        .ExternalClass,.ExternalClass p,.ExternalClass span,.ExternalClass font,.ExternalClass td,.ExternalClass div{
            line-height:100%;
        }
        table,td{
            mso-table-lspace:0pt;
            mso-table-rspace:0pt;
        }
        #outlook a{
            padding:0;
        }
        img{
            -ms-interpolation-mode:bicubic;
        }
        body,table,td,p,a,li,blockquote{
            -ms-text-size-adjust:100%;
            -webkit-text-size-adjust:100%;
        }
        #bodyCell{
            padding:20px;
        }
        .mcnImage{
            vertical-align:bottom;
        }
        .mcnTextContent img{
            height:auto !important;
        }
        a.mcnButton{
            display:block;
        }
        body,#bodyTable{
            background-color:#fff;
        }
        #bodyCell{
            border-top:0;
        }
        #templateContainer{
            border:0;
        }
        h1{
            color:#F9F8F7 !important;
            display:block;
            font-family:Helvetica;
            font-size:50px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:-2px;
            margin:0;
            text-align:left;
        }
        h2{
            color:#737475 !important;
            display:block;
            font-family:Helvetica;
            font-size:26px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        h3{
            color:#F05A1A !important;
            display:block;
            font-family:Helvetica;
            font-size:18px;
            font-style:normal;
            font-weight:bold;
            line-height:125% !important;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        h4{
            color:#808080 !important;
            display:block;
            font-family:Helvetica;
            font-size:16px;
            font-style:normal;
            font-weight:bold;
            line-height:125%;
            letter-spacing:normal;
            margin:0;
            text-align:left;
        }
        #templatePreheader{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .preheaderContainer .mcnTextContent,.preheaderContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:12px;
            line-height:125%;
            text-align:left;
        }
        .preheaderContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateHeader{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .headerContainer .mcnTextContent,.headerContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .headerContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateBody{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .bodyContainer .mcnTextContent,.bodyContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .bodyContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateColumns{
            background-color:#fff;
            border-top:0;
            border-bottom:1px solid #eee;
        }
        .leftColumnContainer .mcnTextContent,.leftColumnContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .leftColumnContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        .rightColumnContainer .mcnTextContent,.rightColumnContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:14px;
            line-height:150%;
            text-align:left;
        }
        .rightColumnContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        #templateFooter{
            background-color:#fff;
            border-top:0;
            border-bottom:0;
        }
        .footerContainer .mcnTextContent,.footerContainer .mcnTextContent p{
            color:#737475;
            font-family:Helvetica;
            font-size:12px;
            line-height:125%;
            text-align:left;
        }
        .footerContainer .mcnTextContent a{
            color:#F05A1A;
            font-weight:normal;
            text-decoration:underline;
        }
        @media only screen and (max-width: 480px){
            body,table,td,p,a,li,blockquote{
                -webkit-text-size-adjust:none !important;
            }

        }    @media only screen and (max-width: 480px){
            body{
                width:100% !important;
                min-width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[id=bodyCell]{
                padding:10px !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnTextContentContainer]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnBoxedTextContentContainer]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcpreview-image-uploader]{
                width:100% !important;
                display:none !important;
            }

        }    @media only screen and (max-width: 480px){
            img[class=mcnImage]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnImageGroupContentContainer]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnImageGroupContent]{
                padding:9px !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnImageGroupBlockInner]{
                padding-bottom:0 !important;
                padding-top:0 !important;
            }

        }    @media only screen and (max-width: 480px){
            tbody[class=mcnImageGroupBlockOuter]{
                padding-bottom:9px !important;
                padding-top:9px !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnCaptionTopContent],table[class=mcnCaptionBottomContent]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnCaptionLeftTextContentContainer],table[class=mcnCaptionRightTextContentContainer],table[class=mcnCaptionLeftImageContentContainer],table[class=mcnCaptionRightImageContentContainer],table[class=mcnImageCardLeftTextContentContainer],table[class=mcnImageCardRightTextContentContainer]{
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnImageCardLeftImageContent],td[class=mcnImageCardRightImageContent]{
                padding-right:18px !important;
                padding-left:18px !important;
                padding-bottom:0 !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnImageCardBottomImageContent]{
                padding-bottom:9px !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnImageCardTopImageContent]{
                padding-top:18px !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnCaptionLeftContentOuter] td[class=mcnTextContent],table[class=mcnCaptionRightContentOuter] td[class=mcnTextContent]{
                padding-top:9px !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnCaptionBlockInner] table[class=mcnCaptionTopContent]:last-child td[class=mcnTextContent]{
                padding-top:18px !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnBoxedTextContentColumn]{
                padding-left:18px !important;
                padding-right:18px !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=columnsContainer]{
                display:block !important;
                max-width:600px !important;
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=mcnTextContent]{
                padding-right:18px !important;
                padding-left:18px !important;
            }

        }    @media only screen and (max-width: 480px){
            table[id=templateContainer],table[id=templatePreheader],table[id=templateHeader],table[id=templateColumns],table[class=templateColumn],table[id=templateBody],table[id=templateFooter]{
                max-width:600px !important;
                width:100% !important;
            }

        }    @media only screen and (max-width: 480px){
            h1{
                font-size:24px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            h2{
                font-size:20px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            h3{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            h4{
                font-size:16px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[class=mcnBoxedTextContentContainer] td[class=mcnTextContent],td[class=mcnBoxedTextContentContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            table[id=templatePreheader]{
                display:block !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=preheaderContainer] td[class=mcnTextContent],td[class=preheaderContainer] td[class=mcnTextContent] p{
                font-size:14px !important;
                line-height:115% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=headerContainer] td[class=mcnTextContent],td[class=headerContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=bodyContainer] td[class=mcnTextContent],td[class=bodyContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=leftColumnContainer] td[class=mcnTextContent],td[class=leftColumnContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=rightColumnContainer] td[class=mcnTextContent],td[class=rightColumnContainer] td[class=mcnTextContent] p{
                font-size:18px !important;
                line-height:125% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=footerContainer] td[class=mcnTextContent],td[class=footerContainer] td[class=mcnTextContent] p{
                font-size:14px !important;
                line-height:115% !important;
            }

        }    @media only screen and (max-width: 480px){
            td[class=footerContainer] a[class=utilityLink]{
                display:block !important;
            }

        }
    </style>
</head>
<body leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" style="margin: 0;padding: 0;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #eee;height: 100% !important;width: 100% !important;">
<table align="left" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="bodyTable" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;margin: 0;padding: 0;background-color: #eee;height: 100% !important;width: 100% !important;">
    <tr>
        <td align="left" valign="top" id="bodyCell" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;margin: 0;padding: 10px;border-top: 0;height: 100% !important;width: 100% !important;">
            <!-- BEGIN TEMPLATE // -->
            <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;border: 0;">

                <tr>
                    <td align="center" valign="top" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                        <!-- BEGIN HEADER // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateHeader" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #fff;border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
                            <tr>
                                <td valign="top" class="headerContainer" style="padding-top: 9px;padding-bottom: 9px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;"><table border="0" cellpadding="0" cellspacing="0" width="100%" class="mcnTextBlock" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">
                                        <tbody class="mcnTextBlockOuter">
                                        <tr>
                                            <td valign="top" class="mcnTextBlockInner" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">

                                                <table align="left" border="0" cellpadding="0" cellspacing="0" width="600" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; ">
                                                    <tbody><tr>

                                                        <td width="50%" valign="top" class="mcnTextContent" style="padding-top: 9px;padding-right: 18px;padding-bottom: 9px;padding-left: 18px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #F05A1A;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align: left;">

                                                            <img src="<?php echo $imssite_url?>images/logo.png" width="140" alt="Dubai Tourism">
                                                        </td>
                                                        <td width="50%" valign="top" class="mcnTextContent" style="padding-top: 9px;padding-right: 18px;padding-bottom: 9px;padding-left: 18px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #F05A1A;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align: right;">

                                                            <img src="<?php echo $imssite_url?>images/dubai-logo.png" width="100" height="62" alt="Government of Dubai" />

                                                        </td>
                                                    </tr>
                                                    </tbody></table>

                                            </td>
                                        </tr>
                                        </tbody>
                                    </table></td>
                            </tr>
                        </table>
                        <!-- // END HEADER -->
                    </td>
                </tr>
                <tr>
                    <td align="center" valign="top" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                        <!-- BEGIN BODY // -->
                        <table border="0" cellpadding="0" cellspacing="0" width="600" id="templateBody" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;background-color: #fff;border-top: 0;border-bottom: 1px solid #eee;">
                            <!-- START TABLE -->
                            <tr>
                                <td>
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                        <tbody>
                                        <tr>

                                            <td valign="top" width="50%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed; ">

                                                <p style="font-style: normal;text-align: left; direction:ltr;"><?php echo (isset($emailDateTime) && $emailDateTime!="") ?date('h:i A', strtotime($emailDateTime)):date('h:i A', time());?> <span style="font-family: tahoma,arial;">: الوقت</span>
                                                    <br /><?php echo $taskID?> <span style="font-family: tahoma,arial;">: المرجع</span></p>

                                            </td>
                                            <td valign="top" width="50%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                <p style="font-style: normal;text-align: right; direction:ltr;"><?php echo (isset($emailDateTime) && $emailDateTime!="")?date('d/m/Y', strtotime($emailDateTime)):date('d/m/Y', time());?> <span style="font-family: tahoma,arial;">:التاريخ</span></p>

                                            </td>

                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <!-- END TABLE -->
                            <tr>
                                <td valign="top" class="bodyContainer">
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                        <tbody>


                                        <!-- START TABLE -->
                                        <tr>
                                            <td colspan="3">
                                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                    <tbody>
                                                    <tr>

                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;border-top:4px solid #fff;">

                                                            <p style="font-style: normal;text-align: right; direction:ltr;"><?php echo $company_data["license_info"]?></p>

                                                        </td>
                                                        <td valign="top" width="20%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; border-bottom:4px solid #fff;border-top:4px solid #fff;">

                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">رقم الرخصة</p>

                                                        </td>

                                                    </tr>
                                                    <tr>

                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;"><?php echo $company_data["company_name_arabic"]?></p>

                                                        </td>
                                                        <td valign="top" width="20%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">الاسم التجاري</p>

                                                        </td>
                                                    </tr>


                                                    </tbody>
                                                </table>
                                            </td>
                                            <!-- END TABLE -->
                                        </tr>

                                        <!-- TABLE 2-->
                                        <tr>
                                            <td colspan="3">
                                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                    <tbody>
                                                    <tr>
                                                        <td valign="top" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #fff;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; background-color:#0172bc;">

                                                            <p style="font-family: tahoma,arial;font-style: normal;color: #fff;text-align: right; direction:ltr;">ملاحظات التفتيش/المخالفات</p>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">

                                                            <?php
															
													
                                                            foreach ($expected_violations as $key=>$violation){
                                                                ?>
                                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:rtl;"><?php echo ($key)?>- <?php echo $violation["violation_name_arabic"]?> <?php if(isset($OriginalAmount[$violation['violation_id']])){ ?><strong>(<?php echo $OriginalAmount[$violation['violation_id']]; ?> AED)<?php } ?></strong></p>
                                                                <?php
                                                            }
                                                            ?>

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td valign="middle"class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:left;border-bottom:4px solid #fff;">

                                                           <?php
                                                           if($TotalAmount > 0)
                                                           {
                                                            ?><p style="font-family: tahoma,arial;font-style: normal;text-align: left; direction:rtl;">المجموع: <strong><?php echo $TotalAmount; ?> AED</strong></p><?php
                                                           }
                                                           ?>

                                                        </td>
                                                    </tr>

                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <!-- END TABLE 2-->

                                        <!-- External Notes Start-->
                                        <?php

                                        if(isset($externalNotes) && $externalNotes !="") {
                                            ?>
                                            <tr>
                                                <td colspan="3" >
                                                    <table align="center" border="0" cellpadding="0" cellspacing="0"
                                                           width="580" class="mcnTextContentContainer"
                                                           style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                        <tbody>
                                                        <tr>
                                                            <td valign="top" class="mcnTextContent"
                                                                style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #fff;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; background-color:#0172bc;">

                                                                <p style="font-family: 'DroidArabicKufi', tahoma,arial;font-style: normal;color: #fff;text-align: right; direction:ltr;"> ملاحظات اضافية</p>

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td valign="middle" class="mcnTextContent"
                                                                style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;background:#f8f8f8;font-size: 14px;line-height: 150%;text-align:right;border-bottom:4px solid #fff;">
                                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:rtl;"><?php echo $externalNotes ?></p>
                                                            </td>
                                                        </tr>


                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>

                                        <!-- External notes end-->

                                        <!-- START TABLE -->
                                        <tr>
                                            <td colspan="3">
                                                <table align="center" border="0" cellpadding="0" cellspacing="0" width="580" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                                                    <tbody>
                                                    <tr>

                                                        <td valign="top" width="33%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: tahoma,arial; font-size: 13px;"><span style="font-family: tahoma,arial; text-align: right; ">اسم المفتش:</span><br /><b> <?php echo $inspector_data["first_name"]?></b></p>

                                                        </td>
                                                        <td valign="top" width="33%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: tahoma,arial; font-size: 13px;"><span style="font-family: tahoma,arial; text-align: right; ">الوظيفة:</span><br /><b><?php echo $contact_provider_designation?></b></p>

                                                        </td>
                                                        <td valign="top" width="33%" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: tahoma,arial; font-size: 13px;"><span style="font-family: tahoma,arial; text-align: right; ">اسم المستلم:</span><br /><b> <?php echo $contact_provider_name; ?></b></p>

                                                        </td>

                                                    </tr>
                                                    
                                                     <?php 
                                                   if(isset($additional_notes) && $additional_notes!= "")
                                                   {
                                                       ?>
                                                        <tr>

                                                        
                                                        <td valign="top" width="" colspan="2" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: 'DroidArabicKufi', tahoma,arial; font-size: 13px;"><span style="font-family: 'DroidArabicKufi', tahoma,arial; text-align: right; "><?php echo $additional_notes;?> </span></p>

                                                        </td>
                                                        <td valign="top" width="" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #737475;line-height: 150%;text-align:right; border-bottom:1px dashed #ededed;">

                                                            <p style="font-style: normal;text-align: right; direction:rtl; font-family: 'DroidArabicKufi', tahoma,arial; font-size: 13px;"><span style="font-family: 'DroidArabicKufi', tahoma,arial; text-align: right; ">ملاحظات إضافية :</span><br><b></b></p>

                                                        </td>

                                                    </tr>
                                                    
                                                       <?php 
                                                   }
                                                   ?>
                                                   
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" valign="top" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #fff;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; background-color:#0172bc;">

                                                <p style="font-family: tahoma,arial;font-style: normal;color: #fff;text-align: right; direction:ltr;">معلومات إضافية</p>

                                            </td>
                                        </tr>
                                        <tr>

                                            <th valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">
                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">                                   المخالفات</p>
                                            </th>

                                            <th valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">
                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">                                   التاريخ</p>
                                            </th>
                                            <th valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">

                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">                                   رقم التصريح</p>

                                            </th>
                                        </tr>

                                        <?php
                                        foreach ($hh_unit_permits as $permit){

                                            if(trim($permit["violations"])!="")
                                            {
                                        ?>

                                        <tr>

                                            <td valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">
                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">                                   <?php echo $permit["violations"]?></p>
                                            </td>

                                            <td valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">
                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;">                                   <?php echo ($permit["completed_date"]!="")?date("d/m/Y h:i A", strtotime($permit["completed_date"])):""?></p>
                                            </td>
                                            <td valign="middle"class="mcnTextContent" width="25%" style="background:#f8f8f8;font-size: 14px;line-height: 150%;border-bottom:4px solid #fff; padding:0 10px;">

                                                <p style="font-family: tahoma,arial;font-style: normal;text-align: right; direction:ltr;"><?php echo $permit["permitID"]?></p>

                                            </td>
                                        </tr>
                                            <?php
                                            }
                                        }
                                        ?>


                                        <!-- END TABLE -->
                                        </tbody></table>

                                </td>
                            </tr>
                        </table>
                        <!-- // END BODY -->
                    </td>
                </tr>
                <td align="center" valign="top" style="mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;">
                    <!-- BEGIN FOOTER // -->
                    <table align="left" border="0" cellpadding="0" cellspacing="0" width="600" class="mcnTextContentContainer" style="border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%; background-color:#0172bc;">
                        <tbody>
                        <tr>
                            <td valign="top" class="mcnTextContent" style="padding-top: 0px;padding-right: 5px;padding-bottom: 0px;padding-left: 5px;mso-table-lspace: 0pt;mso-table-rspace: 0pt;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%;color: #fff;font-family: Helvetica;font-size: 14px;line-height: 150%;text-align:right; background-color:#0172bc; border-bottom:4px solid #fff; font-family: 'DroidArabicKufi', tahoma,arial;font-size: 11px;line-height: 125%;text-align: center;"">
                            <p><a href="https://paymentcenter.dtcm.gov.ae" target="_blank" style="color: #FFFFFF; text-decoration: none">https://paymentcenter.dtcm.gov.ae</a> لدفع المخالفات،يرجى الضغط على الرابط التالي</p>
                            <p>:لمزيد من المعلومات عن الملاحظات أعلاه يمكنكم مراجعة الدائرة خلال سبعة أيام عمل رسمي أو الاتصال على الأرقام المدونة أدناه
                            </p>
                            <p style="direction:rtl;">ص,ب: ٥٩٤ دبي, الإمارات العربية المتحدة - هاتف: ٥٥٥٥٥٩ ٦٠٠ ٩٧١+ فاكس: ١١٣١ ٢٨٢ ٤  ٩٧١+

                            </p>

                            <p style="direction:rtl;">البريد الإلكتروني: <a href="mailto:info@dubaitourism.ae"  target="_blank" style="color: #FFFFFF; text-decoration: none">info@dubaitourism.ae</a>
                            </p>

                            <p style="direction:rtl;">يجوز للمنشأة التظلم كتابيًا خلال خمسة عشر (15) يومًا من تاريخ الإخطار، على البريد الإلكتروني: <a href="mailto:grievances@dubaitourism.ae"  target="_blank" style="color: #FFFFFF; text-decoration: none">grievances@dubaitourism.ae</a></p>

                            </td>
                        </tr>
                        </tbody></table>
                    <!-- // END FOOTER -->
                </td>
                </tr>
            </table>
            <!-- // END TEMPLATE -->
        </td>
    </tr>
</table>
</body>
</html>


