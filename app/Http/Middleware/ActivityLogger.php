<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class ActivityLogger
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            // Jangan log request AJAX atau asset file
            if ($request->is('api/*') || $request->is('assets/*') || $request->ajax()) {
                return $response;
            }

            $user = Auth::user();

            $payload = null;
            if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
                $payload = json_encode($request->except(['password', 'password_confirmation', '_token', 'no_kartu']));
            }

            ActivityLog::create([
                'user_id'    => $user?->id,
                'method'     => $request->method(),
                'route'      => $request->route()?->getName(),
                'url'        => $request->fullUrl(),
                'ip'         => $request->ip(),
                'user_agent' => $request->userAgent(),
                'description'=> $this->getDescription($request),
                'payload'    => $payload,
            ]);
        } catch (\Exception $e) {
            // jangan ganggu request kalau gagal log
        }

        return $response;
    }

    private function getDescription(Request $request)
    {
        $route = $request->route()?->getName() ?? '';
        $route = strtolower($route);

        // Akses Halaman
        if (str_contains($route, 'index') ||
            str_contains($route, 'show') ||
            str_contains($route, 'create') ||
            str_contains($route, 'edit') ||
            str_contains($route, 'masuk') ||
            str_contains($route, 'keluar') ||
            str_contains($route, 'penjualan')) {
            return "Mengakses halaman";
        }

        // Menambahkan data
        if (str_contains($route, 'store') || str_contains($route, 'storeMasuk')) {
            return "Menambahkan data";
        }

        // Mengupdate data
        if (str_contains($route, 'update')) {
            return "Mengupdate data";
        }

        // Menghapus data
        if (str_contains($route, 'destroy') ||
            str_contains($route, 'delete')) {
            return "Menghapus data";
        }

        // Mencetak Struk
        if (str_contains($route, 'cetak')) {
            return "Mencetak struk";
        }

        // Export data
        if (str_contains($route, 'pdf') ||
            str_contains($route, 'excel')) {
            return "Export data";
        }

        // Fallback ke method HTTP jika tidak ada di atas
        switch ($request->method()) {
            case 'POST':
                return "Menambahkan data";
            case 'PUT':
                return "Mengupdate data";
            case 'PATCH':
                return "Mengupdate data";
            case 'DELETE':
                return "Menghapus data";
        }

        return "Mengakses halaman";
    }

}

