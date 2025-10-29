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
            padding: 36px 38px 38px 38px;
            border-radius: 14px;
            box-shadow: 0 4px 32px rgba(60, 72, 80, 0.06), 0 1.5px 4px #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 400px;
            max-width: 670px;
        }

        h1 {
            margin-bottom: 26px;
            color: #1260cc;
            font-size: 1.85rem;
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
            font-size: 1.09rem;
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

        .visit-table-section {
            margin-top: 44px;
            width: 100%;
        }
        .visit-table-title {
            color: #1260cc;
            font-size: 1.08rem;
            margin-bottom: 10px;
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        .visit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.99rem;
            background: #f9fbfe;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 18px #e6eefb38;
        }

        .visit-table th,
        .visit-table td {
            padding: 6px 9px;
        }
        .visit-table th {
            background: #f4f6fc;
            color: #6b7faa;
            font-size: 0.99em;
            font-weight: 600;
            border-bottom: 1px solid #deebfb;
        }
        .visit-table tr {
            border-bottom: 1px solid #eaeaea;
        }
        .visit-table td {
            color: #40444f;
        }
        .visit-table tr:last-child {
            border-bottom: none;
        }
        .visit-table td.user-agent {
            font-size: 0.89em;
            color: #8c8f9d;
            word-break: break-all;
        }
        .visit-table td.referrer {
            font-size: 0.94em;
            color: #3d5c76;
            word-break: break-all;
        }
        @media (max-width: 700px) {
            .container {
                min-width: 98vw;
                max-width: 99vw;
                padding: 20px 2vw;
            }
            .visit-table-section,
            .visit-table {
                font-size: 0.95rem;
            }
            .visit-table th, .visit-table td {
                padding: 5px 3px;
            }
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
    @if($visits->count())
        <div class="visit-table-section">
            <div class="visit-table-title">Recent Redirects</div>
            <table class="visit-table">
                <thead>
                <tr>
                    <th>Time</th>
                    <th>IP</th>
                    <th>User Agent</th>
                    <th>Referrer</th>
                </tr>
                </thead>
                <tbody>
                @foreach($visits as $visit)
                    <tr>
                        <td>{{ $visit->created_at }}</td>
                        <td>{{ $visit->ip_address ?? 'n/a' }}</td>
                        <td class="user-agent">{{ Str::limit($visit->user_agent, 40) }}</td>
                        <td class="referrer">{{ $visit->referrer ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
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
