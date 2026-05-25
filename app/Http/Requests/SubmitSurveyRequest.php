<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Survey;

class SubmitSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $survey = $this->route('survey');
        
        // Check if survey is published
        if (!$survey->isPublished()) {
            return false;
        }
        
        // Check if user already submitted
        $hasResponded = Response::where('survey_id', $survey->id)
            ->where('user_id', $this->user()->id)
            ->exists();
        
        return !$hasResponded;
    }

    public function rules(): array
    {
        $survey = $this->route('survey');
        $rules = [];
        
        foreach ($survey->questions as $question) {
            $rule = $question->is_required ? 'required' : 'nullable';
            
            if ($question->type === 'checkboxes') {
                $rules["answers.{$question->id}"] = [$rule, 'array'];
            } else {
                $rules["answers.{$question->id}"] = $rule;
            }
        }
        
        return $rules;
    }

    public function messages(): array
    {
        return [
            'answers.*.required' => 'This question is required.',
        ];
    }
}
