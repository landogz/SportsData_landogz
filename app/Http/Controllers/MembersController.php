<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\DB; // Import the DB facade

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class MembersController extends Controller
{
   
    
    public function member()
    {
        if(Auth::check())
        {
        return view('auth.members.members');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function memberprofile()
    {
        if(Auth::check())
        {
        return view('auth.members.profile');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function subscriptions()
    {
        if(Auth::check())
        {
        return view('auth.members.subscriptions');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function orders()
    {
        if(Auth::check())
        {
        return view('auth.members.orders');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function memberships()
    {
        if(Auth::check())
        {
        return view('auth.members.membership');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function promo()
    {
        if(Auth::check())
        {
        return view('auth.members.promo');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

    public function token()
    {
        if(Auth::check())
        {
        return view('auth.members.token');
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 


    public function update(Request $request)
    {
        
        // Validate incoming data
        $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'current_password' => 'nullable|string|min:8',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);
    
        // Update user profile
        $user = auth()->user();
        $user->name = $request->fullName;
        $user->email = $request->email;
    
        // Update profile image only if a new image is uploaded
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageData = base64_encode(file_get_contents($image));
            $user->image = $imageData;
        }
    
        // Update password if provided and current password matches
        if ($request->filled('current_password') && Hash::check($request->current_password, $user->password)) {
            $request->validate([
                'new_password' => 'required|string|min:8|confirmed',  // Password must be confirmed
            ]);
            $user->password = Hash::make($request->new_password);
        } else if ($request->filled('current_password')) {
            // If current password is provided but doesn't match, throw an error
            return response()->json([
                'success' => false,
                'message' => 'The current password is incorrect.'
            ]);
        }
    
        // Save the changes
        $user->save();
    
        // Send success response
        return response()->json([
            'success' => true,
            'profile_image' => 'data:image/png;base64,' . $user->image // Base64 image
        ]);
    }
    

}
