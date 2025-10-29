<!doctype html>
<html>
<head>
    <title>URL Shortener</title>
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
            padding: 40px 30px 30px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 32px rgba(60, 72, 80, 0.05), 0 1.5px 4px #ccc;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 350px;
        }

        h1 {
            margin-bottom: 26px;
            color: #1260cc;
            font-size: 2rem;
            letter-spacing: 0.5px;
        }

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        input[type="url"],
        input[type="number"] {
            font-size: 1rem;
            padding: 12px;
            border: 1.5px solid #d3d9df;
            border-radius: 6px;
            outline: none;
            background: #f8fafd;
            transition: border 0.2s;
        }
        input[type="url"]:focus,
        input[type="number"]:focus {
            border-color: #2691f1;
        }

        button[type="submit"] {
            margin-top: 6px;
            background: linear-gradient(92deg,#1260cc 40%, #52a5f5 100%);
            color: #fff;
            font-size: 1.12rem;
            padding: 11px 0;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(62,122,202,0.03);
            transition: background 0.2s, transform 0.1s;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background: linear-gradient(92deg,#1a75ff 20%, #4cc3fa 100%);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 5px 22px rgba(62,122,202,0.09);
        }

        .error-message {
            color: #d23c3c;
            background: #fee;
            border: 1px solid #fba;
            border-radius: 4px;
            padding: 7px 10px;
            margin-top: -10px;
            font-size: 0.97rem;
        }

    </style>
</head>
<body>
<div class="container">
    <h1>Shorten your URL</h1>
    <form action="{{ route('urls.store') }}" method="post">
        @csrf
        <input name="original_url" type="url" placeholder="Enter URL" required>
        @error('original_url') <div class="error-message">{{ $message }}</div> @enderror

        <input name="lifetime_minutes" type="number" placeholder="Life time in minutes" min="1">
        @error('lifetime_minutes') <div class="error-message">{{ $message }}</div> @enderror

        <button type="submit">Shorten</button>
    </form>
</div>
</body>
</html>
