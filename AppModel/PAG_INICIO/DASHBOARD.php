<?php
session_start();

$tipo_usuario = isset($_SESSION['tipo_usuario']) ? $_SESSION['tipo_usuario'] : 'USUARIO';
$nombre_usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';
?>
<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>ShopMate Dashboard</title>
        <link rel="stylesheet" href="styles.css">
        <style>
            body {
                background-color: #f8fafc;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
                padding: 0;
            }

            /* Hero Section con Animación */
            .hero-section {
                position: relative;
                height: 300px;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                text-align: center;
                margin-bottom: 40px;
            }

            .hero-bg {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(45deg, #176d7a, #2ca8c6, #176d7a);
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
                z-index: 1;
            }

            /* Partículas flotantes (simuladas con CSS) */
            .particle {
                position: absolute;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                animation: float 20s infinite linear;
                z-index: 2;
            }

            .p1 {
                width: 80px;
                height: 80px;
                top: 10%;
                left: 10%;
                animation-duration: 25s;
            }

            .p2 {
                width: 120px;
                height: 120px;
                top: 60%;
                left: 80%;
                animation-duration: 30s;
                animation-delay: -5s;
            }

            .p3 {
                width: 50px;
                height: 50px;
                top: 40%;
                left: 40%;
                animation-duration: 18s;
                animation-delay: -10s;
            }

            .p4 {
                width: 100px;
                height: 100px;
                top: 80%;
                left: 20%;
                animation-duration: 22s;
                animation-delay: -2s;
            }

            @keyframes gradientBG {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }

            @keyframes float {
                0% {
                    transform: translateY(0) rotate(0deg);
                }

                100% {
                    transform: translateY(-100vh) rotate(360deg);
                }
            }

            .hero-content {
                position: relative;
                z-index: 3;
                padding: 20px;
                background: rgba(0, 0, 0, 0.2);
                border-radius: 16px;
                backdrop-filter: blur(5px);
                max-width: 800px;
            }

            .welcome-title {
                font-size: 3em;
                font-weight: 800;
                margin-bottom: 10px;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            }

            .welcome-subtitle {
                font-size: 1.2em;
                opacity: 0.95;
            }

            .dashboard-container {
                max-width: 1000px;
                margin: 0 auto;
                padding: 20px;
                position: relative;
                z-index: 10;
                margin-top: -50px;
                /* Superponer ligeramente al hero */
            }

            .quick-actions {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }

            .action-card {
                background: white;
                padding: 30px;
                border-radius: 16px;
                text-decoration: none;
                color: #334155;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.5);
            }

            .action-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(23, 109, 122, 0.15);
            }

            .action-icon {
                font-size: 3em;
                margin-bottom: 15px;
                background: linear-gradient(135deg, #176d7a, #2ca8c6);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .action-title {
                font-weight: 700;
                font-size: 1.2em;
                margin-bottom: 8px;
            }

            .action-desc {
                font-size: 0.95em;
                color: #64748b;
                line-height: 1.4;
            }
        </style>
    </head>

    <body>
        <?php require_once __DIR__ . '/navbar.php';
        echo renderNavbar(); ?>

        <div class="hero-section">
            <div class="hero-bg"></div>
            <div class="particle p1"></div>
            <div class="particle p2"></div>
            <div class="particle p3"></div>
            <div class="particle p4"></div>

            <div class="hero-content">
                <div class="welcome-title">¡Hola, <?php echo htmlspecialchars($nombre_usuario); ?>!</div>
                <div class="welcome-subtitle">Bienvenido al futuro de tus compras en ShopMate.</div>
            </div>
        </div>

        <div class="dashboard-container">
            <div class="quick-actions">
                <a href="../USUARIO/VER_PRODUCTOS.php" class="action-card">
                    <div class="action-icon">&#128722;</div>
                    <div class="action-title">Explorar</div>
                    <div class="action-desc">Descubre productos únicos y ofertas increíbles.</div>
                </a>

                <a href="../USUARIO/AÑADIR_PRODUCTO.php" class="action-card">
                    <div class="action-icon">&#128228;</div>
                    <div class="action-title">Vender</div>
                    <div class="action-desc">Convierte tus artículos en dinero extra hoy mismo.</div>
                </a>

                <a href="../USUARIO/chat.php" class="action-card">
                    <div class="action-icon">&#128172;</div>
                    <div class="action-title">Mensajes</div>
                    <div class="action-desc">Conecta con compradores y vendedores al instante.</div>
                </a>

                <a href="../USUARIO/REVISAR_ESTADISTICAS.php" class="action-card">
                    <div class="action-icon">&#128202;</div>
                    <div class="action-title">Estadísticas</div>
                    <div class="action-desc">Analiza tu rendimiento y crecimiento en la plataforma.</div>
                </a>
            </div>
        </div>
    </body>

</html>