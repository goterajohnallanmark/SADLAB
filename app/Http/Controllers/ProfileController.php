<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    //method to display list of users
    public function index(): View
    {
        //fetch users in descending order 
        $users = \App\Models\User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));       
    }

    //method to display create user form
    public function create(): View
    {
        return view('users.create');   
    }

    //method to store new user    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'birthdate' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;
        //check if photo is selected
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('users', 'public');
        }

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'birthdate' => $request->birthdate,
            'photo' => $photoPath,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    //method to display edit user form
    public function editUser($id): View
    {
        $user = \App\Models\User::findOrFail($id);
        return view('users.update', compact('user'));
    }
    //method to update user
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'birthdate' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);     

        $user = \App\Models\User::findOrFail($id);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'birthdate' => $request->birthdate,
        ];

        //delete old photo if new photo is selected
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                $normalizedOldPhotoPath = str_starts_with($user->photo, 'storage/')
                    ? substr($user->photo, 8)
                    : $user->photo;

                Storage::disk('public')->delete([$user->photo, $normalizedOldPhotoPath]);
            }
            $updateData['photo'] = $request->file('photo')->store('users', 'public');
        }

        $user->update($updateData);

        if ($request->password) {
            $user->update([
                'password' => $request->password,
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    //method to delete user
    public function destroyUser($id)
    {
        $user = \App\Models\User::findOrFail($id);

        //delete user photo if exists
        if ($user->photo) {            
            $normalizedPhotoPath = str_starts_with($user->photo, 'storage/')
                ? substr($user->photo, 8)
                : $user->photo;

            Storage::disk('public')->delete([$user->photo, $normalizedPhotoPath]);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}