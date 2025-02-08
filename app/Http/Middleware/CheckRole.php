<?php

namespace App\Http\Middleware;

use Closure;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $role1 = null, $role2 = null, $role3 = null, $role4 = null)
    {
        if($request->session()->has('valid'))
        {
            $op = $request->session()->get('valid');
            
            if($op == 1)
            {
                if($request->session()->has('role'))
                {
                    $userRole = $request->session()->get('role');

                    if($userRole == $role1 || $userRole == $role2 || $userRole == $role3 || $userRole == $role4)
                    {
                        return $next($request);
                    }
                }   
            }
            
        }
        
        return redirect('login')->with('data', [ 'output' => "Invalid User...Login First.."]);
    }
}
