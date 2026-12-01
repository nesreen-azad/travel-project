<?php

namespace App\Http\Controllers;

use App\Http\Requests\Flight\CreateFlightRequest;
use App\Http\Requests\Flight\FlightWeightRequest;
use App\Http\Requests\Flight\SearchFlightRequest;
use App\Http\Requests\Flight\UpdateFlightRequest;
use App\Http\Resources\Flight\FlightResource;
use App\Http\Resources\FlightWeightResource;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Passenger;
use App\Models\Plane;
use App\Models\Ticket;
use App\Notifications\UpdateFlight;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;

class FlightController extends Controller
{
    public function index():JsonResponse
    {
        $flights = Flight::all(); // where('flight_date', '>', now())->paginate(10);

        return $this->success(FlightResource::collection($flights));
    }

    public function multiSearch(SearchFlightRequest $request):JsonResponse
    {

        $from = Airport::select('id')->where('name_en', 'like', "%{$request->from_airport}%")->orWhere('code', 'like', "%{$request->from_airport}%")->firstOrFail();
        $to = Airport::select('id')->where('name_en', 'like', "%{$request->to_airport}%")->orWhere('code', 'like', "%{$request->to_airport}%")->firstOrFail();

        $flights = Flight::select('*')->where('flight_date', '>=', $request->date, 'and', 'from_airport', '=', $from, 'and', 'to_airport', '=', $to)->get();

        return $this->success(FlightResource::collection($flights)->response());
    }

    public function create(CreateFlightRequest $request):JsonResponse
    {

        $plane = Plane::where('id', '=', $request->plane_id)->firstOrFail();
        $from_airport = Airport::where('id', '=', $request->from_airport)->firstOrFail();
        $to_airport = Airport::where('id', '=', $request->to_airport)->firstOrFail();

        $flight = Flight::create($request->validated());

        return $this->success(new FlightResource($flight));
    }

    public function update(UpdateFlightRequest $request, string $flightId):JsonResponse
    {
        Flight::where('id', $flightId)->update($request->validated());
        $flight = Flight::where('id', $flightId)->firstOrFail();

        $passengers = Passenger::whereIn('id', function ($query) use ($flightId) {
            $query->select('passenger_id')
                ->from('tickets')
                ->where('flight_id', $flightId)
                ->get();
        })->get();
        $content = 'your flight changed';
        if (! empty($passengers)) {
            Notification::send($passengers, new UpdateFlight($flight, $content));
        }

        return $this->success(new FlightResource($flight));
    }

    public function showAllTickets(string $flight_id):JsonResponse
    {
        $flight = Flight::find($flight_id);

        if (empty($flight)) {
            return $this->coreResponse(false, 404);
        }

        $tickets = Ticket::where('flight_id', $flight_id)->paginate(12);
        if (empty($tickets)) {
            return $this->coreResponse(false, 404);
        }

        return $this->success(TicketResource::collection($tickets));
    }

    public function addWeight(FlightWeightRequest $request):JsonResponse
    {
        $weight = Flight_weight::create($request->validated());

        return $this->created(new FlightWeightResource($weight));
    }
}
