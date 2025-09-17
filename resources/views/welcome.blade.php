<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Meety API — Welcome</title>
    <style>
        :root {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #7dd3fc;
            --muted: #94a3b8;
            --glass: rgba(255, 255, 255, 0.03);
            --radius: 14px;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #071226 0%, #071a2a 100%);
            color: #e6eef8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px
        }

        .wrap {
            width: 100%;
            max-width: 980px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            border-radius: var(--radius);
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            box-shadow: 0 10px 30px rgba(2, 6, 23, 0.6)
        }

        header {
            display: flex;
            align-items: center;
            gap: 18px
        }

        .logo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #04263a;
            font-size: 20px
        }

        h1 {
            margin: 0;
            font-size: 22px
        }

        p.lead {
            margin: 8px 0 18px;
            color: var(--muted)
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 18px
        }

        .card {
            background: var(--card);
            padding: 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.02)
        }

        .endpoint {
            font-family: monospace;
            background: var(--glass);
            padding: 10px;
            border-radius: 8px;
            display: block;
            margin: 8px 0;
            color: var(--accent)
        }

        pre {
            white-space: pre-wrap;
            word-break: break-word;
            background: #031024;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.02);
            font-size: 13px;
            color: #cfefff
        }

        .meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 12px
        }

        .pill {
            background: rgba(255, 255, 255, 0.03);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            color: var(--muted)
        }

        footer {
            margin-top: 14px;
            font-size: 13px;
            color: var(--muted)
        }

        @media (max-width:880px) {
            .grid {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <header>
            <div class="logo">M</div>
            <div>
                <h1>Meety API</h1>
                <p class="lead">A lightweight, fast API for scheduling & meeting management. JSON-first, auth-ready,
                    and developer-friendly.</p>
                <div class="meta">
                    <div class="pill">Version: 1.0.0</div>
                    <div class="pill">Auth: Bearer Token (recommended)</div>
                    <div class="pill">Docs: /docs (OpenAPI)</div>
                </div>
            </div>
        </header>

        <div style="height:18px"></div>

        <div class="grid">
            <div class="card">
                <h3>Quickstart</h3>
                <p class="lead" style="margin-top:6px">Try the root endpoint or use curl to inspect API metadata:</p>

                <div>
                    <span class="endpoint">GET /</span>
                    <pre>{
  "name": "Meety API",
  "version": "1.0.0",
  "status": "ok",
  "docs": "/docs",
  "contact": "dev@meety.example"
}</pre>
                </div>

                <h4 style="margin-top:12px">Examples</h4>
                <pre>curl -s https://api.meety.example/ | jq
curl -H "Authorization: Bearer &lt;TOKEN&gt;" https://api.meety.example/v1/meetings</pre>

                <h4 style="margin-top:12px">Core Endpoints</h4>
                <div class="pill">GET /v1/meetings</div>
                <div class="pill">POST /v1/meetings</div>
                <div class="pill">GET /v1/users/{id}</div>
            </div>

            <div class="card">
                <h3>Status & Limits</h3>
                <p class="lead">Use the status endpoint to check service health and rate limits.</p>
                <div class="endpoint">GET /status</div>

                <h4 style="margin-top:12px">Standard Response</h4>
                <pre>{
  "status":"ok",
  "uptime_seconds":123456,
  "rate_limit":{
    "limit":1000,
    "remaining":998,
    "reset_unix":1690000000
  }
}</pre>

                <h4 style="margin-top:12px">Support</h4>
                <p class="lead">Email <strong>dev@meety.example</strong> — or visit <em>/docs</em> for interactive API
                    docs.</p>
            </div>
        </div>

        <footer>
            Built with ❤️ — Meety · API for fast scheduling · © <span id="year"></span>
        </footer>
    </div>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear()
    </script>
</body>

</html>
