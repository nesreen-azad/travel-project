<?php

namespace App\Enums;

enum Permission: string
{
    case MANAGE_USER = 'users.manage';
    case MANAGE_FLIGHT_AIRPORT = 'flights.manage';
    case MANAGE_PASSENGER_TICKET = 'tickets.manage';
    case VIEW_FLIGHT = 'flights.view';
}
