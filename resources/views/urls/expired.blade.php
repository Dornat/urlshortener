<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Link Expired</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f6f8fa;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .expired-container {
            background: #fff;
            padding: 42px 38px 36px 38px;
            border-radius: 12px;
            box-shadow: 0 4px 32px rgba(60, 72, 80, 0.07), 0 1.5px 4px #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 330px;
            max-width: 400px;
        }
        .expired-title {
            color: #d9534f;
            font-size: 2.1rem;
            font-weight: bold;
            margin-bottom: 22px;
            letter-spacing: 1px;
            text-shadow: 0 1.5px 8px rgba(217,83,79,0.11);
        }
        .expired-message {
            font-size: 1.05rem;
            color: #777b8a;
            margin-bottom: 30px;
            text-align: center;
        }
        .back-btn {
            display: inline-block;
            background: linear-gradient(92deg,#b91414 40%, #fd667e 100%);
            color: #fff;
            font-size: 1.12rem;
            font-weight: 500;
            padding: 11px 32px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.17s, box-shadow .13s;
            box-shadow: 0 2px 6px rgba(217,83,79,0.12);
            cursor: pointer;
        }
        .back-btn:hover {
            background: linear-gradient(92deg,#e33030 15%, #ff96ae 100%);
            box-shadow: 0 6px 24px rgba(217,83,79,0.18);
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="expired-container">
    <div class="expired-title">Link Expired</div>
    <div class="expired-message">
        Sorry, this shortened link is no longer available or has expired.
    </div>
    <a class="back-btn" href="{{ url('/') }}">Return to Home</a>
</div>
</body>
</html>
