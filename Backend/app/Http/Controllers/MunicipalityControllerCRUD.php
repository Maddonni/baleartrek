<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarMunicipalityRequest;

use App\Models\Municipality;
use App\Models\Zone;
use App\Models\Island;
use App\Models\Trek;


class MunicipalityControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $municipalities = Municipality::orderBy('id', 'asc')->paginate(6);
        return view('municipality.index', ['municipalities' => $municipalities]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $zones = Zone::pluck('id', 'name');
        $islands = Island::pluck('id', 'name');
        return view('municipality.create', ['zones' => $zones, 'islands' => $islands]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarMunicipalityRequest $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'zone_id' => 'required|exists:zones,id',
            'island_id' => 'required|exists:islands,id',
        ]);

        $municipality = new Municipality;
        $municipality->name = $request->name;
        $municipality->zone_id = $request->zone_id;
        $municipality->island_id = $request->island_id;
        $municipality->save();

        return redirect()->route('municipalities.index')->with('status', 'Municipality created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Municipality $municipalityCRUD)
    {
        return view('municipality.show', ['municipality' => $municipalityCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Municipality $municipalityCRUD)
    {
        $zones = Zone::pluck('id', 'name');
        $islands = Island::pluck('id', 'name');
        return view('municipality.edit', ['municipality' => $municipalityCRUD, 'zones' => $zones, 'islands' => $islands]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarMunicipalityRequest $request, Municipality $municipalityCRUD)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'zone_id' => 'required|exists:zones,id',
            'island_id' => 'required|exists:islands,id',
        ]);

        $municipalityCRUD->update($request->only(['name', 'zone_id', 'island_id']));

        return redirect()->route('municipalities.index')->with('status', 'Municipality actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Municipality $municipalityCRUD)
    {
        $trek = Trek::where('municipality_id', '=', $municipalityCRUD->id)->first();
        if ($trek) {
            return redirect()->route('municipalityCRUD.index')->with('status', 'Error: La municipality no se puede eliminar porque tiene Treks asociados');
        } else {
            $municipalityCRUD->delete();
            return redirect()->route('municipalityCRUD.index')->with('status', 'Success: Municipality eliminada correctamente');
        }
    }
}
