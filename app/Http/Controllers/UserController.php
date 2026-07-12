<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->latest()->get();
        $roles = Role::orderBy('name')->get();
        return view('tabs.users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255', 'unique:users'],
            'gender'       => ['required', 'in:male,female,other'],
            'password'     => ['required', 'string', 'min:8'],
            'role_id'      => ['required', 'exists:roles,id'],
            'active'       => ['boolean'],
            'photo'        => ['nullable', 'image', 'max:2048'],
            'date_of_birth' => ['nullable', 'date'],
            'age'          => ['nullable', 'integer', 'min:1', 'max:120'],
            'note'         => ['nullable', 'in:walkout,work,resign'],
        ]);

        $data['active']        = $request->boolean('active');
        $data['face_verified'] = false;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('users/photos', 'public');
        }

        // Calculate age from date_of_birth if provided and age is not
        if ($request->filled('date_of_birth') && ! $request->filled('age')) {
            $dob = \Carbon\Carbon::parse($request->date_of_birth);
            $data['age'] = $dob->diffInYears(now());
            $data['date_of_birth'] = $dob;
        }

        $user = User::create($data);
        

        
        return back()->with('success', "User '{$data['name']}' created.");
    }

 

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255', 'unique:users,name,' . $user->id],
            'gender'       => ['required', 'in:male,female,other'],
            'password'     => ['nullable', 'string', 'min:8'],
            'role_id'      => ['required', 'exists:roles,id'],
            'active'       => ['boolean'],
            'photo'        => ['nullable', 'image', 'max:2048'],
            'date_of_birth' => ['nullable', 'date'],
            'age'          => ['nullable', 'integer', 'min:1', 'max:120'],
            'note'         => ['nullable', 'in:walkout,work,resign'],
        ]);

        $data['active'] = $request->boolean('active');

        if ($request->hasFile('photo')) {
            if ($user->photo) Storage::disk('public')->delete($user->photo);
            $data['photo'] = $request->file('photo')->store('users/photos', 'public');
        }

        // Calculate age from date_of_birth if provided
        if ($request->filled('date_of_birth')) {
            $dob = \Carbon\Carbon::parse($request->date_of_birth);
            $data['age'] = $dob->diffInYears(now());
            $data['date_of_birth'] = $dob;
        }

        if (empty($data['password'])) unset($data['password']);

        // Capture original name before updating database
        $oldName = $user->name;

        $user->update($data);
        

        
        return back()->with('success', "User '{$user->name}' updated.");
    }

    public function destroy(User $user)
    {

        if ($user->photo) Storage::disk('public')->delete($user->photo);
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

 
}
