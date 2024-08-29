<!DOCTYPE html>
<html>
	<head>
		<?php
		    use App\Models\SiteSetting;
		    use App\Models\Socailmedia;

		    $siteSetting = SiteSetting::limit(1)->orderBy('id','DESC')->first();
		    $socailmedia = Socailmedia::limit(1)->orderBy('id','DESC')->first();
		?>
	  	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
  		<!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">-->
 		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

  		<title>{{$siteSetting->site_name}}</title>
	  	<style>
			.social-links a:hover {
			  	background: #e03a3c;
			  	color: #fff;
			  	text-decoration: none;
			}
	  	</style>
	</head>
	<body>
  		<section style="background-color: #f38c25; overflow: hidden; border: 1px solid; width: 1000px; margin: 100px auto; color: white; padding: 50px;">
    		<div class="row">
      			<div class="col-12 col-lg-8 col-md-8 col-sm-8">
        			<img src="{{ url('images/settings').'/'. $siteSetting->logo }}" style="max-width: 60px;">
        			<h1>Welcome to <span style="color: #ffc107;">{{ strtoupper($siteSetting->site_name) }}</span></h1>
      			</div>
      			<div class="col-12 col-lg-4 col-md-4 col-sm-4" style="text-align: end;"></div>
    		</div>
    		{!!  $content !!}
    		<div class="web-stores">
      			<a href="http://appstore.com/WordPress" class="button-ios">
        			<img src="https://wordpress.org/wp-content/themes/pub/wporg-main/images/badge-apple.png" alt="Available in the Apple App Store" style="max-width: 150px;">
      			</a>
      			<a href="http://play.google.com/store/apps/details?id=org.wordpress.android" class="button-android">
        			<img src="https://wordpress.org/wp-content/themes/pub/wporg-main/images/badge-google-play.png" alt="Available in the Google Play Store" style="max-width: 150px;">
      			</a>
    		</div>
		    <div class="container">
		      	<div class="copyright" style="text-align: center;padding-top: 30px;">
		        	<p>
                        © Copyright <strong><span>{{ $siteSetting->site_name }}</span></strong>. All Rights Reserved
                    </p>
		      	</div>
		      	<div class="credits" style="padding-top: 10px;text-align: center;font-size: 13px;color: #fff;">
			        <div class="text-center text-md-end pt-3 pt-md-0 social-links" style="font-size: 18px;display: inline-block;background: #2b2b2b;color: #fff;line-height: 1;padding: 8px 0;margin-right: 4px;border-radius: 4px;text-align: center;width: 36px;height: 36px;transition: 0.3s;">
			          	<a href="{{ $socailmedia->fb_links }}" class="twitter"><i class="fa fa-twitter"></i></a>
			          	<a href="{{ $socailmedia->twitter_links }}" class="facebook"><i class="fa fa-facebook"></i></a>
			          	<a href="{{ $socailmedia->instagram_links }}" class="instagram"><i class="fa fa-instagram"></i></a>
			          	<a href="{{ $socailmedia->googel_links }}" class="google-plus"><i class="fa fa-youtube-play"></i></a>
			          	<a href="{{ $socailmedia->linkedin_links }}" class="linkedin"><i class="fa fa-linkedin"></i></a>
			        </div>
		      	</div>
		    </div>
  		</section>
	</body>
</html>