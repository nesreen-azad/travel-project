<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ticket\BookTicketRequest;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Airline_meal;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Plane_seat;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;

use function App\Helpers\Details;

class TicketController extends Controller
{
    public function ticketDetails(string $id): JsonResponse
    {
        $details = Details($id);

        return $this->success($details);
    }

    public function book(BookTicketRequest $request): JsonResponse
    {

        $flight = Flight::findOrFail($request->flight_id)->availibleFlight();

        $seat_price = Plane_seat::select('price')->where('id', '=', $request->seat_number)->firstOrFail();
        $weight_price = Flight_weight::select('price')->where('id', '=', $request->weight_id)->firstOrFail();
        $meal_price = Airline_meal::select('price')->where('id', '=', $request->meal_id)->firstOrFail();
        $request['price'] = $seat_price->price + $weight_price->price + $meal_price->price;
        $ticket = Ticket::create($request->validated());

        return $this->created(new TicketResource($ticket));
    }

    public function softDelete(string $id)
    {
        $ticket = Ticket::find($id);
        if (empty($ticket)) {
            return $this->coreResponse(false, 404);
        }

        $ticket->delete();

        return response()->noContent();
    }

    public function hardDelete(string $id)
    {
        $ticket = Ticket::find($id);
        if (empty($ticket)) {
            return $this->coreResponse(false, 404);
        }

        $ticket->forceDelete();

        return response()->noContent();
    }
}
