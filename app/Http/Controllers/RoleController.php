<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Tab;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display the role management page.
     */
    public function index()
    {
        $roles = Role::withCount('users')
            ->with('tabs')
            ->orderBy('name')
            ->get();

        $tabs = Tab::orderBy('order')->get();

        return view('tabs.roles.index', compact('roles', 'tabs'));
    }

    /**
     * Store a new role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:60|unique:roles,name',
            'description' => 'nullable|string|max:255',
            'tabs'        => 'nullable|array',
            'tabs.*'      => 'exists:tabs,id',
        ]);

        $role = Role::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        // Sync tabs
        if (isset($validated['tabs'])) {
            $role->tabs()->sync($validated['tabs']);
        }

        return back()->with('success', "Role \"{$role->name}\" created successfully.");
    }

    /**
     * Update a role.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:60', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => 'nullable|string|max:255',
            'tabs'        => 'nullable|array',
            'tabs.*'      => 'exists:tabs,id',
        ]);

        $role->update([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        // Sync tabs (empty array = remove all tabs)
        $role->tabs()->sync($validated['tabs'] ?? []);

        return back()->with('success', "Role \"{$role->name}\" updated successfully.");
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role)
    {
        // Prevent deleting roles that have users assigned
        if ($role->users()->count() > 0) {
            return back()->withErrors([
                'delete' => "Cannot delete \"{$role->name}\" — {$role->users()->count()} user(s) are still assigned to this role."
            ]);
        }

        $name = $role->name;
        $role->tabs()->detach();
        $role->delete();

        return back()->with('success', "Role \"{$name}\" deleted successfully.");
    }
}
