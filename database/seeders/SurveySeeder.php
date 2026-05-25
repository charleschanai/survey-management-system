<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Survey;
use App\Models\Question;
use App\Models\Category;

class SurveySeeder extends Seeder
{
    public function run(): void
    {
        $surveyer = User::where('role', 'surveyer')->first();
        $category = Category::first();

        if (!$surveyer) {
            return;
        }

        $survey = Survey::create([
            'surveyer_id' => $surveyer->id,
            'category_id' => $category?->id,
            'title' => 'Customer Satisfaction Survey',
            'description' => 'Help us improve our services by sharing your feedback',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $questions = [
            ['type' => 'short_answer', 'question_text' => 'What is your name?', 'is_required' => true, 'order' => 0],
            ['type' => 'rating', 'question_text' => 'How would you rate our service?', 'is_required' => true, 'order' => 1],
            ['type' => 'multiple_choice', 'question_text' => 'How did you hear about us?', 'options' => ['Social Media', 'Friend Referral', 'Google Search', 'Advertisement', 'Other'], 'is_required' => true, 'order' => 2],
            ['type' => 'checkboxes', 'question_text' => 'Which features do you use most?', 'options' => ['Dashboard', 'Reports', 'Analytics', 'Export', 'Sharing'], 'is_required' => false, 'order' => 3],
            ['type' => 'yes_no', 'question_text' => 'Would you recommend us to a friend?', 'is_required' => true, 'order' => 4],
            ['type' => 'paragraph', 'question_text' => 'Please share any additional comments', 'is_required' => false, 'order' => 5],
        ];

        foreach ($questions as $q) {
            Question::create(array_merge($q, ['survey_id' => $survey->id]));
        }
    }
}
