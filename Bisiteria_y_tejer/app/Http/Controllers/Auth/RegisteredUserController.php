<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Mostrar la vista de registro.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registrar un nuevo usuario.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {

        $request->validate([

            'name' => [
                'required',
                'string',
                'min:5',
                'max:80',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/'
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'phone' => [
                'required',
                'digits:10',
                'unique:users,phone'
            ],

            'department' => [
                'required',
                'string',
                'max:80'
            ],

            'city' => [
                'required',
                'string',
                'max:80'
            ],

            'address' => [
                'required',
                'string',
                'min:10',
                'max:150'
            ],

            'password' => [
                'required',
                'confirmed',

                Rules\Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],

        ],[

            'name.regex' => 'El nombre solo puede contener letras.',

            'phone.digits' => 'El teléfono debe tener exactamente 10 dígitos.',

            'phone.unique' => 'Ese teléfono ya está registrado.',

            'email.unique' => 'Ese correo ya está registrado.',

        ]);

        $codigo = random_int(100000,999999);

        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'department' => $request->department,

            'city' => $request->city,

            'address' => $request->address,

            'verification_code' => $codigo,

            'is_verified' => false,

            'password' => Hash::make($request->password),

        ]);

        event(new Registered($user));

        // Más adelante aquí enviaremos el correo con el código.

        return redirect()->route('login')
            ->with('status','Tu cuenta fue creada correctamente. Revisa tu correo para verificarla.');

    }
}