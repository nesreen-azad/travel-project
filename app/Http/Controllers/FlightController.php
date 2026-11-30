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
// use App\Traits\ApiGenelarResponse;
use App\Models\Ticket;
use App\Notifications\UpdateFlight;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class FlightController extends Controller
{
    // use ApiGenelarResponse;

    public function index()
    {
        $flights = Flight::all(); // where('flight_date', '>', now())->paginate(10);

        return $this->success(FlightResource::collection($flights), 'index flight done successfully');
    }

    public function fromSearch(string $airport)
    {

        $airportID = Airport::select('id')->where('name_en', 'LIKE', '%{$airport}%')->orWhere('code', 'LIKE', '%{$airport}%')->first();
        $results = Flight::where('from_airport', '=', $airportID)->availibleFlight()->paginate(15);

        if (empty($results)) {
            return $this->success('please enter an exist airport');
        }

        return $this->success(FlightResource::collection($results), 'search done successfully');

    }

    public function multiSearch(SearchFlightRequest $request)
    {

        $from = Airport::select('id')->where('name_en', 'like', "%{$request->from_airport}%")->orWhere('code', 'like', "%{$request->from_airport}%")->firstOrFail();
        $to = Airport::select('id')->where('name_en', 'like', "%{$request->to_airport}%")->orWhere('code', 'like', "%{$request->to_airport}%")->firstOrFail();

        $flights = Flight::select('*')->where('flight_date', '>=', $request->date, 'and', 'from_airport', '=', $from, 'and', 'to_airport', '=', $to)->get();

        return $this->success(FlightResource::collection($flights)->response());
    }

    public function create(CreateFlightRequest $request)
    {

        $plane = Plane::where('id', '=', $request->plane_id)->firstOrFail();
        $from_airport = Airport::where('id', '=', $request->from_airport)->firstOrFail();
        $to_airport = Airport::where('id', '=', $request->to_airport)->firstOrFail();

        $flight = Flight::create($request->validated());

        return $this->success(new FlightResource($flight), 'success');
    }

    /*
    /** @param \App\Models\Flight $flight */
    /*
    public function update(UpdateFlightRequest $request, Flight $flight)
    {
        dd($flight);
        $flight->update($request->validated());
        $flightId = $flight->id;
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

        return $this->success(new FlightResource($flight), 'update successfully');
    }
    */

    public function update(UpdateFlightRequest $request, $flightId)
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

        return $this->success(new FlightResource($flight), 'update successfully');
    }

    public function showAllTickets($flight_id)
    {
        $flight = Flight::find($flight_id);

        if (empty($flight)) {
            return $this->coreResponse(false, "the flight is't found ", null, null, 404);
        }

        $tickets = Ticket::where('flight_id', $flight_id)->paginate(12);
        if (empty($tickets)) {
            return $this->coreResponse(false, 'Not Found ', null, null, 404);
        }

        return $this->success(TicketResource::collection($tickets), 'done succefully ');
    }

    public function addWeight(FlightWeightRequest $request)
    {
        $weight = Flight_weight::create($request->validated());

        return $this->created(new FlightWeightResource($weight));
    }
}
