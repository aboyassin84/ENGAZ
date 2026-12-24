<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private int|false|null $userId = false;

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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string'], // الحقل موجود بالفعل وصحيح
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['id' => $this->userId() ?? 0, 'password' => $this->input('password')], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => trans('auth.failed'), // تغيير من 'email' إلى 'login'
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * صاحب الحساب حسب البريد أو الاسم الإنجليزي أو العربي.
     * المطابقة التامة أولاً، ثم المتساهلة مع فروق الكتابة. الاسم المشترك بين حسابين لا يُقبل.
     */
    private function userId(): ?int
    {
        if ($this->userId !== false) {
            return $this->userId;
        }

        $users = User::query()->toBase()->get(['id', 'name', 'name_ar', 'email']);
        $exact = fn ($value) => Str::lower(trim((string) $value));
        $login = (string) $this->input('login');

        foreach ([['email', $exact], ['name', $exact], ['name_ar', $exact], ['name', self::simplify(...)], ['name_ar', self::simplify(...)]] as [$field, $clean]) {
            $wanted = $clean($login);
            $matches = $wanted === '' ? collect() : $users->filter(fn ($user) => $clean($user->$field ?? null) === $wanted);

            if ($matches->isNotEmpty()) {
                return $this->userId = $matches->count() === 1 ? (int) $matches->first()->id : null;
            }
        }

        return $this->userId = null;
    }

    /**
     * توحيد فروق الكتابة: المسافات والرموز والتشكيل والتطويل، وأ/ا، وة/ه، وى/ي، والأرقام العربية.
     */
    private static function simplify(?string $value): string
    {
        $value = strtr(Str::lower((string) $value), [
            'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ة' => 'ه', 'ى' => 'ي', 'ـ' => '',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);

        return (string) preg_replace('/[^\p{L}\p{N}]+/u', '', $value);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [ // تغيير من 'email' إلى 'login'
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
        // الحد للحساب نفسه، فلا يتضاعف عدد المحاولات بتبديل البريد والاسمين
        $account = $this->userId() ?? Str::transliterate(Str::lower($this->input('login')));

        return $account . '|' . $this->ip();
    }
}