<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Procesar el inicio de sesión validando las credenciales
     * contra los usuarios almacenados en la base de datos.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'clave' => ['required', 'string'],
        ], [
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'clave.required' => 'La clave es obligatoria.',
        ]);

        $usuario = Usuario::where('correo', $credentials['correo'])->first();

        if ($usuario && Hash::check($credentials['clave'], $usuario->clave)) {
            $request->session()->put('usuario_autenticado', [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
            ]);
            $request->session()->regenerate();

            return redirect()
                ->intended('/proyectos')
                ->with('success', 'Bienvenido/a, ' . $usuario->nombre . '.');
        }

        return back()
            ->withErrors(['correo' => 'El correo o la clave son incorrectos.'])
            ->onlyInput('correo');
    }

    /**
     * Mostrar el formulario de registro.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Registrar un nuevo usuario cifrando la clave antes de guardarla.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuarios,correo'],
            'clave' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
            'correo.unique' => 'Ese correo ya se encuentra registrado.',
            'clave.required' => 'La clave es obligatoria.',
            'clave.min' => 'La clave debe tener al menos 8 caracteres.',
            'clave.confirmed' => 'La confirmación de la clave no coincide.',
        ]);

        Usuario::create([
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
            'clave' => Hash::make($validated['clave']),
        ]);

        return redirect('/login')->with('success', 'Usuario registrado exitosamente. Ahora puedes iniciar sesión.');
    }

    /**
     * Cerrar la sesión del usuario autenticado.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('usuario_autenticado');
        $request->session()->regenerate();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }
}
