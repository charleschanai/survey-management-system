<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Survey Report - {{ $survey->title }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        h1 { color: #4f46e5; font-size: 22px; margin-bottom: 5px; }
        h2 { color: #4f46e5; font-size: 16px; margin-top: 20px; }
        .header { background: #4f46e5; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .header h1 { color: white; margin: 0; }
        .stats { display: flex; gap: 15px; margin: 15px 0; }
        .stat-box { background: #f3f0ff; padding: 12px; border-radius: 8px; flex: 1; text-align: center; }
        .stat-box .num { font-size: 20px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th { background: #4f46e5; color: white; padding: 8px 12px; text-align: left; font-size: 11px; }
        td { padding: 8px 12px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        tr:nth-child(even) { background: #f9fafb; }
        .footer { margin-top: 30px; font-size: 10px; color: #9ca3af; text-align: center; }
        .question-section { margin: 15px 0; padding: 12px; background: #f9fafb; border-radius: 6px; }
        .question-section h3 { margin: 0 0 8px 0; color: #1f2937; font-size: 13px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $survey->title }}</h1>
        <p style="opacity: 0.8; margin: 5px 0 0;">{{ $survey->description ?? '' }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="num">{{ $responses->count() }}</div>
            <div>Total Responses</div>
        </div>
        <div class="stat-box">
            <div class="num">{{ $survey->questions->count() }}</div>
            <div>Questions</div>
        </div>
        <div class="stat-box">
            <div class="num">{{ $responses->where('is_reviewed', true)->count() }}</div>
            <div>Reviewed</div>
        </div>
    </div>

    <h2>Response Details</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Date</th>
                <th>Reviewed</th>
            </tr>
        </thead>
        <tbody>
            @foreach($responses as $index => $response)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $response->user->name ?? 'Anonymous' }}</td>
                <td>{{ $response->created_at->format('M d, Y') }}</td>
                <td>{{ $response->is_reviewed ? 'Yes' : 'No' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @foreach($survey->questions as $question)
    <div class="question-section">
        <h3>Q: {{ $question->question_text }}</h3>
        <table>
            <thead>
                <tr>
                    <th>Response</th>
                    <th>Answer</th>
                </tr>
            </thead>
            <tbody>
                @foreach($responses as $response)
                @php
                    $answer = $response->answers->where('question_id', $question->id)->first();
                    $answerText = $answer ? ($answer->answer_options ? implode(', ', $answer->answer_options) : ($answer->answer_text ?? 'N/A')) : 'N/A';
                @endphp
                <tr>
                    <td>{{ $response->user->name ?? 'Anonymous' }}</td>
                    <td>{{ $answerText }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    <div class="footer">
        Generated on {{ now()->format('F d, Y \a\t h:i A') }} | Survey Pulse
    </div>
</body>
</html>
