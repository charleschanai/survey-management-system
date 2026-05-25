<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $surveys = Auth::user()->surveys()
            ->withCount('responses')
            ->withCount('questions')
            ->get();

        return response()->json(compact('surveys'));
    }

    public function show(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $totalResponses = $survey->responses()->count();
        $reviewedResponses = $survey->responses()->where('is_reviewed', true)->count();

        $questionStats = [];
        foreach ($survey->questions as $question) {
            $stats = $this->getQuestionStatistics($question);
            $questionStats[$question->id] = $stats;
        }

        return response()->json(compact('survey', 'totalResponses', 'reviewedResponses', 'questionStats'));
    }

    private function getQuestionStatistics(Question $question)
    {
        $answers = $question->answers()->with('response')->get();
        $totalAnswers = $answers->count();

        $stats = [
            'total_answers' => $totalAnswers,
            'type' => $question->type,
        ];

        switch ($question->type) {
            case 'multiple_choice':
            case 'dropdown':
            case 'yes_no':
                $distribution = $answers->groupBy('answer_text')
                    ->map(function ($group) use ($totalAnswers) {
                        return [
                            'count' => $group->count(),
                            'percentage' => $totalAnswers > 0 ? round(($group->count() / $totalAnswers) * 100, 2) : 0,
                        ];
                    });
                $stats['distribution'] = $distribution;
                break;

            case 'checkboxes':
                $allOptions = [];
                foreach ($answers as $answer) {
                    if ($answer->answer_options) {
                        foreach ($answer->answer_options as $option) {
                            $allOptions[] = $option;
                        }
                    }
                }
                $distribution = collect($allOptions)->countBy()
                    ->map(function ($count) use ($totalAnswers) {
                        return [
                            'count' => $count,
                            'percentage' => $totalAnswers > 0 ? round(($count / $totalAnswers) * 100, 2) : 0,
                        ];
                    });
                $stats['distribution'] = $distribution;
                break;

            case 'rating':
                $average = $answers->avg(function ($answer) {
                    return (int) $answer->answer_text;
                });
                $distribution = $answers->groupBy('answer_text')
                    ->map(function ($group) use ($totalAnswers) {
                        return [
                            'count' => $group->count(),
                            'percentage' => $totalAnswers > 0 ? round(($group->count() / $totalAnswers) * 100, 2) : 0,
                        ];
                    })->sortKeys();
                $stats['average'] = round($average, 2);
                $stats['distribution'] = $distribution;
                break;

            case 'short_answer':
            case 'paragraph':
                $stats['responses'] = $answers->pluck('answer_text');
                break;
        }

        return $stats;
    }
}
