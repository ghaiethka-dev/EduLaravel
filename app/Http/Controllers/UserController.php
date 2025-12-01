<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
public function store(StoreUserRequest $request)
{
    // استرجاع البيانات بعد التحقق
    $data = $request->validated();

    // تشفير كلمة المرور
    $data['password'] = bcrypt($data['password']);

    // رفع الصورة إذا تم إرسالها
    if ($request->hasFile('avatar')) {
        $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
    }

    // إنشاء المستخدم
    $user = User::create($data);

    // إرجاع رد
    return response()->json([
        'message' => 'User created successfully',
        'user'    => $user
    ], 201);
}


/////////////////////////////////Register Login Logout 

      public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)

         ]);

         return response()->json(['message'=>'user registered succecfuly'],201);
    }

    public function logIn(Request $request) {
         $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if(!Auth::attempt($request->only('email','password'))){
        return response()->json(['masage'=>'invaled'],401);}


        $user = User::where('email', $request->email)->FirstOrFail();
        $token=$user->createToken('auth_token')->plainTextToken;

         return response()->json(['message'=>'login succecfuly'
        ,'token'=>$token
        ],200);
    }


    public function logOut(Request $request) {

    $request->user()->currentAccessToken()->delete();
     return response()->json(['message'=>'logOut succecfuly'
        ],200);
    }
}
