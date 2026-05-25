<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Response;
use App\Models\ResponseFeedback;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function index(Request $request)
    {
        $query = Response::where('user_id', Auth::id())
            ->with(['survey', 'answers.question', 'feedback.surveyer']);

        if ($request->filled('survey_id')) {
            $query->where('survey_id', $request->survey_id);
        }

        if ($request->filled('status')) {
            $query->where('is_reviewed', $request->status === 'reviewed');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $perPage = $request->input('per_page', 10);
        $responses = $query->latest()->paginate($perPage)->withQueryString();

        return response()->json($responses);
    }

    public function show(Response $response)
    {
        if ($response->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $response->load(['survey.questions', 'answers.question', 'feedback.surveyer']);
        return response()->json(compact('response'));
    }

    public function surveyerIndex(Request $request)
    {
        $surveyIds = Auth::user()->surveys->pluck('id');

        $query = Response::whereIn('survey_id', $surveyIds)
            ->with(['survey', 'user', 'answers']);

        if ($request->filled('survey_id')) {
            $query->where('survey_id', $request->survey_id);
        }

        if ($request->filled('status')) {
            $query->where('is_reviewed', $request->status === 'reviewed');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $perPage = $request->input('per_page', 15);
        $responses = $query->latest()->paginate($perPage)->withQueryString();

        return response()->json($responses);
    }

    public function surveyerShow(Response $response)
    {
        if ($response->survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $response->load(['survey.questions', 'user', 'answers.question', 'feedback.surveyer']);
        return response()->json(compact('response'));
    }

    public function addFeedback(Request $request, Response $response)
    {
        if ($response->survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $request->validate([
            'feedback' => 'required|string',
        ]);

        $feedback = ResponseFeedback::create([
            'response_id' => $response->id,
            'surveyer_id' => Auth::id(),
            'feedback' => $request->feedback,
        ]);

        $response->update(['is_reviewed' => true]);

        $feedback->load('surveyer');
        return response()->json(['feedback' => $feedback, 'message' => 'Feedback added successfully!'], 201);
    }

    public function bulkReview(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:responses,id']);

        $surveyIds = Auth::user()->surveys->pluck('id');
        $responses = Response::whereIn('id', $request->ids)->get();

        foreach ($responses as $response) {
            if (!$surveyIds->contains($response->survey_id) && !Auth::user()->isAdmin()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }
        }

        Response::whereIn('id', $request->ids)->update(['is_reviewed' => true]);
        return response()->json(['message' => 'Responses marked as reviewed.']);
    }

    public function exportCsv(Request $request)
    {
        $surveyIds = Auth::user()->surveys->pluck('id');
        $query = Response::whereIn('survey_id', $surveyIds)->with(['survey', 'user', 'answers.question']);

        if ($request->filled('survey_id')) {
            $query->where('survey_id', $request->survey_id);
        }

        $responses = $query->get();
        $surveysById = Survey::whereIn('id', $surveyIds)->with('questions')->get()->keyBy('id');

        $headers = ['Response ID', 'Survey', 'User', 'Email', 'Submitted At', 'Reviewed'];
        $questionColumns = [];

        $callback = function () use ($responses, $surveysById, $headers, $questionColumns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $allHeaders = $headers;
            fputcsv($file, $allHeaders);

            foreach ($responses as $response) {
                $row = [
                    $response->id,
                    $response->survey->title,
                    $response->user->name,
                    $response->user->email,
                    $response->created_at->format('Y-m-d H:i:s'),
                    $response->is_reviewed ? 'Yes' : 'No',
                ];
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="all_responses_export.csv"',
        ]);
    }
}
