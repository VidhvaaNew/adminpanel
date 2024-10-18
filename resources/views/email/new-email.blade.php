<!doctype html>
<html lang="en">
    <head>
        <?php
            use App\Models\SiteSetting;
            use App\Models\Socailmedia;
            $siteSetting = SiteSetting::limit(1)->orderBy('id','DESC')->first();
            $socailmedia = Socailmedia::limit(1)->orderBy('id','DESC')->first();
        ?>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous"> 
        <title>Hello, world!</title>
    </head>
    <body>
        <table style="border:1px solid black" width="300" height="200" align="center" bgcolor="#F0F0F0" cellpadding="5"cellspacing="0" border="0">
            <tbody style="background-color: white;">
                <tr>
                    <td valign="top" align="left">
                        <a href="http://www.vidhvaa.com" target="_blank" data-saferedirecturl="http://www.vidhvaa.com">
                            <center>
                                <img src="{{url('images/cover-photo.jpg')}}" width="600" height="280" class="CToWUd">
                            </center>
                        </a>
                        <p>
                            <font face="Verdana" size="2" color="black">Dear Customer,</font>
                        </p>
                        <p>
                            <font face="Verdana" size="2" color="black"> This is to inform you that,</font>
                        </p>
                        <div style="color:WHITE;background-color:#346493;padding:10px;border-radius:20px;margin:0">
                            <br>
                            <center>
                                <font face="Verdana" size="2">You have joined in our platform that grooms you to better your career prospects through regular online live exams that shape your time management skills.</font>
                            </center>
                            <br>
                        </div>
                        <p>
                            <font face="Verdana" size="1"></font>
                        </p>
                        <center>
                            <font face="Verdana" size="2" style="font-weight: bolder;">Note:  Our Daily Task and model exams help you assess your progress and plan your preparation accordingly.</font>
                        </center>
                        <p></p><br>
                        <a href="http://www.vidhvaa.com" target="_blank" data-saferedirecturl="#">
                            <center>
                                <img src="{{url('images/fb-post8.jpg')}}" width="600" height="220" class="CToWUd" style="max-width: 90%;">
                            </center>
                        </a>
                        <hr width="100%">
                        <div class="container">
                            <div class="copyright" style=" text-align: center;padding-top: 5px;">
                                © Copyright <strong><span>Vidhvaa</span></strong>. All Rights Reserved
                            </div>
                            <div class="credits" style=" padding: 10px; text-align: center; font-size: 13px; color: #fff;">
                                <div class="social-links text-center text-md-end pt-3 pt-md-0" style="">
                                    <a href="#" class="twitter" style="background: #1DA1F2;   font-size: 18px; display: inline-block; color: #fff; line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                    <a href="#" class="facebook" style="background: #4267B2;   font-size: 18px;display: inline-block;color: #fff;line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                    <a href="#" class="instagram" style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%);   font-size: 18px;display: inline-block;color: #fff;line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
                                        <i class="fa fa-instagram"></i>
                                    </a>
                                    <a href="#" class="google-plus" style="background: #db4a39;   font-size: 18px;display: inline-block;color: #fff;line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
                                        <i class="fa fa-youtube-play"></i>
                                    </a>
                                    <a href="#" class="linkedin" style="background: #4267B2;   font-size: 18px;display: inline-block;color: #fff;line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
                                        <i class="fa fa-linkedin"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    </body>
</html>