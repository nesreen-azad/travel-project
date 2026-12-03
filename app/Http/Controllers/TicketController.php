<?php

namespace App\Http\Controllers;

use App\Exceptions\NotFoundException;
use App\Http\Requests\Ticket\BookTicketRequest;
use App\Http\Resources\Ticket\TicketResource;
use App\Models\Flight;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;



class TicketController extends Controller
{

    public function book(BookTicketRequest $request): JsonResponse
    {
        if(Flight::findOrFail($request->flight_id)->availibleFlight()){
            throw new NotFoundException(404,"the flight is not available");
        }

        return $this->success(new TicketResource(Ticket::create($request->validated())));
    }

    public function softDelete(string $id)
    {
        Ticket::findOrFail($id)->delete();

        return response()->noContent();
    }

    public function hardDelete(string $id)
    {
        Ticket::findOrFail($id)->forceDelete();
        return response()->noContent();
    }
}
