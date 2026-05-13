<?php


use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\TemaController;
use App\Http\Controllers\ContenidoController;
use App\Http\Controllers\NodoController;
use App\Http\Controllers\ProgresoController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

// ============================================
// RUTAS DEL SITIO WEB CLIENTE (Actividad 23)
// ============================================

// Página de Inicio
Route::get('/', [PaginasController::class, 'inicio'])->name('inicio');

// Página Nosotros
Route::get('/nosotros', [PaginasController::class, 'nosotros'])->name('nosotros');

// Página Contacto
Route::get('/contacto', [PaginasController::class, 'contacto'])->name('contacto');

// Catálogo de Productos (consume API sin token)
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

// Detalle de Producto
Route::get('/catalogo/{id}', [CatalogoController::class, 'show'])->name('catalogo.show');

// ============================================
// RUTAS DEL CARRITO DE COMPRAS (Actividad 24)
// Gestionado con sesiones del cliente
// ============================================

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::put('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::delete('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');


// ============================================
// RUTAS DE AUTENTICACIÓN (Actividad 25)
// Gestión de usuarios con token via API
// ============================================

// Registro
Route::get('/registro', [AuthController::class, 'showRegister'])->name('auth.register.form');
Route::post('/registro', [AuthController::class, 'register'])->name('auth.register');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login.form');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Perfil (requiere sesión con token)
Route::get('/perfil', [AuthController::class, 'perfil'])->name('perfil.index');
Route::put('/perfil/actualizar', [AuthController::class, 'actualizarPerfil'])->name('perfil.actualizar');
Route::put('/perfil/password', [AuthController::class, 'actualizarPassword'])->name('perfil.password');
Route::put('/perfil/imagen', [AuthController::class, 'actualizarImagen'])->name('perfil.imagen');


// ============================================
// RUTAS DE PEDIDOS (Actividad 26)
// Gestión de pedidos del usuario via API
// ============================================

Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
Route::get('/pedidos/{id}', [PedidoController::class, 'show'])->name('pedidos.show');
Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
Route::post('/pedidos/{id}/pagar', [PedidoController::class, 'procesarPago'])->name('pedidos.pagar');
Route::post('/pedidos/cancelar/{id}', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');


// ============================================
// RUTAS CRUD EXISTENTES (HttpClient)
// ============================================

// Rutas para el CRUD de Usuarios
Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');


// Rutas para Temas
Route::get('/temas', [TemaController::class, 'index'])->name('temas.index');
Route::post('/temas', [TemaController::class, 'store'])->name('temas.store');
Route::delete('/temas/{id}', [TemaController::class, 'destroy'])->name('temas.destroy');
Route::get('/temas/{id}/edit', [TemaController::class, 'edit'])->name('temas.edit');
Route::put('/temas/{id}', [TemaController::class, 'update'])->name('temas.update');

// Rutas para Contenidos
Route::get('/contenidos', [ContenidoController::class, 'index'])->name('contenidos.index');
Route::post('/contenidos', [ContenidoController::class, 'store'])->name('contenidos.store');
Route::delete('/contenidos/{id}', [ContenidoController::class, 'destroy'])->name('contenidos.destroy');
Route::put('/contenidos/{id}', [ContenidoController::class, 'update'])->name('contenidos.update');

// Rutas para Nodos
Route::get('/nodos', [NodoController::class, 'index'])->name('nodos.index');
Route::post('/nodos', [NodoController::class, 'store'])->name('nodos.store');
Route::put('/nodos/{id}', [NodoController::class, 'update'])->name('nodos.update');
Route::delete('/nodos/{id}', [NodoController::class, 'destroy'])->name('nodos.destroy');

// Rutas para Progresos
Route::get('/progresos', [ProgresoController::class, 'index'])->name('progresos.index');
Route::post('/progresos', [ProgresoController::class, 'store'])->name('progresos.store');
Route::put('/progresos/{id}', [ProgresoController::class, 'update'])->name('progresos.update');
Route::delete('/progresos/{id}', [ProgresoController::class, 'destroy'])->name('progresos.destroy');