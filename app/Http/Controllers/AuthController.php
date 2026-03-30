<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;


class AuthController extends Controller
{
    public function __construct(

    ) {
    }



    //login user
    public function loginApi(Request $request)
    {
        // 1. Валидация данных
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Попытка аутентификации
        // 'remember' берется из вашего v-model="form.remember" во Vue
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Регенерация сессии для защиты от фиксации сессии
            $request->session()->regenerate();

            // Редирект на главную или туда, куда шел пользователь
            //return redirect()->back()->with('status', true);
            // Возвращаем успешный статус и данные (если нужны)
            return response()->json([
                'status' => true,
                'message' => 'Logged in successfully',
                'user' => Auth::user(),
                'redirect_url' => '/' // Можно передать для JS
            ], 200);

        }
        //return redirect()->back()->with('status', false);
        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
            'status' => false
        ]);
    }



    //register user     
    public function registerApi(Request $request)
    {

        // 1. Валидация
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Создание пользователя
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Попытка аутентификации
        // 'remember' берется из вашего v-model="form.remember" во Vue
        if (Auth::attempt($credentials, false)) {
            // Регенерация сессии для защиты от фиксации сессии
            $request->session()->regenerate();
            // Редирект на главную или туда, куда шел пользователь
            return redirect()->back()->with('result', true);

        }

        // 3. Аутентификация
        #Auth::login($user);

        // 4. Регенерация сессии (как в логине)
        #$request->session()->regenerate();

        // 5. Возврат назад с флагом результата
        return redirect()->back()->with('result', true);
    }



    public function resetApi(Request $request)
    {
        // 1. Валидация email
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // 2. Отправка ссылки через встроенный брокер Laravel
        // Он сам создаст токен и отправит стандартное уведомление
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // 3. Проверка результата
        if ($status === Password::RESET_LINK_SENT) {
            // Если всё ок, возвращаем назад с сообщением об успехе
            //return back()->with('status', __($status));
            return response()->json([
                'status' => true,
                'message' => 'Email sent',
                'redirect_url' => '/' // Можно передать для JS
            ], 200);
        }

        // Если что-то пошло не так (например, слишком частые запросы)
        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }


    public function passwordUpdate(Request $request)
    {
        // 1. Валидация данных
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Сброс пароля через встроенный брокер Laravel
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ]);
                $user->save();
                Auth::login($user);
                request()->session()->regenerate();
            }
        );

        // 3. Проверка результата
        if ($status === Password::PASSWORD_RESET) {
            // Если всё ок, возвращаем успешный статус
            return response()->json([
                'status' => true,
                'message' => 'Password changed successfully',
                'redirect_url' => '/' // Можно передать для JS
            ], 200);
        }

        // Если что-то пошло не так
        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }


    public function logout(Request $request)
    {
        // 1. Выход пользователя
        Auth::logout();

        // 2. Инвалидация сессии (делает текущий ID сессии недействительным)
        $request->session()->invalidate();

        // 3. Регенерация CSRF-токена (защита от повторного использования токена)
        $request->session()->regenerateToken();

        // 4. Ответ для Inertia или JSON
        if ($request->wantsJson()) {
            return response()->json(['status' => true, 'message' => 'Logged out']);
        }

        return redirect('/'); // Редирект на главную
    }
}

