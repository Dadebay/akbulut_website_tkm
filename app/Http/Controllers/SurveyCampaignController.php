<?php

namespace App\Http\Controllers;

use App\Models\SurveyCampaign;
use Illuminate\Http\Request;

class SurveyCampaignController extends Controller
{
    public function index()
    {
        $campaigns = SurveyCampaign::withCount(['questions', 'responses'])
            ->orderByDesc('id')
            ->get();

        return view('admin.survey.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.survey.campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        SurveyCampaign::create($validated);

        return redirect()->route('survey-campaigns.index')->with('success', 'Kampaniýa döredildi');
    }

    public function edit(SurveyCampaign $surveyCampaign)
    {
        return view('admin.survey.campaigns.edit', ['campaign' => $surveyCampaign]);
    }

    public function update(Request $request, SurveyCampaign $surveyCampaign)
    {
        $validated = $this->validated($request);

        $surveyCampaign->update($validated);

        return redirect()->route('survey-campaigns.index')->with('success', 'Kampaniýa üýtgedildi');
    }

    public function destroy(SurveyCampaign $surveyCampaign)
    {
        $surveyCampaign->delete();

        return redirect()->route('survey-campaigns.index')->with('success', 'Kampaniýa pozuldy');
    }

    public function activate(SurveyCampaign $surveyCampaign)
    {
        $surveyCampaign->activateExclusively();

        return redirect()->route('survey-campaigns.index')
            ->with('success', "\"{$surveyCampaign->name}\" aktiw edildi. Beýleki ähli kampaniýalar passiw edildi.");
    }

    public function deactivate(SurveyCampaign $surveyCampaign)
    {
        $surveyCampaign->update(['is_active' => false]);

        return redirect()->route('survey-campaigns.index')
            ->with('success', "\"{$surveyCampaign->name}\" passiw edildi.");
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'participant_limit' => 'nullable|integer|min:1',
        ]);

        // Admin panelde girlen wagt Türkmenistan wagty (Asia/Ashgabat) hasap edilýär,
        // ýatda saklamazdan öň UTC-e öwrülýär.
        foreach (['starts_at', 'ends_at'] as $field) {
            if (!empty($validated[$field])) {
                $validated[$field] = \Carbon\Carbon::parse($validated[$field], 'Asia/Ashgabat')->setTimezone('UTC');
            }
        }

        return $validated;
    }
}
