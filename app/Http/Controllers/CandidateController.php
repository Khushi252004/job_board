<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CandidateController extends Controller
{
    //

    // public function index(){
    //      return view('dashboard');
    // }
    public function login(){
         return view('auth.login');
    }
    
    //This method will authenticate user
    public function authenticate(Request $request){
        $validator = Validator::make($request->all(),[
            'login' => 'required', // 'email'=>'required|email',
            'password'=>'required',
        ],[
            'login.required' => 'Please enter your email address or phone number.',
            'password.required' => 'Please enter your password.',
        ]);

        $validator->after(function ($v) use ($request) {
        $login = (string) $request->input('login');
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $emailCheck = Validator::make(['login' => $login], [
                'login' => 'email:rfc,dns'
            ]);

            if ($emailCheck->fails()) {
                $v->errors()->add('login', 'Please enter a valid email address.');
            }

        // Else treat as phone and require exactly 10 digits
        } else {
            if (!preg_match('/^[0-9]{10}$/', $login)) {
                $v->errors()->add('login', 'Please enter a valid 10-digit phone number (digits only).');
            }
        }
    });

         if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
          $loginInput = $request->input('login');
          $password = $request->input('password');

          // Check if input is an email or phone number
          $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

         if (Auth::attempt([$fieldType => $loginInput, 'password' => $password])) {
            $user = Auth::user();

            switch ($user->role) {
                case 'admin': return redirect()->route('admin.dashboard');
                case 'employer': return redirect()->route('dashboard');
                default: return redirect()->route('dashboard');
            }
        }

        return back()->withErrors(['login' => 'Email/phone or password is incorrect.'])->withInput();
    }
    
    
    // Candidate Registration
    public function Candidateregister(){
         return view('candidate.register');
    }

    public function processRegisterCandidate(Request $request){
        
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>['required','string','email:rfc,dns','regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/','unique:users,email'],
            'phone' => ['required', 'string', 'max:10', 'unique:users','regex:/^[0-9]{10}$/'],
            'password'=>'required|confirmed|min:5',
            'password_confirmation'=>'required',
        ],[
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (must contain @ and gmail.com).',
            'email.regex' => 'Only Gmail addresses ending with @gmail.com are allowed.',
            'email.unique' => 'This email is already registered.',

            'phone.required' => 'Please enter your phone number.',
            'phone.max' => 'Phone number must be exactly 10 digits.',
            'phone.regex' => 'Phone number can only contain digits.',

        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        if($validator->passes()){
            // here user = candidate
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email; 
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->role = 'candidate';
            $user->save();
            return redirect()->route('login')->with('success','you have successfully registered ');

        } 
        else{
            return redirect()->route('candidate.register')->withInput()->withErrors($validator);
        }
         Auth::login($user);

        return redirect()->route('candidate.dashboard');
    }

    
    // Employer Registration
    public function showEmployerRegister() {
        return view('employer.register');
    }

    public function registerEmployer(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => ['required','string','max:10','unique:users','regex:/^[0-9]{10}$/'],
            'password' => 'required|confirmed|min:5',
            'password_confirmation' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'employer'
            
        ]);
            return redirect()->route('login')->with('success','you have successfully registered ');

        Auth::login($user);
 
        return redirect()->route('employer.dashboard');
    }

    //logout
    // public function logout(){
    //     Auth::logout();
    //         return redirect()->route('auth.login');
    // }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }

    //new password
     public function newpasswordcreate($email, $role = null){
          return view('newpasswordcreate', compact('email', 'role'));
    }

    public function newpasswordprocess(Request $request){
        $validator = Validator::make($request->all(), [
           'email' => 'required|email',
           'password' => 'required|confirmed|min:5',
        ]);

        if ($validator->fails()) {
           return redirect()->back()->withErrors($validator)->withInput();
        }
        // $user = User::where('email', $request->email)->where('role', 'candidate')->first();
         $user = User::where('email', $request->email)->first();

        if ($user) {
           $user->password = Hash::make($request->password);
           $user->save();
           return redirect()->route('auth.login')->with('success', 'You have successfully changed your password.');
        } 
        else {
           return redirect()->back()->with('error', 'User not found.');
        }
    }
   

    //forgot password
    public function forgotpassword(){
         return view('forgot_password');
    }

    public function forgotprocess(Request $request){
        $validator = Validator::make($request->all(),[
            'email'=>'required|email'
        ]);
         //$user = User::where('email', $request->email)->where('role', 'candidate')->first();
        $user = User::where('email', $request->email)->first();
        if($validator->passes()){
           if ($user) {
             // Email found in database
             return redirect()->route('newpasswordcreate', ['email' => $request->email,'role' => $user->role])->with('success', 'Email exists. Proceed to reset password.');
           }
           else{
                return redirect()->route('forgotpassword')->with('error','Email is incorrect.');
             }
        } 
        else{
            return redirect()->route('register')->withInput()->withErrors($validator);
        }
    }
    
    
}
