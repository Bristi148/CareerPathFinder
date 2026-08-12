<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ATS Professional CV</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.5;
        }
        h1 {
            font-size: 22px;
            text-transform: uppercase;
            margin: 0;
            color: #0f172a;
            text-align: center;
        }
        h2 {
            font-size: 13px;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
            margin-top: 14px;
            margin-bottom: 6px;
            color: #1e293b;
        }
        p {
            margin: 0 0 6px 0;
            color: #334155;
        }
        ul {
            margin: 4px 0 6px 18px;
            padding: 0;
        }
        li {
            margin-bottom: 3px;
            color: #334155;
        }
    </style>
</head>
<body>
    {!! $cv->raw_text !!}
</body>
</html>
