<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; padding: 20px; }
        h1 { font-size: 20px; color: #4338ca; margin-bottom: 4px; }
        .subtitle { color: #64748b; font-size: 11px; margin-bottom: 20px; }
        h2 { font-size: 12px; color: #4338ca; text-transform: uppercase; letter-spacing: 1px; margin-top: 18px; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; }
        p, li { line-height: 1.6; color: #334155; }
        ul { margin-left: 18px; }
    </style>
</head>
<body>
    <h1>{{ $cv->user->name }}</h1>
    <div class="subtitle">{{ $cv->user->email }}</div>

    {!! $cv->raw_text !!}
</body>
</html>
