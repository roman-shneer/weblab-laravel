<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;


class AuthController extends Controller
{
    public function __construct(

    ) {
    }

    //login user
    public function loginApi(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {            
            $request->session()->regenerate();            
            return response()->json([
                'status' => true,
                'message' => 'Logged in successfully',
                'user' => Auth::user(),
                'redirect_url' => '/'
            ], 200);

        }
        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
            'status' => false
        ]);
    }



    //register user     
    public function registerApi(Request $request)
    {

        // 1.validation
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. user creating
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. try authenticate        
        if (Auth::attempt($credentials, false)) {            
            $request->session()->regenerate();            
            return redirect()->back()->with('result', true);

        }

        return redirect()->back()->with('result', true);
    }



    public function resetApi(Request $request)
    {
        // 1. email validation
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        //sending link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // 3. check result
        if ($status === Password::RESET_LINK_SENT) {            
            return response()->json([
                'status' => true,
                'message' => 'Email sent',
                'redirect_url' => '/' 
            ], 200);
        }

       
        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }


    public function passwordUpdate(Request $request)
    {
       
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ]);
                $user->save();
                Auth::login($user);
                request()->session()->regenerate();
            }
        );

       
        if ($status === Password::PASSWORD_RESET) {
           
            return response()->json([
                'status' => true,
                'message' => 'Password changed successfully',
                'redirect_url' => '/'
            ], 200);
        }

      
        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }


    public function logout(Request $request)
    {      
        Auth::logout();        
        $request->session()->invalidate();     
        $request->session()->regenerateToken();
     
        if ($request->wantsJson()) {
            return response()->json(['status' => true, 'message' => 'Logged out']);
        }

        return redirect('/');
    }
}

