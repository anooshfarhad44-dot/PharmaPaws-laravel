<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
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

    /**
     * Display a chemist's public profile.
     */
    public function chemistProfile(User $user): View
    {
        abort_unless($user->isChemist(), 404);

        $products = Product::where('user_id', $user->id)
            ->active()
            ->latest()
            ->paginate(12);

        return view('profile.chemist-public', compact('user', 'products'));
    }

    /**
     * Display a customer's public profile (limited view).
     */
    public function customerProfile(User $user): View
    {
        abort_unless($user->isCustomer(), 404);

        // Only allow chemists or admins to view customer profiles
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isChemist())) {
            abort(403, 'Unauthorized access to customer profile.');
        }

        return view('profile.customer-public', compact('user'));
    }
}
