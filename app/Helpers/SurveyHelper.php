<?php

namespace App\Helpers;

class SurveyHelper
{
    public static function getQuestionTypeLabel(string $type): string
    {
        return match($type) {
            'short_answer' => 'Short Answer',
            'paragraph' => 'Paragraph',
            'multiple_choice' => 'Multiple Choice',
            'checkboxes' => 'Checkboxes',
            'dropdown' => 'Dropdown',
            'rating' => 'Rating Scale (1-5)',
            'yes_no' => 'Yes/No',
            default => ucfirst(str_replace('_', ' ', $type)),
        };
    }

    public static function getStatusBadgeClass(string $status): string
    {
        return match($status) {
            'published' => 'bg-success',
            'draft' => 'bg-warning',
            'closed' => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    public static function formatAnswer($answer, $question): string
    {
        if ($question->type === 'checkboxes' && $answer->answer_options) {
            return implode(', ', $answer->answer_options);
        }
        
        if ($question->type === 'rating') {
            return $answer->answer_text . '/5';
        }
        
        return $answer->answer_text ?? 'No answer';
    }
}