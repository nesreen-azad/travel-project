<?php

namespace App\Http\Middleware;

use App\Models\Passenger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BookValidate
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $passenger = Passenger::where('id', '=', $request->passenger_id)->first();

        if(empty($passenger)){
            return response()->json([
                "error"=>"NO PASSENGER",
            ]);
        }
        if ($passenger->passport_expired <= now()) {
            return response()->json([
                'status' => 'faild',
                'message' => "can't book the flight , passport expired",
            ]);
        }

        return $next($request);
    }
}
