<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

class MeetingUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'meeting_id' => 'required|exists:meetings,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->meetings()->syncWithoutDetaching([$request->meeting_id]);

        return response()->json([
            'message' => 'Usuario inscrito correctamente',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'meeting_id' => 'required|exists:meetings,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->meetings()->detach($request->meeting_id);

        return response()->json([
            'message' => 'Usuario desinscrito correctamente',
        ]);
    }
}