<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\FlightRepositoryInterface;
use App\Interfaces\AirlineRepositoryInterface;
use App\Interfaces\AirportRepositoryInterface;

class FlightController extends Controller
{
    //

    private AirportRepositoryInterface $airportRepository;
    private AirlineRepositoryInterface $airlineRepository;
    private FlightRepositoryInterface $flightRepository;


    public function __construct(
        AirlineRepositoryInterface $airlineRepository, 
        FlightRepositoryInterface $flightRepository, 
        AirportRepositoryInterface $airportRepository
    ) 
        {
            $this->airlineRepository = $airlineRepository;
            $this->flightRepository = $flightRepository;
            $this->airportRepository = $airportRepository;
        }

    public function index(Request $request)
    {
        $departure = $this->airportRepository->getAirportByIataCode($request->departure);
        $arrival = $this->airportRepository->getAirportByIataCode($request->arrival);

        $flights = $this->flightRepository->getAllFlights([
            'departure' => $departure->id ?? null,
            'arrival' => $arrival->id ?? null,
            'date' => $request->date ?? null,
        ]);

        $airlines = $this->airlineRepository->getAllAirlines();

        return view('pages.flight.index', compact('flights', 'airlines'));
    }

    public function show($flightNumber)
    {
        $flight = $this->flightRepository->getFlightByFlightNumber($flightNumber);

        return view('pages.flight.show', compact('flight'));
    }
}
