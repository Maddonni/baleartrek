<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarTrekRequest;

use App\Models\Trek;
use App\Models\Municipality;
use App\Models\Meeting;
use App\Models\InterestingPlace;

class TrekControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $treks = Trek::orderBy('id', 'asc')->paginate(6);
        return view('trek.index', ['treks' => $treks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $municipalities = Municipality::pluck('id', 'name');
        $interestingPlaces = InterestingPlace::pluck('name', 'id');
        return view('trek.create', ['municipalities' => $municipalities, 'interestingPlaces' => $interestingPlaces]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarTrekRequest $request)
    {
        $request->validate([
            'regNumber' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'status' => 'required|in:y,n',
            'municipality_id' => 'required'
        ]);

        $trek = new Trek;

        $trek->name = $request->name;
        $trek->regNumber = $request->regNumber;
        $trek->status = $request->status;
        $trek->municipality_id = $request->municipality_id;

        $trek->save();

        // Creamos array vacía para interesting places
        $syncData = [];

        // Verificamos si vienen interesting places en el request
        if ($request->has('interestingPlaces')) {
            // Hacemos un for each por cada interesting place que venga del request
            foreach ($request->interestingPlaces as $data) {
                // Verificamos que no esté vacío 
                if (isset($data['selected']) && !empty($data['id'])) {
                    // Añadimos en la array vacía, cada interesting place
                    $syncData[$data['id']] = [
                        'order' => $data['order'] ?? null
                    ];
                }
            }
        }
        // La función "sync", lo que hace es actualizar la tabla pivote con los nuevos registros que le estés enviando.
        // En este caso, al pasarle "$syncData", lo que hará será guardar los interesting place del trek, y en caso de un update, eliminar los que no estén.
        $trek->interestingPlaces()->sync($syncData);
        return redirect()->route('trekCRUD.index')->with('status', 'Success: Trek created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trek $trekCRUD)
    {
        return view('trek.show', ['trek' => $trekCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trek $trekCRUD)
    {
        $municipalities = Municipality::pluck('id', 'name');
        $interestingPlaces = InterestingPlace::pluck('name', 'id');
        return view('trek.edit', ['trek' => $trekCRUD, 'municipalities' => $municipalities, 'interestingPlaces' => $interestingPlaces]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarTrekRequest $request, Trek $trekCRUD)
    {
        $request->validate([
            'regNumber' => 'required|string|max:20',
            'name' => 'required|string|max:100',
            'status' => 'required|in:y,n',
            'municipality_id' => 'required'
        ]);

        $validated = $request->validated();

        $trekCRUD->update([
            'name' => $validated['name'],
            'regNumber' => $validated['regNumber'],
            'status' => $validated['status'],
            'municipality_id' => $validated['municipality_id'],
        ]);

        // Creamos un array vacío para los interesting places que vamos a sincronizar
        $syncData = [];

        // Verificamos si vienen interesting places en el request
        if ($request->has('interestingPlaces')) {
            // Recorremos cada interesting place enviado desde el formulario
            foreach ($request->interestingPlaces as $data) {
                // Verificamos que el ID no esté vacío
                if (!empty($data['id'])) {
                    // Añadimos al array syncData, con su "order" correspondiente
                    $syncData[$data['id']] = ['order' => $data['order']];
                }
            }
        }

        // La función "sync" actualiza la tabla pivote:
        // Guarda los nuevos interesting places que se agregaron
        // Mantiene los que ya existían y siguen en el request
        // Elimina los que estaban antes pero ya no vienen en el request
        $trekCRUD->interestingPlaces()->sync($syncData);

        return redirect()->route('trekCRUD.index')->with('status', 'Success: Trek updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trek $trekCRUD)
    {
        $meeting = Meeting::where('trek_id', '=', $trekCRUD->id)->first();
        $interestingPlace = $trekCRUD->interestingPlaces()->first();
        if ($meeting) {
            return redirect()->route('trekCRUD.index')->with('status', 'Error: El Trek no se puede eliminar porque tiene al menos un Meeting asociado');
        } else if ($interestingPlace) {
            return redirect()->route('trekCRUD.index')->with('status', 'Error: El Trek no se puede eliminar porque tiene al menos un Interesting Place asociado');
        } else {
            $trekCRUD->delete();
            return redirect()->route('trekCRUD.index')->with('status', 'Success: Trek eliminada correctamente');
        }
    }
}
