<?php

namespace App\Http\Middleware;

use App\Support\Input;
use Closure;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fortify puts the email address in lower case before it checks it. A list in that field
 * (email[]=x) ended in a server error there. Emptied here, it fails the "required" check instead.
 */
class OneEmailAddress
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach (array_unique([Fortify::username(), Fortify::email()]) as $field) {
            if (is_array($request->input($field))) {
                $request->merge([$field => Input::text($request->input($field))]);
            }
        }

        return $next($request);
    }
}
