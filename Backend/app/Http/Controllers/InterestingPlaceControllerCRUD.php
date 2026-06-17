<?php

namespace App\Http\Controllers;

use App\Models\InterestingPlace;
use App\Models\PlaceType;

use App\Http\Requests\GuardarInterestingPlaceRequest;


class InterestingPlaceControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $interestingPlaces = InterestingPlace::orderBy('id', 'asc')->paginate(6);
        return view('interesting_place.index', ['interestingPlaces' => $interestingPlaces]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $place_types = PlaceType::pluck('id', 'name');
        return view('interesting_place.create', ['place_types' => $place_types]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarInterestingPlaceRequest $request)
    {
        $request->validate([
            'gps' => 'required|string|max:255|unique:interesting_places,gps',
            'name' => 'required|string|max:255',
            'place_type_id' => 'required|exists:place_types,id',
        ]);

        $place = new InterestingPlace;
        $place->gps = $request->gps;
        $place->name = $request->name;
        $place->place_type_id = $request->place_type_id;
        $place->save();

        return redirect()->route('interesting_places.index')->with('status', 'Interesting place created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(InterestingPlace $interestingPlaceCRUD)
    {
        return view('interesting_place.show', ['interestingPlace' => $interestingPlaceCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InterestingPlace $interestingPlaceCRUD)
    {
        $place_types = PlaceType::pluck('id', 'name');
        return view('interesting_place.edit', ['interestingPlace' => $interestingPlaceCRUD, 'place_types' => $place_types]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarInterestingPlaceRequest $request, InterestingPlace $interestingPlaceCRUD)
    {
        $request->validate([
            'gps' => 'required|string|max:255|unique:interesting_places,gps,' . $interestingPlaceCRUD->id,
            'name' => 'required|string|max:255',
            'place_type_id' => 'required|exists:place_types,id',
        ]);

        $interestingPlaceCRUD->update($request->only(['gps', 'name', 'place_type_id']));

        return redirect()->route('interesting_places.index')->with('status', 'Interesting place updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InterestingPlace $interestingPlaceCRUD)
    {

        $trek = $interestingPlaceCRUD->treks()->first();
        if ($trek) {
            return redirect()->route('interestingPlaceCRUD.index')->with('status', 'Error: El Interesting Place no se puede eliminar porque tiene treks asociados');
        } else {
            $interestingPlaceCRUD->delete();
            return redirect()->route('interestingPlaceCRUD.index')->with('status', 'Success: Interesting Place eliminado correctamente');
        }
    }
}
