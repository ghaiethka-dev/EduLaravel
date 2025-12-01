<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use App\Models\User;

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
}
