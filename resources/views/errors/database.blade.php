<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tijdelijk niet beschikbaar – SmilePro</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f4f7fa;
            color: #1e293b;
        }
        .error-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        }
        .brand {
            font-size: 0.875rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #0284c7;
            margin-bottom: 0.75rem;
        }
        h1 {
            margin: 0 0 0.75rem;
            font-size: 1.375rem;
            line-height: 1.3;
            color: #0f172a;
        }
        p {
            margin: 0 0 1.5rem;
            font-size: 1rem;
            line-height: 1.6;
            color: #475569;
        }
        .retry-button {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            background-color: #0284c7;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9375rem;
        }
        .retry-button:hover {
            background-color: #0369a1;
        }
    </style>
</head>
<body>
    <main class="error-card" role="alert">
        <div class="brand">SmilePro</div>
        <h1>Verbinding tijdelijk niet beschikbaar</h1>
        <p>Er is momenteel een probleem met de databaseverbinding. Probeer het later opnieuw.</p>
        <a class="retry-button" href="/">Opnieuw proberen</a>
    </main>
</body>
</html>
