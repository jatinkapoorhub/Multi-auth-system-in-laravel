<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Auth;
class RegistrationController extends Controller
{
    public function index(){
        return view('register.register');
    }
    public function registerForm(Request $request){
        if (Auth::check() && Auth::user()->isSuperAdmin()) {
            $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required|min:6|max:12',
            // 'file' => 'required',
            ]);
            User::create([
                'name' => ucwords($request->name),
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
            ]);
            return back()->with('success', 'User Register Successfully');
        }
        
        $request->validate([
        'name' => 'required',
        'email' => 'required|unique:users',
        'password' => 'required|min:6|max:12',
        'file' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);
        $path = null;
        if($request->hasFile('file')){
            $path = $request->file('file')->store('uploads', 'public');
        }
        User::create([
            'name' => ucwords($request->name),
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'file' => $path,
        ]);
         return back()->with('success', 'User Register Successfully');
    }
    public function loginpage(){
        return view('Login.login');
    }
    public function login(Request $request){
        $request->validate([
        'email' => 'required',
        'password' => 'required',
        ]);
    $user = User::where('email', $request->email)->first();
    if (!$user) {
        return back()->withErrors(['email' => 'Please Enter Correct Email Adrress'])->withInput();
        //  return back()->with('success', 'Email address not found')->withInput();
    }
    if (!\Hash::check($request->password, $user->password)) {
        return back()->withErrors(['password' => 'Please Enter Correct Password'])->withInput();
        // return back()->with('success', 'Incorrect password')->withInput();
    }
    if (Auth::attempt(['email' => $request->email, 'password' =>$request->password])) {
     return redirect()->intended('/dashboard');
    }
    // Auth::login($user);
    // return redirect()->intended('/home');
    }
    public function dashboard(){
        return view('dashboard.dashboard');
    }
    public function logout(){
    Auth::logout();
    return redirect('login')->with('success', 'You have been logged out.'); 
    }
    public function update(Request $request,User $user){
        $all_user = $user->getAllUsers();
        if (auth()->user()->isSuperAdmin() || auth()->user()->isManager()) {
            $query = User::where('role', '!=', 'super_admin');
        } else {
            $query = User::where('role', auth()->user()->role);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        $user = $query->latest()->paginate(5);
        return view('updaterole', compact('user','all_user'));
    }
    public function delete($id){
        $user = User::findOrFail($id);
        if($user){
        $user->delete(); 
        return redirect()->back()->with('success', 'User deleted successfully.');
        } 
        
    }
    public function updaterole(Request $request,$id){
        $user = User::findOrFail($id);
        if($user){
        $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        ]);
        return back()->with('success', 'User Role updated successfully');
        } 
        
    }
    public function multiple_user(Request $request){
        if (!$request->has('ids')) {
            return back()->with('success', 'No users selected');
        }
        User::whereIn('id', $request->ids)->delete();
        return back()->with('success', 'Selected users deleted successfully');
    }
}
