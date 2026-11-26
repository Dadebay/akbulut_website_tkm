<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SurveyAnswer;
use App\Models\SurveyCampaign;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SurveyController extends Controller
{
    private const DONE_COOKIE = 'survey_done_campaigns';

    public function index(Request $request, ?string $locale = null)
    {
        $initialLang = in_array($locale, ['en', 'ru', 'tk'], true) ? $locale : null;

        $campaign = SurveyCampaign::currentlyOpen();

        if (!$campaign) {
            return view('site.survey', ['questions' => collect(), 'alreadyDone' => false, 'initialLang' => $initialLang]);
        }

        $alreadyDone = $this->hasCompletedCampaign($request, $campaign->id)
            || $this->fingerprintAlreadyResponded($request, $campaign->id);

        if ($alreadyDone) {
            return view('site.survey', ['questions' => collect(), 'alreadyDone' => true, 'initialLang' => $initialLang]);
        }

        $questions = $campaign->questions()->active()->ordered()->get();

        return view('site.survey', compact('questions', 'initialLang') + ['alreadyDone' => false]);
    }

    public function store(Request $request, ?string $locale = null)
    {
        $campaign = SurveyCampaign::currentlyOpen();

        if (!$campaign) {
            return redirect()->route('survey.index');
        }

        if ($this->hasCompletedCampaign($request, $campaign->id) || $this->fingerprintAlreadyResponded($request, $campaign->id)) {
            Cookie::queue($this->cookieName(), $this->completedListWith($request, $campaign->id), 60 * 24 * 365 * 10);

            return redirect()->route('survey.index');
        }

        $questions = $campaign->questions()->active()->ordered()->get();

        $rules = [
            'device_fingerprint' => 'nullable|string|max:255',
        ];
        foreach ($questions as $question) {
            if ($question->type === 'yes_no') {
                $rules['answers.' . $question->id] = 'required|in:evet,hayir';
            } elseif ($question->type === 'yes_no_text') {
                // Ya saýlaw (Gowy/Erbet), ya-da teswir ýazylan bolsa ýeterlik --
                // ikisiniñ ikisi-de bos bolmaly dal.
                $rules['answers.' . $question->id] = 'required_without:notes.' . $question->id . '|nullable|in:evet,hayir';
                $rules['notes.' . $question->id] = 'required_without:answers.' . $question->id . '|nullable|string|max:5000';
            } else {
                $rules['answers.' . $question->id] = 'nullable|string|max:5000';
            }
        }

        $validated = $request->validate($rules);

        $response = SurveyResponse::create([
            'ip_address' => $request->ip(),
            'device_fingerprint' => $validated['device_fingerprint'] ?? null,
            'survey_campaign_id' => $campaign->id,
        ]);

        foreach ($questions as $question) {
            $choice = $validated['answers'][$question->id] ?? null;

            if ($question->type === 'yes_no_text') {
                $note = $validated['notes'][$question->id] ?? null;

                if ($choice === null && ($note === null || $note === '')) {
                    continue;
                }

                $answer = json_encode(['choice' => $choice, 'note' => $note], JSON_UNESCAPED_UNICODE);
            } else {
                $answer = $choice;
            }

            if ($answer === null || $answer === '') {
                continue;
            }

            SurveyAnswer::create([
                'survey_response_id' => $response->id,
                'survey_question_id' => $question->id,
                'answer' => $answer,
            ]);
        }

        Cookie::queue($this->cookieName(), $this->completedListWith($request, $campaign->id), 60 * 24 * 365 * 10);

        return redirect()->route('survey.index')->with('survey_success', true);
    }

    private function cookieName(): string
    {
        return self::DONE_COOKIE;
    }

    private function hasCompletedCampaign(Request $request, int $campaignId): bool
    {
        $completed = array_filter(explode(',', (string) $request->cookie(self::DONE_COOKIE)));

        return in_array((string) $campaignId, $completed, true);
    }

    private function completedListWith(Request $request, int $campaignId): string
    {
        $completed = array_filter(explode(',', (string) $request->cookie(self::DONE_COOKIE)));
        $completed[] = (string) $campaignId;

        return implode(',', array_unique($completed));
    }

    private function fingerprintAlreadyResponded(Request $request, int $campaignId): bool
    {
        $fingerprint = $request->input('device_fingerprint');

        if (!$fingerprint) {
            return false;
        }

        return SurveyResponse::where('device_fingerprint', $fingerprint)
            ->where('survey_campaign_id', $campaignId)
            ->exists();
    }
}
