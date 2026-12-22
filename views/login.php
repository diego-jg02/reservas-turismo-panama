<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo - Panamá Turismo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
        :root {
            --turquesa:        #0090A8;
            --turquesa-claro:  #4EC8C0;
            --turquesa-suave:  #A8DEDC;
            --palma:           #3D6B35;
            --palma-oscuro:    #1E3D18;
            --arena:           #F2EDE4;
            --arena-dorada:    #C8A96E;
            --arena-clara:     #FAF7F2;
            --oceano:          #003D5C;
            --blanco:          #FFFFFF;
            --gris:            #6B7280;
            --negro:           #0F1E2A;
        }

        body {
            font-family: 'DM Sans', Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #001e30 0%, #003d5c 50%, #0a5c4a 100%);
            position: relative;
            color: var(--negro);
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 65% 35%, rgba(78, 200, 192, 0.4) 0%, transparent 55%),
                radial-gradient(circle at 15% 75%, rgba(0, 61, 92, 0.5) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            min-height: 100vh; /* ocupa toda la pantalla */
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 0 !important;   /* elimina py-5 */
            padding-bottom: 0 !important;
        }

        .row {
            width: 100%;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 20px 50px rgba(0, 20, 40, 0.35) !important;
            animation: fadeUp 0.6s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card-body h1 {
            font-family: 'DM Sans', Arial, sans-serif;
            font-weight: 700;
            Font-size: 24px;
            color: var(--negro);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--negro);
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #daeef0;
            background: var(--arena-clara);
            font-family: 'DM Sans', Arial, sans-serif;
            font-size: 14px;
            color: var(--negro);
            padding: 10px 14px;
            transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
        }

        .form-control:focus {
            border-color: var(--turquesa);
            box-shadow: 0 0 0 3px rgba(0, 144, 168, 0.12);
            background: #fff;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--turquesa), var(--turquesa-claro));
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            box-shadow: 0 6px 18px rgba(0, 144, 168, 0.4);
            transition: transform 0.25s, box-shadow 0.25s, background 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--turquesa-claro), var(--turquesa));
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(0, 144, 168, 0.5);
        }

        .alert-success {
            background: rgba(61, 107, 53, 0.08);
            border-color: rgba(61, 107, 53, 0.3);
            color: var(--palma);
        }

        .alert-danger {
            background: rgba(192, 57, 43, 0.08);
            border-color: rgba(192, 57, 43, 0.25);
            color: #c0392b;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h4 text-center mb-4">Panel Administrativo</h1>

                        <?php if ($flash): ?>
                            <div class="alert alert-<?= htmlspecialchars($flash['tipo'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($flash['mensaje'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <form action="index.php?controller=admin&action=autenticar" method="POST">
                            <div class="mb-3">
                                <label for="usuario" class="form-label">Usuario</label>
                                <input type="text" name="usuario" id="usuario" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>