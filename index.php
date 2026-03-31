<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Contable - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>

        body {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .header-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            margin-bottom: 50px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .logo-placeholder {
            width: 120px;
            height: 120px;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 2px dashed #ccc;
            color: #666;
            font-weight: bold;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            border-bottom: 4px solid #1a3a5a;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-bottom-color: #2d5a27;
        }

        .btn-card {
            display: block;
            width: 100%;
            padding: 12px;
            background: #1a3a5a;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-card:hover {
            background: #2d5a27;
            text-decoration: none;
        }

        .section-title {
            grid-column: 1 / -1;
            text-align: left;
            margin-top: 30px;
            font-size: 1.4rem;
            border-bottom: none;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="header-section">
<div class="logo-container">
    <img src="logo_u.png" alt="Logo Universidad Galileo" style="width: 100%; height: auto; border-radius: 10px;">
</div>
            <h1>CONTABILIDAD</h1>
            <p>David Ortega - 24000532</p>
        </div>
    </div>

    <div class="grid-container">
        <h2 class="section-title">MANTENIMIENTO</h2>
        
        <div class="card">
            <strong>Cuentas</strong>
            <a href="Cuentas/agregar.php" class="btn-card">Agregar</a>
            <a href="Cuentas/listar.php" class="btn-card">Listar</a>
        </div>

        <div class="card">
            <strong>Partidas</strong>
            <a href="Partidas/agregar.php" class="btn-card">Agregar</a>
            <a href="Partidas/listar.php" class="btn-card">Listar</a>
        </div>

        <h2 class="section-title">REPORTES</h2>
        
        <div class="card">
            <strong>Libro Diario</strong>
            <a href="Reportes/LibroDiario.php" class="btn-card">Ver Reporte</a>
        </div>

        <div class="card">
            <strong>Libro Mayor</strong>
            <a href="Reportes/LibroMayor.php" class="btn-card">Ver Reporte</a>
        </div>

        <div class="card">
            <strong>Balance</strong>
            <a href="Reportes/BalanceSaldos.php" class="btn-card">Ver Reporte</a>
        </div>
    </div>
</div>

</body>
</html>