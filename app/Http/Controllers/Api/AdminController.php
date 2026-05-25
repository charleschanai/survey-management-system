<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Survey;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount(['surveys', 'responses'])->latest()->paginate(20);
        return response()->json($users);
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:user,surveyer,admin']);
        $user->update(['role' => $request->role]);
        return response()->json(['message' => 'User role updated successfully.', 'user' => $user]);
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Cannot delete yourself.'], 400);
        }
        $user->delete();
        return response()->json(['message' => 'User deleted successfully.']);
    }

    public function allSurveys()
    {
        $surveys = Survey::with(['surveyer', 'category'])->withCount(['questions', 'responses'])->latest()->paginate(20);
        return response()->json($surveys);
    }

    public function deleteSurvey(Survey $survey)
    {
        $survey->delete();
        return response()->json(['message' => 'Survey deleted successfully.']);
    }

    public function stats()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_surveyers' => User::where('role', 'surveyer')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_surveys' => Survey::count(),
            'published_surveys' => Survey::where('status', 'published')->count(),
            'draft_surveys' => Survey::where('status', 'draft')->count(),
            'total_responses' => Response::count(),
            'reviewed_responses' => Response::where('is_reviewed', true)->count(),
        ]);
    }
}
