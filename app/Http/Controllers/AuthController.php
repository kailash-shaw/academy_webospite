<?php

namespace App\Http\Controllers;

use App\Country;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use DB;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        if ($request->isMethod('post')) {

            $user_type = '';
            if ($request->has('user_type')) {
                $user_type = decodeC($request->input('user_type'));
                if ($user_type === 'user' || $user_type === 'parent') {
                    //
                } else {
                    $request->session()->flash('type', 'danger');
                    $request->session()->flash('msg', 'Wrong user type found.');
                    return back()->withInput();
                }
            } else {
                $request->session()->flash('type', 'danger');
                $request->session()->flash('msg', 'User type not found');
                return back()->withInput();
            }
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'cpassword', 'user_type');

            $user_data['password'] = bcrypt($user_data['password']);
            $user_data['helpful'] = $request->has('helpful') ? 1 : 0;
            $user_data['status'] = 1;

            $user = User::create($user_data);

            if ($user_type == 'parent') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }
            $request->session()->flash('msg', 'Your registration is successfully. You can login now.');
            $request->session()->flash('type', 'success');
            return redirect()->route('login');
        } else {
            $data = [];
            $data['country'] = Country::select('id', 'name')->get();
            if ($request->is('student-signup')) {
                $data['url'] = route('studentSignup');
                $data['user_type'] = encodeC('student');
            } else {
                $data['url'] = route('parentSignup');
                $data['user_type'] = encodeC('parent');
            }


            return view('csa.register2', $data);
        }
    }

    public function createAccount(Request $request)
    {
        return view('csa.register1');
    }

    public function registerValidation($request, $id = '')
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            'last_name' => ['string', 'min:1', 'max:10'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'required|min:8'
        ];
        $message = [
            //'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;
            // $remember_me = $request->has('remember') ? true : false;
            // if (Auth::guard('moderator')->attempt($credentials, $remember_me)) {

            if (Auth::attempt($credentials)) {
                $id = Auth::user()->id;
                $adminDaster = User::find($id);
                $adminDaster->last_signedin_date =  Carbon::now();
                $adminDaster->update();
                //dd(Auth::user()->getRoleNames(), Auth::user()->getAllPermissions());
                if (Auth::user()->hasRole('parent')) {
                    return redirect()->route('parent.dashboard');
                } else if (Auth::user()->hasRole('student')) {
                    return redirect()->route('student.dashboard');
                }
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid email or password.');
                return redirect('login')->withInput();
            }
        }
        return view('csa.login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:users'],
            'password' => 'required|min:6',
        ];
        $message = [];
        Validator::make($request->all(), $rules, $message)->validate();
    }



    public function forgotPassword(Request $request)
    {
        if ($request->isMethod('post')) {
            dd($request->all());
        }
        return view('csa.forgot_password');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect('login');
    }
}
