<?php

namespace App\Http\Middleware;

use Closure;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class SentinelAuth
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
        $user = Sentinel::check();
        if ($user) {
            return $next($request);

            $route = Route::current();
            $currRoute = $route->getName();
            $currRouteAction = $route->getActionName();
            Log::info('Current Route = '.$currRoute.' / Action = '.$currRouteAction);
            if ($user->hasAccess([$currRoute])) {
                Log::info('USER: ('.$user->id.') '.$user->email.'| '.$user->first_name.' '.$user->last_name.' | ACTION: '.$request->decodedPath().' | PATH NAME: '.$currRoute.' | ACCESS CONCEDED');
                return $next($request);
            } else {
                Log::info('USER: ('.$user->id.') '.$user->email.'| '.$user->first_name.' '.$user->last_name.' | ACTION: '.$request->decodedPath().' | PATH NAME: '.$currRoute.' | ACCESS DENIED');
                Session::flash('alert-danger', 'Permission Denied. You role has no access to this area!');
                return redirect()->route('home');
            }
        } else {
            return redirect()->route('login');
        }
    }
}
