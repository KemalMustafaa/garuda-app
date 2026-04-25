<?php

namespace App\Repositories;

use App\interfaces\FlightRepositoryInterface;
use App\Models\Flight;

class FlightRepository implements FlightRepositoryInterface 
{
    public function getAllFlights($filter = null)
    {
        $flight = Flight::query();

        if (!empty($filter['departure'])) {
            $flight->whereHas('segments', function ($query) use ($filter) {
                $query->where('airport_id', $filter['departure'])
                ->where('sequence', 1);
            });
        }
        
        if (!empty($filter['arrival'])) {
            $flight->whereHas('segments', function ($query) use ($filter) {
                $query->where('airport_id', $filter['arrival'])
                ->orderBy('sequence', 'desc')
                ->limit(1);
            });
        }
        
        if (!empty($filter['date'])) {
            $flight->whereHas('segments', function ($query) use ($filter) {
                $query->whereDate('time', $filter['date']);
            });
        }

        return $flight->get();
    }

    public function getFlightByFlightNumber($flightNumber)
    {
        return Flight::where('flight_number', $flightNumber)->first();
    }
}