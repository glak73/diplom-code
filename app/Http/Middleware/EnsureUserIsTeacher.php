<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTeacher
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Проверяем, авторизован ли пользователь
        if (!auth()->check()) {
            return redirect()->route('login'); // Перенаправляем на страницу входа, если пользователь не авторизован
        }

        // Проверяем, имеет ли пользователь роль "teacher"
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Доступ запрещен'); // Возвращаем ошибку 403, если роль не "teacher"
        }

        // Если проверка пройдена, продолжаем выполнение запроса
        return $next($request);
    }
}
