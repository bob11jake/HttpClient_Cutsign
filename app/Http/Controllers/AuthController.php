<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_URL', 'http://127.0.0.1:8000/api');
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Procesar registro de usuario
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        try {
            $response = Http::post($this->apiUrl . '/admin/auntentificaciones/register', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['token'])) {
                // Guardar token y usuario en sesión
                $request->session()->put('auth_token', $data['token']);
                $request->session()->put('auth_user', $data['user']);

                return redirect()->route('perfil.index')->with('success', '¡Registro exitoso! Bienvenido, ' . $data['user']['name']);
            }

            // Errores de validación de la API
            $errors = $data['errors'] ?? $data['message'] ?? 'Error al registrarse. Verifica los datos.';
            return back()->withInput()->with('error', is_array($errors) ? implode(' ', array_map(function($e) { return is_array($e) ? implode(' ', $e) : $e; }, $errors)) : $errors);

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'No se pudo conectar con la API. Asegúrate de que esté corriendo en el puerto 8000.');
        }
    }

    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Procesar inicio de sesión
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        try {
            $response = Http::post($this->apiUrl . '/admin/auntentificaciones/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['token'])) {
                $request->session()->put('auth_token', $data['token']);
                $request->session()->put('auth_user', $data['user']);

                return redirect()->route('perfil.index')->with('success', '¡Bienvenido de nuevo, ' . $data['user']['name'] . '!');
            }

            $message = $data['message'] ?? 'Credenciales incorrectas.';
            return back()->withInput()->with('error', $message);

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'No se pudo conectar con la API.');
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $token = $request->session()->get('auth_token');

        if ($token) {
            try {
                Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                ])->post($this->apiUrl . '/admin/auntentificaciones/logout');
            } catch (\Exception $e) {
                // Continuar aunque falle la API
            }
        }

        // Limpiar sesión de autenticación
        $request->session()->forget('auth_token');
        $request->session()->forget('auth_user');

        return redirect()->route('inicio')->with('success', 'Has cerrado sesión exitosamente.');
    }

    /**
     * Mostrar perfil del usuario
     */
    public function perfil(Request $request)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        // Obtener datos actualizados desde la API
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get($this->apiUrl . '/user');

            if ($response->successful()) {
                $user = $response->json();
                $request->session()->put('auth_user', $user);
            }
        } catch (\Exception $e) {
            // Usar datos de sesión si falla
        }

        return view('auth.perfil', compact('user'));
    }

    /**
     * Actualizar datos generales del perfil
     */
    public function actualizarPerfil(Request $request)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->put($this->apiUrl . '/perfil/actualizar', [
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Actualizar datos en sesión con los datos de la API
                $updatedUser = $data['user'] ?? $user;
                $updatedUser['name'] = $request->name;
                $updatedUser['email'] = $request->email;
                // Preservar imagen de perfil de la sesión
                if (isset($user['imagen_perfil'])) {
                    $updatedUser['imagen_perfil'] = $user['imagen_perfil'];
                }
                $request->session()->put('auth_user', $updatedUser);

                return redirect()->route('perfil.index')->with('success', 'Datos actualizados correctamente.');
            }

            $errorData = $response->json();
            $errorMsg = $errorData['message'] ?? 'Error al actualizar los datos.';
            return back()->with('error', $errorMsg);

        } catch (\Exception $e) {
            return back()->with('error', 'No se pudo conectar con la API.');
        }
    }

    /**
     * Actualizar contraseña
     */
    public function actualizarPassword(Request $request)
    {
        $token = $request->session()->get('auth_token');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->put($this->apiUrl . '/perfil/password', [
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation,
            ]);

            if ($response->successful()) {
                return redirect()->route('perfil.index')->with('success', 'Contraseña actualizada correctamente.');
            }

            $errorData = $response->json();
            $errorMsg = $errorData['message'] ?? 'Error al actualizar la contraseña.';
            return back()->with('error', $errorMsg);

        } catch (\Exception $e) {
            return back()->with('error', 'No se pudo conectar con la API.');
        }
    }

    /**
     * Actualizar imagen de perfil
     */
    public function actualizarImagen(Request $request)
    {
        $token = $request->session()->get('auth_token');
        $user = $request->session()->get('auth_user');

        if (!$token) {
            return redirect()->route('auth.login.form')->with('error', 'Debes iniciar sesión.');
        }

        $request->validate([
            'imagen_url' => 'required|url',
        ]);

        try {
            // Guardar URL de imagen en sesión (ya que el modelo User no tiene campo de imagen)
            $user['imagen_perfil'] = $request->imagen_url;
            $request->session()->put('auth_user', $user);

            return redirect()->route('perfil.index')->with('success', 'Imagen de perfil actualizada.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar la imagen.');
        }
    }
}
