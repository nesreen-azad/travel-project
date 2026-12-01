<?php

namespace App\Helpers;

use App\Models\Airline_meal;
use App\Models\Airport;
use App\Models\City;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Plane;
use App\Models\Plane_seat;
use App\Models\Ticket;

function Details(string $id)
{

    $ticket = Ticket::where('id', '=', $id)->first();
    if (empty($ticket)) {
        return response()->json([
            "the ticket does't exist ",
        ]);
    }

    $flight = Flight::where('id', '=', $ticket->flight_id)->first();
    $city = Airport::select('city_id')->where('id', '=', $flight->from_airport)->first();
    $cityto = Airport::select('city_id')->where('id', '=', $flight->to_airport)->first();
    $airline = Plane::select('airline_id')->where('id', '=', $flight->plane_id)->first();
    $country = City::select('country_id')->where('id', $city)->first();
    $meal = Airline_meal::select('name', 'content')->where('id', '=', $ticket->meal_id)->first();
    $seat_class = Plane_seat::select('seat_no', 'class')->where('id', '=', $ticket->seat_number)->first();
    $weight = Flight_weight::select('handbag', 'lagage')->where('id', '=', $ticket->weight_id)->first();

    return response()->json([
        'PNR' => $ticket->pnr,
        'country' => $country,
        'from city' => $city,
        'to city' => $cityto,
        'From' => $flight->from_airport,
        'to' => $flight->to_airport,
        'airline' => $airline,
        'passenger' => $ticket->passenger_id,
        'meal' => [
            'name' => $meal->name,
            'content' => $meal->content,
        ],
        'seat' => [
            'number' => $seat_class->seat_no,
            'class' => $seat_class->class,
        ],
        'weight' => [
            'handba' => $weight->handbag,
            'lagage' => $weight->lagage,
        ],
        'extra_weight' => $ticket->extra_weight,
        'price' => $ticket->price,
        'notes' => $ticket->notes,

    ]);

}
