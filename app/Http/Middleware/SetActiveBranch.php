<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->is_active) {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun Anda dinonaktifkan.',
                ]);
        }

        // Owner: pilih cabang aktif pertama jika belum ada session
        if ($user->isOwner()) {
            if (!session()->has('active_branch_id')) {
                $first = Branch::where('is_active', true)->first();

                if ($first) {
                    session([
                        'active_branch_id' => $first->id,
                    ]);
                }
            }
        } else {
            // Ambil seluruh cabang yang boleh diakses pengguna
            $allowed = $user->branches()
                ->where('branches.is_active', true)
                ->pluck('branches.id')
                ->all();

            if (empty($allowed)) {
                abort(403, 'Anda belum ditugaskan ke cabang mana pun.');
            }

            $activeId = session('active_branch_id');

            // Jika cabang aktif tidak sesuai hak akses, gunakan cabang default
            if (
                !$activeId ||
                !in_array((int) $activeId, $allowed, true)
            ) {
                $default = $user->branches()
                    ->where('branches.is_active', true)
                    ->wherePivot('is_default', true)
                    ->first()
                    ?? $user->branches()
                        ->where('branches.is_active', true)
                        ->first();

                session([
                    'active_branch_id' => $default->id,
                ]);
            }
        }

        return $next($request);
    }
}
