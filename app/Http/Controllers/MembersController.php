<?php

namespace App\Http\Controllers;

use App\Services\MemberCenter\MemberCenterService;
use App\Services\MemberEmailSettings\MemberEmailSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MembersController extends Controller
{
    public function __construct(
        protected MemberCenterService $memberCenter,
        protected MemberEmailSettingsService $emailSettings
    ) {
    }

    public function member(): View
    {
        return view('auth.members.members', [
            'page' => $this->memberCenter->dashboard(Auth::user()),
        ]);
    }

    public function memberprofile(): View
    {
        $user = Auth::user();

        return view('auth.members.profile', [
            'page' => [
                'user' => $this->memberCenter->dashboard($user)['user'],
            ],
            'receiveMarqueeEmail' => $this->emailSettings->status($user)['receive_marquee_email'],
        ]);
    }

    public function subscriptions(Request $request): View
    {
        $plan = $request->query('plan');
        $sport = $request->query('sport');

        return view('auth.members.subscriptions', [
            'page' => $this->memberCenter->subscriptionsPage(
                Auth::user(),
                is_string($plan) ? $plan : null,
                is_string($sport) ? $sport : null
            ),
        ]);
    }

    public function orders(): View
    {
        return view('auth.members.orders', [
            'page' => $this->memberCenter->ordersPage(Auth::user()),
        ]);
    }

    public function memberships(): View
    {
        return view('auth.members.membership', [
            'page' => $this->memberCenter->membershipPage(Auth::user()),
        ]);
    }

    public function promo(): View
    {
        return view('auth.members.promo', [
            'page' => $this->memberCenter->promoPage(),
        ]);
    }

    public function token(): View
    {
        return view('auth.members.token', [
            'page' => $this->memberCenter->tokenPage(Auth::user()),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'current_password' => 'nullable|string|min:8',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = auth()->user();
        $oldEmail = (string) $user->email;
        $user->name = $request->fullName;
        $user->email = $request->email;

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageData = base64_encode(file_get_contents($image));
            $user->image = $imageData;
        }

        if ($request->filled('current_password') && Hash::check($request->current_password, $user->password)) {
            $request->validate([
                'new_password' => 'required|string|min:8|confirmed',
            ]);
            $user->password = Hash::make($request->new_password);
        } elseif ($request->filled('current_password')) {
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'The current password is incorrect.',
            ], 422);
        }

        $user->save();
        $this->emailSettings->syncEmailChange($oldEmail, $user);

        return response()->json([
            'status' => true,
            'success' => true,
            'message' => 'Profile updated successfully.',
            'profile_image' => $user->image ? ('data:image/png;base64,' . $user->image) : null,
        ]);
    }
}
