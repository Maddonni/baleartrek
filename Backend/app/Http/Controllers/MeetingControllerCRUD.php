<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarMeetingRequest;

use App\Models\Meeting;
use App\Models\User;
use App\Models\Trek;
use App\Models\Comment;

class MeetingControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meetings = Meeting::orderBy('id', 'asc')->paginate(6);
        return view('meeting.index', ['meetings' => $meetings]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role_id', 2)
            ->pluck('id', 'name');

        $treks = Trek::pluck('id', 'name');

        return view('meeting.create', [
            'users' => $users,
            'treks' => $treks
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarMeetingRequest $request)
    {
        $request->validate([
            'appDateIni' => 'required|date',
            'appDateEnd' => 'required|date|after_or_equal:appDateIni',
            'day' => 'required|date',
            'time' => 'required',
            'user_id' => 'required|exists:users,id',
            'trek_id' => 'required|exists:treks,id',
        ]);

        $meeting = new Meeting;

        $meeting->user_id = $request->user_id;
        $meeting->trek_id = $request->trek_id;
        $meeting->day = $request->day;
        $meeting->time = $request->time;
        $meeting->appDateIni = $request->appDateIni;
        $meeting->appDateEnd = $request->appDateEnd;

        $meeting->save();

        return redirect()->route('meetingCRUD.index')->with('status', 'Success: Meeting creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meeting $meetingCRUD)
    {
        return view('meeting.show', ['meeting' => $meetingCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meeting $meetingCRUD)
    {
        $users = User::where('role_id', 2)
            ->pluck('id', 'name');

        $treks = Trek::pluck('id', 'name');

        return view('meeting.edit', [
            'meeting' => $meetingCRUD,
            'users' => $users,
            'treks' => $treks
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarMeetingRequest $request, Meeting $meetingCRUD)
    {
        $request->validate([
            'appDateIni' => 'required|date',
            'appDateEnd' => 'required|date|after_or_equal:appDateIni',
            'day' => 'required|date',
            'time' => 'required',
            'user_id' => 'required|exists:users,id',
            'trek_id' => 'required|exists:treks,id',
        ]);

        $meetingCRUD->update($request->only([
            'appDateIni',
            'appDateEnd',
            'day',
            'time',
            'user_id',
            'trek_id'
        ]));

        return redirect()->route('meetingCRUD.index')
            ->with('status', 'Meeting updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meeting $meetingCRUD)
    {
        $comment = Comment::where('meeting_id', '=', $meetingCRUD->id)->first();
        $user = $meetingCRUD->users()->first();
        if ($comment) {
            return redirect()->route('meetingCRUD.index')->with('status', 'Error: El Meeting no se puede eliminar porque tiene al menos un Comment asociado');
        } else if ($user) {
            return redirect()->route('meetingCRUD.index')->with('status', 'Error: El Meeting no se puede eliminar porque tiene al menos un User asociado');
        } else {
            $meetingCRUD->delete();
            return redirect()->route('meetingCRUD.index')->with('status', 'Success: Trek eliminada correctamente');
        }
    }
}
