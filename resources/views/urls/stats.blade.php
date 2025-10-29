<!doctype html>
<html lang="en">
<head>
    <title>Stats for Shortened URL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f6f8fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 36px 38px 34px 38px;
            border-radius: 12px;
            box-shadow: 0 4px 32px rgba(60, 72, 80, 0.05), 0 1.5px 4px #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 330px;
            max-width: 400px;
        }

        h1 {
            margin-bottom: 26px;
            color: #1260cc;
            font-size: 1.65rem;
            letter-spacing: 0.5px;
            text-align: center;
        }

        .short-link-section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            word-break: break-all;
        }

        .short-link-section a {
            font-weight: 600;
            color: #0077ee;
            text-decoration: none;
            background: #f5faff;
            padding: 5px 8px 5px 10px;
            border-radius: 4px;
            transition: background .2s, color .2s;
        }

        .short-link-section a:hover {
            background: #e1f1ff;
            color: #045c9d;
        }

        .copy-btn {
            background: linear-gradient(92deg,#1260cc 40%, #52a5f5 100%);
            border: none;
            color: #fff;
            padding: 7px 19px 7px 17px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.99rem;
            font-weight: 500;
            margin-left: 2px;
            transition: background 0.2s, box-shadow 0.18s;
            box-shadow: 0 2px 8px rgba(62,122,202,0.03);
        }
        .copy-btn:hover {
            background: linear-gradient(92deg,#1a75ff 20%, #4cc3fa 100%);
            box-shadow: 0 5px 18px rgba(62,122,202,0.08);
        }

        .info-list {
            width: 100%;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: 1.02rem;
            color: #2a2c37;
        }
        .info-list li {
            margin: 12px 0 0 0;
            padding-bottom: 6px;
            border-bottom: 1px solid #f1f1f3;
        }
        .info-list li:last-child {
            border-bottom: none;
        }

        .label {
            color: #888da7;
            font-weight: 500;
            margin-right: 7px;
        }

        .copied {
            display: inline-block;
            background: #caf0c8;
            color: #23541b;
            font-size: 0.97em;
            margin-left: 10px;
            padding: 2px 9px;
            border-radius: 4px;
            vertical-align: middle;
            animation: fadeout 1.3s forwards;
        }
        @keyframes fadeout {
            0% { opacity: 1; }
            85% { opacity: 1; }
            100% { opacity: 0; }
        }

        .back-btn {
            display: inline-block;
            margin-top: 26px;
            background: linear-gradient(92deg,#1260cc 40%, #52a5f5 100%);
            color: #fff;
            font-size: 1.12rem;
            font-weight: 500;
            padding: 11px 38px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.17s, box-shadow .13s;
            box-shadow: 0 2px 6px rgba(62,122,202,0.10);
            cursor: pointer;
        }
        .back-btn:hover {
            background: linear-gradient(92deg,#1a75ff 20%, #4cc3fa 100%);
            box-shadow: 0 6px 24px rgba(62,122,202,0.13);
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Shortened URL Stats</h1>
    <div class="short-link-section">
        <span class="label">Link:</span>
        <a id="short-url" href="{{ url($url->short_code) }}" target="_blank">{{ url($url->short_code) }}</a>
        <button class="copy-btn" onclick="copyToClipboard()">Copy</button>
        <span id="copied" style="display:none;" class="copied">Copied!</span>
    </div>
    <ul class="info-list">
        <li>
            <span class="label">Original URL:</span>{{ $url->original_url }}
        </li>
        <li>
            <span class="label">Redirects:</span>{{ $url->clicks }}
        </li>
        <li>
            <span class="label">Created:</span>{{ $url->created_at }}
        </li>
        <li>
            <span class="label">Valid until:</span>{{ $url->expires_at ?? 'Infinite' }}
        </li>
    </ul>
    <a class="back-btn" href="{{ url('/') }}">Go Home</a>
</div>
<script>
    function copyToClipboard() {
        const url = document.getElementById('short-url').href;
        navigator.clipboard.writeText(url).then(function() {
            const copied = document.getElementById('copied');
            copied.style.display = 'inline-block';
            setTimeout(() => {
                copied.style.display = 'none';
            }, 1200);
        });
    }
</script>
</body>
</html>
