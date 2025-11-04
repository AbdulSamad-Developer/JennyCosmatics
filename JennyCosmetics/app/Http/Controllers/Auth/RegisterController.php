<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'address' => ['required', 'string'],
            'cell_phone' => ['required', 'string'],
            'work_phone' => ['nullable', 'string'],
            'date_of_birth' => ['required', 'date'],
            'category' => ['required', 'in:regular,premium,vip'],
            'remarks' => ['nullable', 'string'],
        ]);
    }
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'address' => $data['address'],
            'cell_phone' => $data['cell_phone'],
            'work_phone' => $data['work_phone'] ?? null,
            'date_of_birth' => $data['date_of_birth'],
            'category' => $data['category'],
            'remarks' => $data['remarks'] ?? null,
        ]);
    }
}