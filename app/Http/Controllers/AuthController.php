<?php
namespace App\Http\Controllers;
use App\Models\{User,Vendor};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
class AuthController extends Controller {
    public function showLogin(){ return view('auth.login'); }
    public function login(Request $request){
        $data=$request->validate(['email'=>'required|email','password'=>'required']);
        if(!Auth::attempt($data)) return back()->withErrors(['email'=>'Invalid credentials.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect()->intended(match($request->user()->role){'admin'=>route('admin.dashboard'),'vendor'=>route('vendor.dashboard'),default=>route('home')});
    }
    public function showRegister(){ return view('auth.register'); }
    public function register(Request $request){
        $data=$request->validate(['name'=>'required|string|max:100','email'=>'required|email|unique:users','phone'=>'nullable|string|max:20','password'=>'required|min:8|confirmed']);
        $user=User::create($data+['role'=>'customer']);
        Auth::login($user); return redirect()->route('home');
    }
    public function showVendorRegister(){ return view('auth.vendor-register'); }
    public function vendorRegister(Request $request){
        $data=$request->validate([
            'name'=>'required|string|max:100','email'=>'required|email|unique:users','phone'=>'required|string|max:20',
            'password'=>'required|min:8|confirmed','shop_name'=>'required|string|max:100','address'=>'nullable|string|max:255',
        ]);
        $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone'],'password'=>$data['password'],'role'=>'vendor']);
        Vendor::create(['user_id'=>$user->id,'shop_name'=>$data['shop_name'],'slug'=>Str::slug($data['shop_name']).'-'.$user->id,
            'phone'=>$data['phone'],'address'=>$data['address']??null,'status'=>'pending',
            'commission_rate'=>config('shop.default_commission_rate')]);
        Auth::login($user);
        return redirect()->route('vendor.dashboard')->with('success','Shop registered. It is pending admin approval.');
    }
    public function logout(Request $request){ Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('home'); }
}
