<?php

namespace App\Http\Controllers;

use App\Models\SurveySetting;
use Illuminate\Http\Request;

class SurveySettingsController extends Controller
{
    public function index()
    {
        $allowedSubnets = SurveySetting::allowedSubnets();

        return view('admin.survey.settings.index', compact('allowedSubnets'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'allowed_subnets' => ['required', 'string', 'max:500', function ($attribute, $value, $fail) {
                $entries = array_filter(array_map('trim', explode(',', $value)));

                if (empty($entries)) {
                    $fail('Iň azyndan bir IP ýa-da tor girizmeli.');

                    return;
                }

                foreach ($entries as $entry) {
                    if (!$this->isValidIpOrCidr($entry)) {
                        $fail("Nädogry IP/tor: {$entry}. Mysal: 172.16.14.0/24 ýa-da 172.16.14.5");

                        return;
                    }
                }
            }],
        ]);

        SurveySetting::updateAllowedSubnets($validated['allowed_subnets']);

        return redirect()->route('survey-settings.index')
            ->with('success', 'Rugsat berilen IP/tor sanawy täzelendi.');
    }

    private function isValidIpOrCidr(string $entry): bool
    {
        if (!str_contains($entry, '/')) {
            return (bool) filter_var($entry, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
        }

        [$ip, $maskBits] = explode('/', $entry, 2);

        return filter_var(trim($ip), FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
            && ctype_digit(trim($maskBits))
            && (int) trim($maskBits) <= 32;
    }
}
