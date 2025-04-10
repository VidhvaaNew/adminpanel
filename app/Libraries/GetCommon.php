<?php

namespace App\Libraries;

use Illuminate\Http\Request;
use stdClass;

class GetCommon
{

    /**
     * Get User's Session Details.
     *
     * @param  Request  $request
     * @return Object  $ob
     */
    public static function getUserDetails($request)
    {
        
        $ob = new stdClass();
        $ob->user = "NONE";
        $ob->mode = "NONE";
        $ob->cate = "NONE";
        $ob->db   = "NONE";
        $ob->role = "NONE";

		if($request->session()->has('user'))
        {
            $ob->user = $request->session()->get('user');
        }
       
        if($request->session()->has('mode'))
        {
            $ob->mode = $request->session()->get('mode');
        }
        if($request->session()->has('cate'))
        {
            $ob->cate = $request->session()->get('cate');
        }
        if($request->session()->has('role'))
        {
            $ob->role = $request->session()->get('role');
        }

        if($ob->mode == "ASPIRANT")
        {
            if($ob->cate == "PRODUCTION")
            {
                $ob->db = "prod-asp-db";
            }
            else if($ob->cate == "STAGING")
            {
                $ob->db = "stag-asp-db";
            }
            else if($ob->cate == "DEVELOPMENT")
            {
                $ob->db = "dev-asp-db";
            }
        }
        else if($ob->mode == "SCHOOL")
        {
            if($ob->cate == "PRODUCTION")
            {
                $ob->db = "prod-sch-db";
            }
            else if($ob->cate == "STAGING")
            {
                $ob->db = "stag-sch-db";
            }
            else if($ob->cate == "DEVELOPMENT")
            {
                $ob->db = "dev-sch-db";
            }
        }
        else if($ob->mode == "SCHOOL-V2")
        {
            if($ob->cate == "PRODUCTION")
            {
                $ob->db = "neet-sch-db";
            }
            else if($ob->cate == "STAGING")
            {
                $ob->db = "neet-sch-stag-db";
            }
            else if($ob->cate == "DEVELOPMENT")
            {
                $ob->db = "dev-sch-db";
            }
        }
        else if($ob->mode == "DOT-NET-VID-SCH")
        {
            if($ob->cate == "PRODUCTION")
            {
                $ob->db = "school-result-db";
            }
        }
        else if($ob->mode == "CRM")
        {
            if($ob->cate == "PRODUCTION")
            {
                $ob->db = "media-enquiry-db";
            }
        }
        else if($ob->mode == "VID-APP-DB")
        {
            if($ob->cate == "ASPIRANT")
            {
                $ob->db = "chat-app-db";
            }
        }
        else if($ob->mode == "QUETIONBANK")
        {
            $ob->db = "qbank-db";
        }
        else if($ob->mode == "TELECALLING")
        {
            $ob->db = "tcall-db";
        }
        else if($ob->mode == "BIBLE")
        {
            $ob->db = "prayer-db";
        }

       
        return $ob;
        
    }

    public static function getAgent($request)
    {
         return $request->ip()."+---+".$request->server('HTTP_USER_AGENT');
    }

    

}
