<?php

namespace App\Http\Middleware;

use Closure;

class Direct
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

                    if($mode == "DIRECT")
                    {
                        return $next($request);
                    }
                }   
            }
            
        }
        
        return redirect('login')->with('data', [ 'output' => "Invalid User...Login First.."]);
    }
}
