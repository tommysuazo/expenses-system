<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registro | Control de Gastos</title>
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
                max-width: 560px;
                display: grid;
                gap: 18px;
                margin: 32px auto 0;
            }

            .headline {
                display: grid;
                gap: 6px;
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

            .actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .actions > * {
                flex: 1 1 0;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: var(--accent);
                color: var(--accent-ink);
                font-size: 12px;
                font-weight: bold;
                border: none;
                border-radius: 10px;
                padding: 12px 16px;
                font-weight: 600;
                cursor: pointer;
                text-decoration: none;
            }

            .btn:disabled {
                opacity: 0.7;
                cursor: not-allowed;
            }

            .btn.secondary {
                background: #1f5fbf;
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
                <h1>Registro de Empleado</h1>
            </div>

            <form id="registerForm" class="card" autocomplete="off">
                <div class="grid two">
                    <div class="grid">
                        <label for="first_name">Nombres</label>
                        <input id="first_name" name="first_name" type="text" required>
                    </div>
                    <div class="grid">
                        <label for="last_name">Apellidos</label>
                        <input id="last_name" name="last_name" type="text" required>
                    </div>
                </div>

                <div class="grid">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" required>
                </div>

                <div class="grid">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" required>
                </div>

                <div class="actions">
                    <button type="submit" id="submitBtn" class="btn">Crear cuenta</button>
                    <a class="btn secondary" href="/login">Iniciar sesión</a>
                </div>

                <div id="feedback"></div>
            </form>
        </div>

        <script>
            const form = document.getElementById('registerForm');
            const feedback = document.getElementById('feedback');
            const submitBtn = document.getElementById('submitBtn');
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

            function showErrorsOnly(errors) {
                let html = '<div class="alert error"><ul class="errors">';
                Object.values(errors).forEach(messages => {
                    messages.forEach(text => {
                        html += `<li>${text}</li>`;
                    });
                });
                html += '</ul></div>';
                feedback.innerHTML = html;
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                feedback.innerHTML = '';
                submitBtn.disabled = true;

                const payload = {
                    first_name: form.first_name.value.trim(),
                    last_name: form.last_name.value.trim(),
                    email: form.email.value.trim(),
                    password: form.password.value,
                };

                try {
                    const response = await fetch('/api/auth/register', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await response.json();
                    if (response.ok && data.status === 'success') {
                        showMessage('ok', data.message || 'Usuario registrado exitosamente.');
                        form.reset();
                    } else if (response.status === 422 && data.errors) {
                        showErrorsOnly(data.errors);
                    } else {
                        showMessage('error', data.message || 'No se pudo registrar el usuario.', data.errors || null);
                    }
                } catch (error) {
                    showMessage('error', 'No se pudo conectar con el servidor.');
                } finally {
                    submitBtn.disabled = false;
                }
            });
        </script>
    </body>
</html>
