<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Question;
use App\Models\Response;
use App\Models\Answer;
use App\Models\ActivityLog;
use App\Exports\SurveyExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Auth::user()->surveys()->with('category')->withCount('questions')->withCount('responses')->latest()->get();
        return response()->json(compact('surveys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'questions' => 'required|array|min:1',
            'questions.*.type' => 'required|in:short_answer,paragraph,multiple_choice,checkboxes,dropdown,rating,yes_no',
            'questions.*.question_text' => 'required|string',
            'questions.*.is_required' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $survey = Survey::create([
                'surveyer_id' => Auth::id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'draft',
            ]);

            foreach ($request->questions as $index => $questionData) {
                $this->createQuestion($survey->id, $questionData, $index);
            }

            DB::commit();
            $survey->load('questions', 'category');
            ActivityLog::log('survey.created', $survey, ['title' => $survey->title]);
            return response()->json(['survey' => $survey, 'message' => 'Survey created successfully!'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error creating survey: ' . $e->getMessage()], 500);
        }
    }

    public function show(Survey $survey)
    {
        $survey->load(['questions', 'category']);
        return response()->json(compact('survey'));
    }

    public function update(Request $request, Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $survey->update($request->only('title', 'description', 'category_id'));
        $survey->load('category');
        ActivityLog::log('survey.updated', $survey);
        return response()->json(['survey' => $survey, 'message' => 'Survey updated successfully!']);
    }

    public function destroy(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->delete();
        ActivityLog::log('survey.deleted', $survey, ['title' => $survey->title]);
        return response()->json(['message' => 'Survey deleted successfully.']);
    }

    public function publish(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        if ($survey->questions()->count() === 0) {
            return response()->json(['message' => 'Cannot publish a survey with no questions.'], 400);
        }
        $survey->update(['status' => 'published', 'published_at' => now()]);
        ActivityLog::log('survey.published', $survey);
        return response()->json(['survey' => $survey, 'message' => 'Survey published successfully!']);
    }

    public function close(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->update(['status' => 'closed', 'closed_at' => now()]);
        ActivityLog::log('survey.closed', $survey);
        return response()->json(['survey' => $survey, 'message' => 'Survey closed successfully.']);
    }

    public function reopen(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->update(['status' => 'published', 'closed_at' => null]);
        ActivityLog::log('survey.reopened', $survey);
        return response()->json(['survey' => $survey, 'message' => 'Survey reopened successfully!']);
    }

    public function duplicate(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        DB::beginTransaction();
        try {
            $newSurvey = Survey::create([
                'surveyer_id' => Auth::id(),
                'category_id' => $survey->category_id,
                'title' => $survey->title . ' (Copy)',
                'description' => $survey->description,
                'status' => 'draft',
            ]);
            foreach ($survey->questions as $question) {
                Question::create([
                    'survey_id' => $newSurvey->id,
                    'type' => $question->type,
                    'question_text' => $question->question_text,
                    'options' => $question->options,
                    'conditions' => $question->conditions,
                    'is_required' => $question->is_required,
                    'order' => $question->order,
                ]);
            }
            DB::commit();
            $newSurvey->load('questions', 'category');
            return response()->json(['survey' => $newSurvey, 'message' => 'Survey duplicated successfully!'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error duplicating survey: ' . $e->getMessage()], 500);
        }
    }

    public function updateQuestions(Request $request, Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $request->validate([
            'questions' => 'required|array|min:1',
            'questions.*.id' => 'nullable|exists:questions,id',
            'questions.*.type' => 'required|in:short_answer,paragraph,multiple_choice,checkboxes,dropdown,rating,yes_no',
            'questions.*.question_text' => 'required|string',
            'questions.*.is_required' => 'boolean',
            'questions.*.order' => 'integer',
        ]);

        DB::beginTransaction();
        try {
            $incomingIds = collect($request->questions)->pluck('id')->filter();
            $existingIds = $survey->questions->pluck('id');
            Question::whereIn('id', $existingIds->diff($incomingIds))->delete();

            foreach ($request->questions as $index => $questionData) {
                $data = [
                    'survey_id' => $survey->id,
                    'type' => $questionData['type'],
                    'question_text' => $questionData['question_text'],
                    'options' => $questionData['options'] ?? null,
                    'conditions' => $questionData['conditions'] ?? null,
                    'is_required' => $questionData['is_required'] ?? false,
                    'order' => $questionData['order'] ?? $index,
                ];
                if (!empty($questionData['id'])) {
                    Question::where('id', $questionData['id'])->where('survey_id', $survey->id)->update($data);
                } else {
                    Question::create($data);
                }
            }
            DB::commit();
            $survey->load('questions');
            ActivityLog::log('survey.questions_updated', $survey);
            return response()->json(['survey' => $survey, 'message' => 'Questions updated successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating questions: ' . $e->getMessage()], 500);
        }
    }

    public function toggleAnonymous(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->update(['allow_anonymous' => !$survey->allow_anonymous]);
        return response()->json([
            'survey' => $survey,
            'message' => $survey->allow_anonymous ? 'Public sharing enabled!' : 'Public sharing disabled.',
        ]);
    }

    public function publicShow($uuid)
    {
        $survey = Survey::where('public_uuid', $uuid)->where('status', 'published')->with('questions')->first();
        if (!$survey) {
            return response()->json(['message' => 'Survey not found or not available.'], 404);
        }
        return response()->json(compact('survey'));
    }

    public function publicSubmit(Request $request, $uuid)
    {
        $survey = Survey::where('public_uuid', $uuid)->where('status', 'published')->with('questions')->first();
        if (!$survey) {
            return response()->json(['message' => 'Survey not found or not available.'], 404);
        }

        $validationRules = [];
        foreach ($survey->questions as $question) {
            $rule = $question->is_required ? 'required' : 'nullable';
            $validationRules["answers.{$question->id}"] = $rule;
        }
        $request->validate($validationRules);

        DB::beginTransaction();
        try {
            $response = Response::create([
                'survey_id' => $survey->id,
                'user_id' => Auth::id() ?? 1,
                'status' => 'completed',
            ]);
            foreach ($request->answers as $questionId => $answer) {
                Answer::create([
                    'response_id' => $response->id,
                    'question_id' => $questionId,
                    'answer_text' => is_array($answer) ? null : $answer,
                    'answer_options' => is_array($answer) ? $answer : null,
                ]);
            }
            DB::commit();
            return response()->json(['message' => 'Survey submitted successfully!'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function exportExcel(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        return Excel::download(new SurveyExport($survey), 'survey_' . $survey->id . '_responses.xlsx');
    }

    public function exportPdf(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->load('questions');
        $responses = $survey->responses()->with('answers.question')->get();
        $pdf = Pdf::loadView('exports.survey-pdf', compact('survey', 'responses'));
        return $pdf->download('survey_' . $survey->id . '_report.pdf');
    }

    public function exportCsv(Survey $survey)
    {
        if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        $survey->load('questions');
        $responses = $survey->responses()->with(['user', 'answers'])->get();
        $headers = ['Response ID', 'User', 'Email', 'Submitted At'];
        foreach ($survey->questions as $question) {
            $headers[] = $question->question_text;
        }
        $rows = [];
        foreach ($responses as $response) {
            $row = [$response->id, $response->user->name, $response->user->email, $response->created_at->format('Y-m-d H:i:s')];
            foreach ($survey->questions as $question) {
                $answer = $response->answers->where('question_id', $question->id)->first();
                $row[] = $answer ? ($answer->answer_options ? implode(', ', $answer->answer_options) : ($answer->answer_text ?? '')) : '';
            }
            $rows[] = $row;
        }
        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);
            foreach ($rows as $row) fputcsv($file, $row);
            fclose($file);
        };
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="survey_' . $survey->id . '_responses.csv"',
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:surveys,id']);
        $surveys = Survey::whereIn('id', $request->ids)->get();
        foreach ($surveys as $survey) {
            if ($survey->surveyer_id !== Auth::id() && !Auth::user()->isAdmin()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }
        }
        Survey::whereIn('id', $request->ids)->delete();
        return response()->json(['message' => 'Surveys deleted successfully.']);
    }

    public function activityLog()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return response()->json($logs);
    }

    public function available()
    {
        $surveys = Survey::where('status', 'published')
            ->with(['questions', 'category', 'responses' => function ($q) {
                $q->where('user_id', Auth::id());
            }])
            ->get()
            ->map(function ($survey) {
                $survey->has_responded = $survey->responses->isNotEmpty();
                unset($survey->responses);
                return $survey;
            });
        return response()->json(compact('surveys'));
    }

    public function submit(Request $request, Survey $survey)
    {
        if (!$survey->isPublished()) {
            return response()->json(['message' => 'This survey is not available.'], 403);
        }
        $hasResponded = Response::where('survey_id', $survey->id)->where('user_id', Auth::id())->exists();
        if ($hasResponded) {
            return response()->json(['message' => 'You have already responded to this survey.'], 409);
        }
        $validationRules = [];
        foreach ($survey->questions as $question) {
            $rule = $question->is_required ? 'required' : 'nullable';
            $validationRules["answers.{$question->id}"] = $rule;
        }
        $request->validate($validationRules);

        DB::beginTransaction();
        try {
            $response = Response::create([
                'survey_id' => $survey->id,
                'user_id' => Auth::id(),
                'status' => 'completed',
            ]);
            foreach ($request->answers as $questionId => $answer) {
                Answer::create([
                    'response_id' => $response->id,
                    'question_id' => $questionId,
                    'answer_text' => is_array($answer) ? null : $answer,
                    'answer_options' => is_array($answer) ? $answer : null,
                ]);
            }
            DB::commit();
            $response->load(['survey', 'answers.question']);
            return response()->json(['response' => $response, 'message' => 'Survey submitted successfully!'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error submitting survey: ' . $e->getMessage()], 500);
        }
    }

    private function createQuestion($surveyId, $data, $order)
    {
        return Question::create([
            'survey_id' => $surveyId,
            'type' => $data['type'],
            'question_text' => $data['question_text'],
            'options' => $data['options'] ?? null,
            'conditions' => $data['conditions'] ?? null,
            'is_required' => $data['is_required'] ?? false,
            'order' => $order,
        ]);
    }
}
