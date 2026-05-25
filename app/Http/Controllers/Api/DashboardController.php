<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Response;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isSurveyer()) {
            return $this->surveyerDashboard();
        }

        return $this->userDashboard();
    }

    private function userDashboard()
    {
        $surveys = Survey::where('status', 'published')
            ->with(['questions', 'category'])
            ->get()
            ->map(function ($survey) {
                $response = Response::where('survey_id', $survey->id)
                    ->where('user_id', Auth::id())
                    ->first();

                $survey->user_status = $response ? 'completed' : 'pending';
                $survey->response_id = $response?->id;
                return $survey;
            });

        $stats = [
            'total_surveys' => $surveys->count(),
            'completed' => $surveys->where('user_status', 'completed')->count(),
            'pending' => $surveys->where('user_status', 'pending')->count(),
        ];

        return response()->json(compact('surveys', 'stats'));
    }

    private function surveyerDashboard()
    {
        $surveys = Survey::where('surveyer_id', Auth::id())
            ->withCount('responses')
            ->latest()
            ->get();

        $stats = [
            'total_surveys' => $surveys->count(),
            'published' => $surveys->where('status', 'published')->count(),
            'draft' => $surveys->where('status', 'draft')->count(),
            'total_responses' => Response::whereIn('survey_id', $surveys->pluck('id'))->count(),
        ];

        return response()->json(compact('surveys', 'stats'));
    }
}
