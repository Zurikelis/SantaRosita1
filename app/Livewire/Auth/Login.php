<?php

namespace App\Livewire\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;



#[Layout('components.layouts.auth')]
class Login extends Component
{
    #[Validate('required|string|email', message: 'El correo electrónico es obligatorio')]
    public string $email = '';

    #[Validate('required|string', message: 'La contraseña es obligatoria')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        try {
            $this->validate();
            $this->ensureIsNotRateLimited();

            // Buscar usuario por email
            $user = \App\Models\User::where('email', $this->email)->first();

            // Verificar si el usuario existe y está activo
            if (!$user) {
                throw ValidationException::withMessages([
                    'email' => 'Esta cuenta no existe.',
                ]);
            }

            if ($user->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'email' => 'Tu cuenta está inactiva. Contacta al administrador.',
                ]);
            }

            if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'email' => 'El correo o la contraseña son incorrectos.',
                ]);
            }

            RateLimiter::clear($this->throttleKey());
            Session::regenerate();

            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

        } catch (ValidationException $e) {
            // Esto asegura que los mensajes de error se muestren correctamente
            throw $e;
        } catch (\Exception $e) {
            // Manejo de otros errores inesperados
            $this->addError('email', 'Ocurrió un error inesperado. Por favor intenta nuevamente.');
        }
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}