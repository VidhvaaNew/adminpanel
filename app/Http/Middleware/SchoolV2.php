<?php

namespace App\Http\Middleware;

use Closure;

class SchoolV2
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->session()->has('valid'))
        {
            $op = $request->session()->get('valid');
            
            if($op == 1)
            {
                if($request->session()->has('mode'))
                {
                    $mode = $request->session()->get('mode');

                    if($mode == "SCHOOL-V2")
                    {
                        return $next($request);
                    }
                }   
            }
            
        }
        
        return redirect('login')->with('data', [ 'output' => "Invalid User...Login First.."]);
    }
}
