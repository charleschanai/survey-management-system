<?php

namespace App\Exports;

use App\Models\Survey;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SurveyExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected Survey $survey;

    public function __construct(Survey $survey)
    {
        $this->survey = $survey;
    }

    public function collection()
    {
        return $this->survey->responses()->with(['user', 'answers'])->get();
    }

    public function headings(): array
    {
        $this->survey->load('questions');
        $headers = ['Response ID', 'User', 'Email', 'Submitted At'];
        foreach ($this->survey->questions as $question) {
            $headers[] = strip_tags($question->question_text);
        }
        return $headers;
    }

    public function map($response): array
    {
        $row = [$response->id, $response->user->name, $response->user->email, $response->created_at->format('Y-m-d H:i:s')];
        foreach ($this->survey->questions as $question) {
            $answer = $response->answers->where('question_id', $question->id)->first();
            $row[] = $answer ? ($answer->answer_options ? implode(', ', $answer->answer_options) : ($answer->answer_text ?? '')) : '';
        }
        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '6366F1']]],
        ];
    }
}
