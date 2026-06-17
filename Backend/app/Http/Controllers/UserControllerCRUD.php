<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;

use App\Http\Requests\GuardarUserRequest;

use App\Models\User;
use App\Models\Role;
use App\Models\Comment;

class UserControllerCRUD extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('id', 'asc')->paginate(6);
        return view('user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::pluck('id', 'name');
        return view('user.create', ['roles' => $roles]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GuardarUserRequest $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'dni' => 'required|string|max:20|unique:users,dni',
            'email' => 'required|string|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password1' => 'required|string|min:6|same:password2',
            'password2' => 'required|string|min:6',
            'status' => 'required|in:y,n',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->lastname = $validated['lastname'];
        $user->dni = $validated['dni'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->password = Hash::make($validated['password1']);
        $user->status = $validated['status'];
        $user->role_id = $validated['role_id'];
        $user->save();

        return redirect()->route('users.index')->with('status', 'Success: User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $userCRUD)
    {
        return view('user.show', ['user' => $userCRUD]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $userCRUD)
    {
        $roles = Role::pluck('id', 'name');
        return view('user.edit', ['user' => $userCRUD, 'roles' => $roles]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GuardarUserRequest $request, User $userCRUD)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'dni' => 'required|string|max:20|unique:users,dni,' . $userCRUD->id,
            'email' => 'required|string|email|max:100|unique:users,email,' . $userCRUD->id,
            'phone' => 'nullable|string|max:20',
            'password1' => 'nullable|string|min:6|same:password2',
            'password2' => 'nullable|string|min:6',
            'status' => 'required|in:y,n',
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = $request->only(['name', 'lastname', 'dni', 'email', 'phone', 'status', 'role_id']);

        // Solo actualizamos la contraseña si viene en el request
        if ($request->filled('password1')) {
            $data['password'] = Hash::make($validated['password1']);
        }

        $userCRUD->update($data);

        return redirect()->route('userCRUD.index')->with('status', 'User updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $userCRUD)
    {
        $comment = Comment::where('user_id', '=', $userCRUD->id)->first();
        $meeting = $userCRUD->meetings()->first();

        if ($meeting) {
            return redirect()->route('userCRUD.index')->with('status', 'Error: El User no se puede eliminar porque tiene al menos un Meeting asociado');
        } else if ($comment) {
            return redirect()->route('userCRUD.index')->with('status', 'Error: El User no se puede eliminar porque tiene al menos un Comment asociado');
        } else {
            $userCRUD->delete();
            return redirect()->route('userCRUD.index')->with('status', 'Success: User eliminada correctamente');
        }
    }
}
