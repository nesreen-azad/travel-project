<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ticket\BookTicketRequest;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Airline_meal;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Plane_seat;
use App\Models\Ticket;

use function App\Helpers\Details;

// use App\Traits\ApiGenelarResponse;

class TicketController extends Controller
{
    //  use ApiGenelarResponse;

    public function ticketDetails($id)
    {
        $details = Details($id);

        return $this->success($details, 'tickets Details ');
    }

    public function book(BookTicketRequest $request)
    {

        $flight = Flight::findOrFail($request->flight_id)->availibleFlight();

        $seat_price = Plane_seat::select('price')->where('id', '=', $request->seat_number)->firstOrFail();
        $weight_price = Flight_weight::select('price')->where('id', '=', $request->weight_id)->firstOrFail();
        $meal_price = Airline_meal::select('price')->where('id', '=', $request->meal_id)->firstOrFail();
        $request['price'] =$seat_price->price + $weight_price->price + $meal_price->price;
        $ticket = Ticket::create($request->validated());

        return $this->created(new TicketResource($ticket), 'created successfuly');
    }

    public function softDelete($id)
    {
        $ticket = Ticket::find($id);
        if (empty($ticket)) {
            return $this->coreResponse(false, 'the passenger is not exist', null, null, 404);
        }

        $ticket->delete();

        return $this->success([], 'deleted successfully');
    }

    public function hardDelete($id)
    {
        $ticket = Ticket::find($id);
        if (empty($ticket)) {
            return $this->coreResponse(false, 'the passenger is not exist', null, null, 404);
        }

        $ticket->forceDelete();

        return $this->success([], 'deleted successfully');
    }
}
