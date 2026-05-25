<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isSurveyer();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'questions' => 'required|array|min:1',
            'questions.*.type' => 'required|in:short_answer,paragraph,multiple_choice,checkboxes,dropdown,rating,yes_no',
            'questions.*.question_text' => 'required|string|max:500',
            'questions.*.is_required' => 'boolean',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice,checkboxes,dropdown|array|min:2',
        ];
    }

    public function messages(): array
    {
        return [
            'questions.required' => 'Please add at least one question to your survey.',
            'questions.*.type.required' => 'Question type is required.',
            'questions.*.question_text.required' => 'Question text is required.',
            'questions.*.options.required_if' => 'Options are required for multiple choice, checkboxes, and dropdown questions.',
        ];
    }
}