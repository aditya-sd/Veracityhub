<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>VeracityHub - API Status</title>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .pill{border-radius:999px;padding:.2rem .6rem;font-weight:600}
        .up{background:#d1fae5;color:#065f46}
        .degraded{background:#fff7ed;color:#9a3412}
        .down{background:#fee2e2;color:#991b1b}
    </style>
</head>
<body class="bg-light">
<div class="container my-4">
    <img src="/assets/Veracityhub_clearbackground.png" style=" display: block; margin: 0 auto; max-height: 175px;" />
    <h1 class="mb-3">Veracity Hub System Status</h1>
    <div id="systems" class="vstack gap-3"></div>
    <p class="text-muted mt-4" id="ts"></p>
</div>

<script>
    // Render a URL without querystring or hash, with a safe fallback
    function displayUrl(raw) {
        try {
            const u = new URL(raw, location.origin); // supports relative & absolute
            return u.origin + u.pathname;
        } catch {
            // Fallback if it's an odd string: strip everything after ? or #
            return String(raw).split(/[?#]/)[0];
        }
    }

    async function loadStatus(){
        const r = await fetch('/status.json',{cache:'no-store'});
        const j = await r.json();
        const wrap = document.getElementById('systems');
        wrap.innerHTML = '';

        j.systems.forEach(sys=>{
            const badge = `<span class="pill ${sys.overall}">${sys.overall.toUpperCase()}</span>`;
            const incidents = sys.incident ? `<div class="small mt-2">Incident: <strong>${sys.incident.summary}</strong> — ${sys.incident.state}</div>` : '';

            const endpoints = sys.endpoints.map(e=>`
        <tr>
          <td>${e.name}</td>
          <td><code>${displayUrl(e.url)}</code></td>
          <td><span class="pill ${e.status}">${e.status}</span></td>
          <td>${e.http_code ?? ''}</td>
          <td>${e.response_ms ?? ''} ms</td>
          <td class="text-nowrap">${e.checked_at ? new Date(e.checked_at).toLocaleTimeString() : ''}</td>
        </tr>
      `).join('');

            wrap.insertAdjacentHTML('beforeend', `
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">${sys.service.name}</h5>
              ${badge}
            </div>
            ${incidents}
            <div class="table-responsive mt-3">
              <table class="table table-sm align-middle">
                <thead><tr>
                  <th>Endpoint</th><th>URL</th><th>Status</th><th>HTTP</th><th>Latency</th><th>Checked</th>
                </tr></thead>
                <tbody>${endpoints}</tbody>
              </table>
            </div>
          </div>
        </div>
      `);
        });

        document.getElementById('ts').textContent = 'Updated ' + new Date(j.generated_at).toLocaleString();
    }

    loadStatus();
    setInterval(loadStatus, 60000);
</script>

</body>
</html>
