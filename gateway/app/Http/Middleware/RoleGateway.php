<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleGateway
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $roleId = $request->attributes->get('role_id');
        $userId = $request->attributes->get('user_id');

        if (empty($roleId)) {
            return response()->json([
                'status' => 'error',
                'data' => null,
                'message' => 'Acceso denegado. No se pudo determinar el rol del usuario.',
            ], 401);
        }

        $isExpensesRoute = str_starts_with($request->path(), 'expenses');
        $isPost = $request->isMethod('post');
        $isGet = $request->isMethod('get');

        if ($isExpensesRoute && $isPost) {
            if ((int) $roleId !== 2) {
                return response()->json([
                    'status' => 'error',
                    'data' => null,
                    'message' => 'No tienes permisos para esta acción.',
                ], 403);
            }
        }

        if ($isExpensesRoute && $isGet) {
            if (! in_array((int) $roleId, [1, 2], true)) {
                return response()->json([
                    'status' => 'error',
                    'data' => null,
                    'message' => 'No tienes permisos para esta acción.',
                ], 403);
            }
            
            if ((int) $roleId === 2 && !empty($userId)) {
                $request->query->set('user_id', $userId);
            }
        }

        return $next($request);
    }
}
