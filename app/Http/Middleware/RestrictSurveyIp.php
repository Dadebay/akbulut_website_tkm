<?php

namespace App\Http\Middleware;

use App\Models\SurveySetting;
use Closure;
use Illuminate\Http\Request;

class RestrictSurveyIp
{
    /**
     * Anket üçin rugsat berilen IP/tor sanawyny admin panelden (survey_settings
     * tablosy) okaýar -- .env-i üýtgetmek üçin serwere girmek gerek dal.
     * Diger tum IP'ler icin sayfa yokmus gibi 404 doner.
     */
    public function handle(Request $request, Closure $next)
    {
        $allowedSubnets = array_filter(array_map('trim', explode(',', SurveySetting::allowedSubnets())));

        $ip = $request->ip();

        foreach ($allowedSubnets as $subnet) {
            if ($this->ipInSubnet($ip, $subnet)) {
                return $next($request);
            }
        }

        abort(404);
    }

    private function ipInSubnet(string $ip, string $subnet): bool
    {
        if (!str_contains($subnet, '/')) {
            return $ip === $subnet;
        }

        [$subnetIp, $maskBits] = array_pad(explode('/', $subnet, 2), 2, '');
        $subnetIp = trim($subnetIp);
        $maskBits = trim($maskBits);

        // Nadogry ýazylan setir (IPv6, '/33', '/' ýok bolsa we s.m.) programmany
        // ýatyrmaz -- diňe bu ýazgy laýyk gelmedik hasap edilýär.
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
            || !filter_var($subnetIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
            || !ctype_digit($maskBits)) {
            return false;
        }

        $maskBits = (int) $maskBits;

        if ($maskBits > 32) {
            return false;
        }

        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnetIp);

        $mask = $maskBits === 0 ? 0 : (-1 << (32 - $maskBits));

        return ($ipLong & $mask) === ($subnetLong & $mask);
    }
}
