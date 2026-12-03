<?php

namespace App\Http\Controllers;

use App\Exceptions\NotFoundException;
use App\Http\Requests\Flight\CreateFlightRequest;
use App\Http\Requests\Flight\FlightWeightRequest;
use App\Http\Requests\Flight\SearchFlightRequest;
use App\Http\Requests\Flight\UpdateFlightRequest;
use App\Http\Resources\Flight\FlightResource;
use App\Http\Resources\FlightWeightResource;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Flight;
use App\Models\Flight_weight;
use App\Models\Ticket;
use App\Notifications\UpdateFlight;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;

use function PHPUnit\Framework\isEmpty;

class FlightController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->success(FlightResource::collection(Flight::paginate()));
    }

    public function search(SearchFlightRequest $request): JsonResponse
    {
        $flights = Flight::query()
            ->whereLike('from_airport', $request->from_airport)
            ->whereLike('to_airport', $request->to_airport)
            ->whereBetween(
                'flight_date', [$request->from_date, $request->to_date]
            )
            ->paginate();

        if (isEmpty($flights)) {
            throw new NotFoundException(404, "no flight found with this data");
        }

        return $this->success(FlightResource::collection($flights)->response());
    }

    public function create(CreateFlightRequest $request): JsonResponse
    {
        return $this->success(new FlightResource(Flight::create($request->validated())));
    }

    public function update(UpdateFlightRequest $request, Flight $flight): JsonResponse
    {
        $flight->update($request->validated());
        $passengers = Ticket::with('passengers')->where('flight_id', $flight->id)->get();
        $content = 'your flight changed';
        if (! empty($passengers)) {
            Notification::send($passengers, new UpdateFlight($flight, $content));
        }

        return $this->success(new FlightResource($flight));
    }

    public function showAllTickets(Flight $flight): JsonResponse
    {
        $tickets = Ticket::where('flight_id', $flight->id)->paginate();
        if (isEmpty($tickets)) {
            throw new NotFoundException(404, 'No ticket booked for this flight ');
        }

        return $this->success(TicketResource::collection($tickets));
    }

    public function addWeight(FlightWeightRequest $request): JsonResponse
    {
        return $this->success(new FlightWeightResource(Flight_weight::create($request->validated())));
    }
}
