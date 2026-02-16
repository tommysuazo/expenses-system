<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registrar Gasto | Control de Gastos</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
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
                max-width: 720px;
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

            .actions {
                display: flex;
                gap: 10px;
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .actions .btn {
                min-width: 140px;
            }

            .grid {
                display: grid;
                gap: 12px;
            }

            .grid.two {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }

            label {
                font-size: 14px;
                color: var(--muted);
            }

            input,
            select {
                width: 100%;
                padding: 12px 14px;
                border-radius: 10px;
                border: 1px solid var(--border);
                font-size: 15px;
                background: #f9faf8;
            }

            input:focus,
            select:focus {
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
                opacity: 0.7;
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

            .errors {
                margin: 0;
                padding-left: 18px;
            }
        </style>
    </head>
    <body>
        <div class="shell">
            <div class="headline">
                <h1>Registrar Gasto</h1>
            </div>

            <div class="card">
                <div class="actions">
                    <a class="btn secondary" href="/expenses">Volver al listado</a>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn secondary" type="submit">Cerrar sesión</button>
                    </form>
                </div>

                <form id="expenseForm" class="grid" autocomplete="off">
                    <div class="grid two">
                        <div class="grid">
                            <label for="amount">Monto</label>
                            <input id="amount" name="amount" type="number" step="0.01" min="0.01" required>
                        </div>
                        <div class="grid">
                            <label for="category">Categoría</label>
                            <select id="category" name="expense_category_id" required>
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid two">
                        <div class="grid">
                            <label for="ruc">RUC</label>
                            <input id="ruc" name="ruc" type="text" maxlength="11" required>
                        </div>
                        <div class="grid">
                            <label for="invoiced_at">Fecha y hora</label>
                            <input id="invoiced_at" name="invoiced_at" type="datetime-local" required>
                        </div>
                    </div>

                    <div class="grid">
                        <label for="receipt">Comprobante (jpg, png, pdf)</label>
                        <input id="receipt" name="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>

                    <div class="actions">
                        <button class="btn" id="submitBtn" type="submit">Guardar gasto</button>
                    </div>

                    <div id="feedback"></div>
                </form>
            </div>
        </div>

        <script>
            const form = document.getElementById('expenseForm');
            const submitBtn = document.getElementById('submitBtn');
            const feedback = document.getElementById('feedback');
            const categorySelect = document.getElementById('category');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function showMessage(type, message, errors) {
                let html = `<div class="alert ${type}">${message}</div>`;

                if (errors && Object.keys(errors).length) {
                    html += '<ul class="errors">';
                    Object.values(errors).forEach(messages => {
                        messages.forEach(text => {
                            html += `<li>${text}</li>`;
                        });
                    });
                    html += '</ul>';
                }

                feedback.innerHTML = html;
            }

            async function loadCategories() {
                try {
                    const response = await fetch('/api/expense-categories', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();

                    if (response.ok && data.status === 'success') {
                        const items = data.data || [];
                        items.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.name;
                            categorySelect.appendChild(option);
                        });
                    } else {
                        showMessage('error', data.message || 'No se pudieron cargar las categorías.');
                    }
                } catch (error) {
                    showMessage('error', 'No se pudo conectar con el servidor.');
                }
            }

            function toDateTimeString(value) {
                if (!value) return '';
                return value.replace('T', ' ') + ':00';
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                feedback.innerHTML = '';
                submitBtn.disabled = true;

                const formData = new FormData();
                formData.append('amount', form.amount.value.trim());
                formData.append('expense_category_id', form.expense_category_id.value);
                formData.append('ruc', form.ruc.value.trim());
                formData.append('invoiced_at', toDateTimeString(form.invoiced_at.value));
                formData.append('receipt', form.receipt.files[0]);

                try {
                    const response = await fetch('/api/expenses', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: formData,
                    });

                    const data = await response.json();
                    if (response.ok && data.status === 'success') {
                        showMessage('ok', data.message || 'Gasto registrado.');
                        form.reset();
                    } else {
                        showMessage('error', data.message || 'No se pudo registrar el gasto.', data.errors || null);
                    }
                } catch (error) {
                    showMessage('error', 'No se pudo conectar con el servidor.');
                } finally {
                    submitBtn.disabled = false;
                }
            });

            loadCategories();
        </script>
    </body>
</html>
