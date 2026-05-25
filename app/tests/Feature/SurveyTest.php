<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Survey;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SurveyTest extends TestCase
{
    use RefreshDatabase;

    public function test_surveyer_can_create_survey(): void
    {
        $surveyer = User::factory()->create(['role' => 'surveyer']);
        
        $response = $this->actingAs($surveyer)->post(route('surveyer.surveys.store'), [
            'title' => 'Test Survey',
            'description' => 'Test Description',
            'questions' => [
                [
                    'type' => 'short_answer',
                    'question_text' => 'What is your name?',
                    'is_required' => true,
                ]
            ]
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('surveys', ['title' => 'Test Survey']);
    }

    public function test_user_cannot_access_surveyer_area(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        
        $response = $this->actingAs($user)->get(route('surveyer.surveys.create'));
        
        $response->assertForbidden();
    }

    public function test_user_can_submit_survey(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $survey = Survey::factory()->create(['status' => 'published']);
        $question = $survey->questions()->create([
            'type' => 'short_answer',
            'question_text' => 'Test question',
            'is_required' => true,
            'order' => 0,
        ]);
        
        $response = $this->actingAs($user)->post(route('user.surveys.submit', $survey), [
            'answers' => [
                $question->id => 'Test answer'
            ]
        ]);
        
        $response->assertRedirect();
        $this->assertDatabaseHas('responses', [
            'survey_id' => $survey->id,
            'user_id' => $user->id
        ]);
    }
}