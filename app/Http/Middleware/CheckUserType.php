<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

    // dd([
    //     'id' => $request->user()?->id,
    //     'email' => $request->user()?->email,
    //     'type' => $request->user()?->type,
    // ]);

    // return $next($request);

        $user = $request->user();
        if(!$user){
            return redirect()->route('login');
        }
        if($user->type == 'user'){
            abort(403);
        }
        return $next($request);
    }
}
