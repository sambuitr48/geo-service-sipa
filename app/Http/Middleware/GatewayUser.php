<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GatewayUser
{
    public function handle(Request $request, Closure $next)
    {
        $id = $request->header('x-user-id');
        $email = $request->header('x-user-email');
        $role = $request->header('x-user-role');

        if (!$id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = new \App\Models\User();
        $user->id = $id;
        $user->email = $email;
        $user->role = $role;

        $request->setUserResolver(fn() => $user);

        return $next($request);
    }
}
