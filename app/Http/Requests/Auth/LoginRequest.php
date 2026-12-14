<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login_as' => ['required', 'string', Rule::in(['admin', 'staff'])],
            'email' => ['exclude_unless:login_as,admin', 'required', 'string', 'email'],
            'staff_id' => ['exclude_unless:login_as,staff', 'required', 'integer', 'exists:users,id'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $loginAs = $this->string('login_as')->toString();
        $email = $loginAs === 'staff'
            ? User::query()
                ->whereKey($this->input('staff_id'))
                ->where('role', 'staff')
                ->where('is_active', true)
                ->value('email')
            : $this->input('email');

        if (! Auth::attempt([
            'email' => $email,
            'password' => $this->input('password'),
            'role' => $loginAs,
            'is_active' => true,
        ], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'password' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'password' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        $loginAs = $this->input('login_as', '');
        $identity = $loginAs === 'staff'
            ? $this->input('staff_id', '')
            : $this->input('email', '');
        $identity = is_scalar($identity) ? (string) $identity : '';

        return Str::transliterate(Str::lower($loginAs.'|'.$identity.'|'.$this->ip()));
    }
}
