<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lista de gastos</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --bg: #f2f4f0;
                --ink: #1b1f1a;
                --muted: #5b625c;
                --accent: #0c7c59;
                --accent-ink: #ffffff;
                --card: #ffffff;
                --border: #e4e7e2;
                --blue: #1f5fbf;
            }

            * { box-sizing: border-box; }

            body {
                margin: 0;
                font-family: "Space Grotesk", system-ui, -apple-system, "Segoe UI", sans-serif;
                color: var(--ink);
                background: var(--bg);
                min-height: 100vh;
                padding: 32px 16px;
            }

            .shell {
                width: 100%;
                max-width: 960px;
                display: grid;
                gap: 18px;
                margin: 32px auto 0;
            }

            .headline h1 {
                margin: 0;
                font-size: clamp(26px, 3.4vw, 36px);
                letter-spacing: -0.02em;
            }

            .card {
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 16px;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
                display: grid;
                gap: 16px;
            }

            .row {
                display: flex;
                gap: 12px;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .row .btn {
                min-width: 140px;
            }

            label {
                font-size: 14px;
                color: var(--muted);
            }

            input {
                width: 100%;
                padding: 12px 14px;
                border-radius: 10px;
                border: 1px solid var(--border);
                font-size: 15px;
                background: #f9faf8;
            }

            input:focus {
                outline: 2px solid #cfe7dc;
                border-color: #b7d7c8;
                background: #ffffff;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: var(--accent);
                color: var(--accent-ink);
                font-size: 12px;
                border: none;
                border-radius: 10px;
                padding: 12px 16px;
                font-weight: 600;
                cursor: pointer;
                text-decoration: none;
            }

            .btn.secondary {
                background: var(--blue);
            }

            .btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .alert {
                padding: 12px 14px;
                border-radius: 10px;
                font-size: 14px;
            }

            .alert.ok {
                background: #e9f7f1;
                color: #116a4b;
                border: 1px solid #c9eadc;
            }

            .alert.error {
                background: #fdecea;
                color: #8a1f17;
                border: 1px solid #f7c7c3;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            .table th,
            .table td {
                padding: 12px 10px;
                border-bottom: 1px solid var(--border);
                text-align: left;
            }

            .table th {
                color: var(--muted);
                font-weight: 600;
            }

            .tag {
                display: inline-flex;
                align-items: center;
                background: #edf2ff;
                color: #2a4fbf;
                padding: 4px 8px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 600;
            }

            .receipt a {
                color: var(--blue);
                text-decoration: none;
                font-weight: 600;
            }

            .empty {
                padding: 16px;
                border: 1px dashed var(--border);
                border-radius: 12px;
                color: var(--muted);
                font-size: 14px;
            }

            .pager {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .pager-info {
                font-size: 14px;
                color: var(--muted);
            }

            @media (max-width: 720px) {
                .row {
                    flex-direction: column;
                    align-items: stretch;
                }
                .table thead {
                    display: none;
                }
                .table tr {
                    display: grid;
                    gap: 6px;
                    padding: 12px 0;
                }
                .table td {
                    border: none;
                    padding: 0;
                }
                .pager {
                    flex-direction: column;
                    align-items: stretch;
                }
            }
        </style>
    </head>
    <body>
        <div class="shell">
            <div class="headline">
                <h1>Lista de gastos</h1>
            </div>

            <div class="card">
                <div class="row">
                    <a class="btn" href="/expenses/create">Registrar gasto</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn secondary" type="submit">Cerrar sesión</button>
                    </form>
                </div>

                <div id="feedback"></div>
                <div id="list"></div>

                <div class="pager" id="pager" style="display: none;">
                    <button class="btn secondary" id="prevBtn">Anterior</button>
                    <div class="pager-info" id="pageInfo"></div>
                    <button class="btn secondary" id="nextBtn">Siguiente</button>
                </div>
            </div>
        </div>

        <script>
            const feedback = document.getElementById('feedback');
            const list = document.getElementById('list');
            const pager = document.getElementById('pager');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const pageInfo = document.getElementById('pageInfo');

            let currentPage = 1;
            let lastPage = 1;

            function showMessage(type, message) {
                feedback.innerHTML = `<div class="alert ${type}">${message}</div>`;
            }

            function renderTable(items) {
                if (!items.length) {
                    list.innerHTML = '<div class="empty">No hay gastos registrados.</div>';
                    return;
                }

                let rows = items.map(item => {
                    const category = item.category?.name ? `<span class="tag">${item.category.name}</span>` : '-';
                    const receipt = item.receipt_url
                        ? `<a href="${item.receipt_url}" target="_blank" rel="noopener">Ver</a>`
                        : '-';
                    return `
                        <tr>
                            <td>${item.invoiced_at ?? '-'}</td>
                            <td>${category}</td>
                            <td>${item.ruc ?? '-'}</td>
                            <td>${item.amount ?? '-'}</td>
                            <td class="receipt">${receipt}</td>
                        </tr>
                    `;
                }).join('');

                list.innerHTML = `
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Categoría</th>
                                <th>RUC</th>
                                <th>Monto</th>
                                <th>Comprobante</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rows}
                        </tbody>
                    </table>
                `;
            }

            function renderPager(meta) {
                if (!meta) {
                    pager.style.display = 'none';
                    return;
                }

                currentPage = meta.current_page;
                lastPage = meta.last_page;

                pageInfo.textContent = `Página ${meta.current_page} de ${meta.last_page} · Total ${meta.total}`;
                prevBtn.disabled = meta.current_page <= 1;
                nextBtn.disabled = meta.current_page >= meta.last_page;
                pager.style.display = 'flex';
            }

            async function loadExpenses(page = 1) {
                feedback.innerHTML = '';
                list.innerHTML = '';

                try {
                    const response = await fetch(`/api/expenses?page=${page}&per_page=10`, {
                        headers: { 'Accept': 'application/json' }
                    });

                    const data = await response.json();
                    if (response.ok && data.status === 'success') {
                        showMessage('ok', data.message || 'Lista cargada.');
                        renderTable(data.data || []);
                        renderPager(data.meta || null);
                    } else {
                        showMessage('error', data.message || 'No se pudo cargar la lista.');
                    }
                } catch (error) {
                    showMessage('error', 'No se pudo conectar con el servidor.');
                }
            }

            prevBtn.addEventListener('click', () => loadExpenses(currentPage - 1));
            nextBtn.addEventListener('click', () => loadExpenses(currentPage + 1));
            loadExpenses(1);
        </script>
    </body>
</html>
