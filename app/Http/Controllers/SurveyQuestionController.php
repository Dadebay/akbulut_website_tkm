<?php

namespace App\Http\Controllers;

use App\Models\SurveyCampaign;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class SurveyQuestionController extends Controller
{
    public function index(SurveyCampaign $surveyCampaign)
    {
        $questions = $surveyCampaign->questions()->ordered()->get();

        return view('admin.survey.questions.index', compact('surveyCampaign', 'questions'));
    }

    public function create(SurveyCampaign $surveyCampaign)
    {
        return view('admin.survey.questions.create', compact('surveyCampaign'));
    }

    public function store(Request $request, SurveyCampaign $surveyCampaign)
    {
        $validated = $request->validate([
            'question_tk' => 'required|string|max:255',
            'question_ru' => 'nullable|string|max:255',
            'question_en' => 'nullable|string|max:255',
            'type' => 'required|in:yes_no,long_text,yes_no_text',
            'sort_order' => 'nullable|integer',
        ]);

        $surveyCampaign->questions()->create([
            'question_tk' => $validated['question_tk'],
            'question_ru' => $validated['question_ru'] ?? null,
            'question_en' => $validated['question_en'] ?? null,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('survey-questions.index', $surveyCampaign)->with('success', 'Anket sorusy döredildi');
    }

    public function edit(SurveyQuestion $surveyQuestion)
    {
        return view('admin.survey.questions.edit', ['question' => $surveyQuestion]);
    }

    public function update(Request $request, SurveyQuestion $surveyQuestion)
    {
        $validated = $request->validate([
            'question_tk' => 'required|string|max:255',
            'question_ru' => 'nullable|string|max:255',
            'question_en' => 'nullable|string|max:255',
            'type' => 'required|in:yes_no,long_text,yes_no_text',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $surveyQuestion->update([
            'question_tk' => $validated['question_tk'],
            'question_ru' => $validated['question_ru'] ?? null,
            'question_en' => $validated['question_en'] ?? null,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('survey-questions.index', $surveyQuestion->survey_campaign_id)->with('success', 'Anket sorusy üýtgedildi');
    }

    public function destroy(SurveyQuestion $surveyQuestion)
    {
        $campaignId = $surveyQuestion->survey_campaign_id;

        $surveyQuestion->delete();

        return redirect()->route('survey-questions.index', $campaignId)->with('success', 'Anket sorusy pozuldy');
    }
}
