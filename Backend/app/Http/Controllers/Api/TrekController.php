<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Municipality;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Http\Resources\TrekResource;
use App\Models\Trek;

class TrekController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $treks = Trek::with(['municipality.island', 'meetings.comments.images', 'meetings.users', 'meetings.user', 'interestingPlaces'])  // Consulta inicial
            ->when(
                $request->name,
                fn($q, $name) =>
                $q->whereHas(
                    'municipality.island',
                    fn($q) =>
                    $q->where('name', 'like', "%$name%")
                )
            )  // Aplicar filtre 'category'
            ->get();
        return response()->json($treks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $trek = Trek::Create([
            "regNumber" => $request->regNumber,
            "name" => $request->name,
            "municipality_id" => Municipality::where('name', trim($request->municipality))->first()->id,
        ]);

        foreach ($request->meetings as $meetingData) {
            $userId = User::where('DNI', trim($meetingData['DNI']))->first()->id;
            $meeting = $trek->meetings()->Create([
                'appDateIni' => Carbon::parse($meetingData['day']),
                'appDateEnd' => Carbon::parse($meetingData['day']),
                'day' => $meetingData['day'],
                'time' => $meetingData['time'],
                'user_id' => $userId,
            ]);

            if (isset($meetingData['comments'])) {
                foreach ($meetingData['comments'] as $commentData) {
                    $meeting->comments()->create([
                        'user_id' => $userId,
                        'comment' => $commentData['comment'],
                        'score' => $commentData['score'],
                    ]);
                }
            }
        }
        return (new TrekResource($trek))->additional(['meta' => 'Trek modificat correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Trek $trek)
    {
        $trek->load("interestingPlaces.placeType")->load("meetings")->load("meetings.comments")->load("meetings.comments.user")->load("municipality");
        return (new TrekResource($trek))->additional(['meta' => 'Trek mostrat correctament']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trek $trek)
    {

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trek $trek)
    {

    }
}
