<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Symfony\Component\HttpFoundation\Response;

class CheckRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the current route action
        $action = $request->route()->getActionMethod();

        $path = explode('.', $request->route()->getName())[0];

        if ($path == 'reports') {
            $path = explode('.', $request->route()->getName())[1];
            if ($path == 'stock-adjustments') {
                $path = substr($path, 0, -1);
            }

            $path = $path . '-reports';
            // $permission = $path . '-reports';
        }

        $permission = $this->getPermission($action, $path);

        if (!Permission::where('name', $permission)->exists()) {
            return abort(403, "You are not authorized to access this area.");
        }

        if (!Auth::user()->hasPermissionTo($permission)) {
            abort(403);
        }

        return $next($request);
    }

    private function getPermission($act, $path = "")
    {

        if ($act == 'create' || $act == 'store') {
            return 'create_' . $path;
        } else if ($act == 'index' || $act == 'show' || str_contains($act, 'export')) {
            return 'view_' . $path;
        } else if ($act == 'edit' || $act == 'update') {
            return 'update_' . $path;
        } else if ($act == 'delete' || $act == 'destroy') {
            return 'delete_' . $path;
        } else if ($act == 'approve' || $act == 'approval') {
            return 'approval_' . $path;
        } else if ($act == 'cancel' || $act == 'draft') {
            return 'cancel_' . $path;
        } else {
            return '';
        }
    }
}
