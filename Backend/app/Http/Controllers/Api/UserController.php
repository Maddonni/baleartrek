<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\UserRequest;

use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(["role"])->get();
        return (UserResource::collection($users))->additional(["meta" => "Users mostrats correctament"]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $text = 'Usuari insertat correctament';
        return response()->json($text);
    }

    /**
     * Display the specified resource.
     */
    //public function show(string $id)
    public function show(User $user)
    {
        $user->load("comments")->load("comments.images")->load("meetings")->load("meeting");
        return (new UserResource($user))->additional(['meta' => 'User mostrat correctament']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return (new UserResource($user))->additional([
            'meta' => 'User modificat correctament amb request'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // ELIMINACIÓ DE LES DADES
        $user->delete();

        // SELECCIÓ DEL FORMAT DE LA RESPOSTA
        return (new UserResource($user))->additional(['msg' => 'user eliminat correctament']);
    }
}
