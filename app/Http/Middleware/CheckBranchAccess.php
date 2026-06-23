<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBranchAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $branchId = $request->route('branch') ?? $request->route('id') ?? $request->input('branch_id');

        if ($user->isHrd()) {
            return $next($request);
        }

        if ($branchId && $branchId != $user->branch_id) {
            abort(403, 'Anda tidak memiliki akses ke cabang lain.');
        }

        return $next($request);
    }
}
