<!doctype html>
<html lang="en">
    <?php
        use App\Models\SiteSetting;
        use App\Models\Socailmedia;

        $siteSetting = SiteSetting::limit(1)->orderBy('id','DESC')->first();
        $socailmedia = Socailmedia::limit(1)->orderBy('id','DESC')->first();
    ?>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>{{$siteSetting->site_name}}-Email</title>
    </head>
    <body style="margin:0px !important;">
        <table align="center" bgcolor="#eff2f7" border="0" cellpadding="0" cellspacing="0" height="100%"
        style="border-collapse:collapse" width="100%">
            <tbody>
                <tr>
                    <td align="center" height="20" valign="top"></td>
                </tr>
                <tr>
                    <td align="center" valign="top" width="600">
                        <table align="center" border="0" cellpadding="0" cellspacing="0"
                            style="max-width:600px;border-collapse:collapse;border:1px solid #f0f1f6">
                            <tbody>
                                <tr>
                                    <td align="center" bgcolor="#FFFFFF" style="max-width:600px" valign="top" width="600">
                                        <table align="center" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td align="center" bgcolor="#f7f8fa" valign="top">
                                                        <table align="center" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse:collapse" width="95%">
                                                            <tbody>
                                                                <tr>
                                                                    <td height="18" valign="top"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td valign="top">
                                                                        <table align="left" border="0" cellpadding="0" cellspacing="0" style="border-collapse:collapse" width="105">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td height="29">
                                                                                        <a href="https://www.vidhvaa.com" style="color:#0e82a9;text-decoration:none" target="_blank" data-saferedirecturl="www.vidhvaa.com">
                                                                                            <img alt="vidhvaa.com" src="https://www.vidhvaa.in/mail_images/vidhvaamad_smal.png" style="font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#006ab9" width="110" border="0" class="CToWUd">
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                        <!--<table align="right" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td width="3"></td>
                                                                                    <td align="right" valign="top" height="29">
                                                                                        <a href="https://www.vidhvaa.com"
                                                                                            target="_blank"
                                                                                            data-saferedirecturl="www.vidhvaa.com"><img
                                                                                                alt=""
                                                                                                src="https://ci4.googleusercontent.com/proxy/230MYDT_u_vRUkwrJ0l-O2cV6d8VfROhj6VYlKNiac19WYiAYwk2cdbZjzTZN0ZBTWgieGUBhe1La7u53MlDdz5I5mqEaMtG-wzxUeTPLWUCj2usFxP6oJbfDrEk-tP2bUaQcMln22P2Y9wP3-6wd0QPtw=s0-d-e1-ft#https://p.naukimg.com/jphoto/s165e73c5c78767777ed69da6e1e65ea2e8a516c528f9230a4f80b001456b117e11"
                                                                                                style="border-radius:50%"
                                                                                                class="CToWUd"></a>
                                                                                    </td>
                                                                                    <td width="7"></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>-->
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td height="15" valign="top"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="center" valign="top">
                                                        <table align="center" border="0" cellpadding="0" cellspacing="0"
                                                            style="border-collapse:collapse" width="92%">
                                                            <tbody>
                                                                <tr>
                                                                    <td height="30"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td align="center" valign="top">
                                                                        <table align="center" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td align="center"
                                                                                        style="font-family:'Roboto',Arial;font-size:20px;text-align:center;color:#333333;font-weight:bold;line-height:23px"
                                                                                        valign="top" width="370">
                                                                                        Welcome {{ strtoupper($siteSetting->site_name) }}
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <tr><td height="20"></td></tr>

                                                                <tr><td height="10" style="border-bottom:1px solid #eeeeee"></td></tr>
                                                                <tr><td height="10"></td></tr>
                                                                <tr><td height="10"></td></tr>
                                                                <tr>
                                                                    <td align="center" bgcolor="#f1f5fe" valign="top">
                                                                        <table align="center" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse"
                                                                            width="95%">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td height="15"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="center" valign="top">
                                                                                        <table align="center" border="0"
                                                                                            cellpadding="0" cellspacing="0"
                                                                                            style="border-collapse:collapse"
                                                                                            width="98%">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td align="left" style="font-family:'Roboto',Arial;font-size:13px;color:#666666;line-height:15px;max-width:63%">
                                                                                                        Your registration Number
                                                                                                        is
                                                                                                    </td>
                                                                                                    <td align="left" style="font-family:'Roboto',Arial;font-size:14px;color:#429ffc;text-align:left;font-weight:bold;width:46px">
                                                                                                        <a href="www.vidhvaa.com" style="text-decoration:none;color:#429ffc"
                                                                                                            target="_blank" data-saferedirecturl="www.vidhvaa.com">
                                                                                                            {{$registerNo}}
                                                                                                        </a>
                                                                                                    </td>
                                                                                                    <td width="20"></td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="16"></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td height="18"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td valign="top" align="left"><a href="www.vidhvaa.com"
                                                                            style="text-decoration:none" target="_blank"
                                                                            data-saferedirecturl="www.vidhvaa.com">
                                                                            <table width="100%" border="0" align="left"
                                                                                cellpadding="0" cellspacing="0"
                                                                                style="border-collapse:collapse">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top" align="left">
                                                                                            <table width="100%" border="0"
                                                                                                align="left" cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                style="border-collapse:collapse">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td align="left"
                                                                                                            valign="top"
                                                                                                            style="font-family:'Roboto',Arial;font-size:15px;text-align:left;font-weight:500;color:#4a90e2;line-height:20px">
                                                                                                            <a href="www.vidhvaa.com"
                                                                                                                style="text-decoration:none;color:#4a90e2"
                                                                                                                target="_blank"
                                                                                                                data-saferedirecturl="www.vidhvaa.com">
                                                                                                                Hello {{$userName}}
                                                                                                                <br>
                                                                                                                <span
                                                                                                                    style="font-family:'Roboto',Arial;font-size:13px;font-weight:normal;text-align:left;color:#666666;line-height:22px">
                                                                                                                    Thankyou
                                                                                                                    for your
                                                                                                                    subscription,
                                                                                                                    you have
                                                                                                                    successfully
                                                                                                                    subscribed
                                                                                                                    to
                                                                                                                    {{$examName}}
                                                                                                                </span></a>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td height="4"></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td height="10"></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td valign="top" align="left">
                                                                                            <table width="100%" border="0"
                                                                                                align="left" cellpadding="0"
                                                                                                cellspacing="0"
                                                                                                style="border-collapse:collapse">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td width="10"
                                                                                                            align="center"><img
                                                                                                                src="https://www.vidhvaa.in/mail_images/package.png"
                                                                                                                alt=""
                                                                                                                width="11"
                                                                                                                border="0"
                                                                                                                class="CToWUd">
                                                                                                        </td>
                                                                                                        <td width="7"></td>
                                                                                                        <td align="left"
                                                                                                            style="font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px">
                                                                                                            package Name: {{$examPackage}}</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td colspan="3"
                                                                                                            height="5"></td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            align="center"><img
                                                                                                                src="https://www.vidhvaa.in/mail_images/expiry.png"
                                                                                                                alt=""
                                                                                                                width="10"
                                                                                                                border="0"
                                                                                                                class="CToWUd">
                                                                                                        </td>
                                                                                                        <td width="7"></td>
                                                                                                        <td align="left"
                                                                                                            style="font-family:'Roboto',Arial;font-size:13px;text-align:left;color:#666666;line-height:15px">
                                                                                                            Expiry date:{{$examDate}}</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td colspan="3"
                                                                                                            height="5"></td>
                                                                                                    </tr>

                                                                                                </tbody>
                                                                                            </table>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td height="10"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td align="center" bgcolor="#f1f5fe" valign="top">
                                                                        <table align="center" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse"
                                                                            width="93%">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td height="14"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="left"
                                                                                        style="font-family:'Roboto',Arial;font-size:13px;color:#666666;text-align:left;line-height:18px">
                                                                                        Thankyou, you have subscribed our<span
                                                                                            style="font-weight:bold"> Online
                                                                                            live Exam Package</span>. Please
                                                                                        check your exam date available in app
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="10"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="right"
                                                                                        style="font-family:'Roboto',Arial;font-size:14px;color:#4a90e2;text-align:right;font-weight:bold">
                                                                                        <a href="www.vidhvaa.com"
                                                                                            style="text-decoration:none;color:#4a90e2"
                                                                                            target="_blank"
                                                                                            data-saferedirecturl="www.vidhvaa.com">
                                                                                            View package
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="15"></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td height="18"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td align="center" valign="top">
                                                                        <table align="center" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse"
                                                                            width="95%">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td height="30"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="center" valign="top">
                                                                                        <table align="center" border="0"
                                                                                            cellpadding="0" cellspacing="0"
                                                                                            style="border-collapse:collapse">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td align="center"
                                                                                                        bgcolor="#429FFC"
                                                                                                        height="40" width="270">
                                                                                                        <a href="www.vidhvaa.com"
                                                                                                            style="font-family:'Roboto',Arial;font-weight:bold;font-size:14px;color:#ffffff!important;text-decoration:none!important;display:block;line-height:40px;text-transform:uppercase"
                                                                                                            target="_blank"
                                                                                                            data-saferedirecturl="www.vidhvaa.com">
                                                                                                            VIEW ALL TNPSC
                                                                                                            PACKAGES
                                                                                                        </a>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="18"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="center"
                                                                                        style="font-family:'Roboto',Arial;text-align:center;font-size:12px;color:#999999;line-height:18px"
                                                                                        valign="top">
                                                                                        Looking for different kind of Courses?
                                                                                        <br><span
                                                                                            style="color:#4a90e2;font-weight:bold"><a
                                                                                                href="www.vidhvaa.com"
                                                                                                style="color:#4a90e2;text-decoration:none"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="www.vidhvaa.com">Click
                                                                                                Here
                                                                                            </a></span>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td height="30"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td valign="top" bgcolor="#EFF6FF" align="center"><a
                                                                            href="www.vidhvaa.com"
                                                                            style="text-decoration:none;display:block"
                                                                            target="_blank"
                                                                            data-saferedirecturl="https://www.google.com/url?q=https://r5rx5.app.goo.gl/nEZb&amp;source=gmail&amp;ust=1626854561089000&amp;usg=AFQjCNFtm1oxWshT4JqLbCbRVVNtVIbnvw">
                                                                            <table style="border-collapse:collapse" width="92%"
                                                                                cellspacing="0" cellpadding="0" border="0"
                                                                                align="center">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top" height="14"></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td style="font-family:'Roboto',Arial,Helvetica,sans-serif;font-size:17px;line-height:21px;text-align:left;color:#272c3e;font-weight:500;line-height:22px"
                                                                                            valign="top" align="left">Get
                                                                                            real-time updates and practice with
                                                                                            our Vidhvaa app</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td valign="top" height="5"></td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td align="left">
                                                                                            <table width="55%" cellspacing="0"
                                                                                                cellpadding="0" border="0"
                                                                                                align="left">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td align="left">
                                                                                                            <table
                                                                                                                style="border-collapse:collapse"
                                                                                                                width="100%"
                                                                                                                cellspacing="0"
                                                                                                                cellpadding="0"
                                                                                                                border="0"
                                                                                                                align="left">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        <td height="20"
                                                                                                                            align="left">
                                                                                                                            <table
                                                                                                                                style="border-collapse:collapse"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                border="0"
                                                                                                                                align="left">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td style="font-family:'Roboto',Arial,Helvetica,sans-serif;font-size:12px;text-align:left;color:#272c3e;vertical-align:middle"
                                                                                                                                            align="left">
                                                                                                                                            Available
                                                                                                                                            on
                                                                                                                                        </td>
                                                                                                                                        <td
                                                                                                                                            width="10">
                                                                                                                                        </td>
                                                                                                                                        <td
                                                                                                                                            width="20">
                                                                                                                                            <a href="www.vidhvaa.com"
                                                                                                                                                target="_blank"
                                                                                                                                                data-saferedirecturl="www.vidhvaa.com"><img
                                                                                                                                                    src="https://www.vidhvaa.in/mail_images/playstore.png"
                                                                                                                                                    alt="Google Play"
                                                                                                                                                    style="text-decoration:none;color:#429ffc"
                                                                                                                                                    width="13"
                                                                                                                                                    border="0"
                                                                                                                                                    align="absmiddle"
                                                                                                                                                    class="CToWUd"></a>
                                                                                                                                        </td>
                                                                                                                                        <td><a href="www.vidhvaa.com"
                                                                                                                                                target="_blank"
                                                                                                                                                data-saferedirecturl="www.vidhvaa.com"><img
                                                                                                                                                    src="https://www.vidhvaa.in/mail_images/apple.png"
                                                                                                                                                    alt="App Store"
                                                                                                                                                    style="text-decoration:none;color:#429ffc"
                                                                                                                                                    width="13"
                                                                                                                                                    border="0"
                                                                                                                                                    align="absmiddle"
                                                                                                                                                    class="CToWUd"></a>
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            height="38">
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            align="left">
                                                                                                                            <table
                                                                                                                                style="border-collapse:collapse;border-radius:4px"
                                                                                                                                width="100"
                                                                                                                                cellspacing="0"
                                                                                                                                cellpadding="0"
                                                                                                                                bgcolor="#ff8800"
                                                                                                                                align="left">
                                                                                                                                <tbody>
                                                                                                                                    <tr>
                                                                                                                                        <td
                                                                                                                                            width="2">
                                                                                                                                        </td>
                                                                                                                                        <td height="30"
                                                                                                                                            align="center">
                                                                                                                                            <a href="www.vidhvaa.com"
                                                                                                                                                style="font-family:'Roboto',Arial,Helvetica,sans-serif;text-decoration:none;font-size:12px;display:block;text-align:center;color:#ffffff;font-weight:500;line-height:30px"
                                                                                                                                                target="_blank"
                                                                                                                                                data-saferedirecturl="https://www.google.com/url?q=https://r5rx5.app.goo.gl/nEZb&amp;source=gmail&amp;ust=1626854561089000&amp;usg=AFQjCNFtm1oxWshT4JqLbCbRVVNtVIbnvw">GET
                                                                                                                                                APP</a>
                                                                                                                                        </td>
                                                                                                                                        <td
                                                                                                                                            width="2">
                                                                                                                                        </td>
                                                                                                                                    </tr>
                                                                                                                                </tbody>
                                                                                                                            </table>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                            <table cellspacing="0"
                                                                                                cellpadding="0" border="0"
                                                                                                align="right">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td valign="top"
                                                                                                            align="right">
                                                                                                            <table
                                                                                                                cellspacing="0"
                                                                                                                cellpadding="0"
                                                                                                                border="0"
                                                                                                                align="right">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        <td
                                                                                                                            height="10">
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <!--<tr>
                                                                                                                        <td><img src="https://www.vidhvaa.in/mail_images/Download-pana.svg"
                                                                                                                                width="103"
                                                                                                                                class="CToWUd">
                                                                                                                        </td>
                                                                                                                    </tr>-->
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td valign="top" height="20"></td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td align="center" valign="top">
                                                                        <table align="center" border="0" cellpadding="0"
                                                                            cellspacing="0" style="border-collapse:collapse"
                                                                            width="100%">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td height="13"></td>
                                                                                </tr>
                                                                                
                                                                                <tr>
                                                                                    <td height="20"></td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td align="center"
                                                                                        style="font-family:'Roboto',Arial;font-weight:400;text-align:center;font-size:10px;color:#999999;line-height:13px;letter-spacing:0.21px"
                                                                                        valign="top">
                                                                                        You have received this mail because your
                                                                                        e-mail ID is registered with
                                                                                        vidhvaa.com. This is a system-generated
                                                                                        e-mail regarding your vidhvaa account
                                                                                        preferences, please don't reply to this
                                                                                        message. you are strongly advised not to
                                                                                        forward this email to protect your
                                                                                        account from unauthorized access.We
                                                                                        recommend that you visit our
                                                                                        <span style="color:#4c91e2"><a
                                                                                                href="www.vidhvaa.com"
                                                                                                style="color:#4c91e2;text-decoration:none"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="www.vidhvaa.com">
                                                                                                Terms &amp; Conditions
                                                                                            </a></span>
                                                                                        and the
                                                                                        <span style="color:#4c91e2"><a
                                                                                                href="www.vidhvaa.com"
                                                                                                style="color:#4c91e2;text-decoration:none"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="www.vidhvaa.com">
                                                                                                privacy policy
                                                                                            </a></span>
                                                                                        for more comprehensive information.
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="30"></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr></tr>
            </tbody>
        </table>   
    </body>
</html>