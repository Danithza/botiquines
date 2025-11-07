<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Extintores</title>
    <link rel="stylesheet" href="../assets/css/navbar.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <a href="../index.php" class="navbar-logo">
                <img src="../assets/img/Logo.jpg" alt="Logo" class="logo">
                <span class="navbar-title">Dashboard - Sistema Extintores</span>
            </a>
        </div>

        <!-- Menú Hamburguesa - SIEMPRE VISIBLE -->
        <button class="navbar-toggle" id="navbarToggle">
            <span>Vistas</span>
        </button>

        <!-- Menú de Navegación -->
        <div class="navbar-menu" id="navbarMenu">
            <ul class="navbar-links">
                <li><a href="../views/administrativos.php" onclick="closeMenu()">Administrativos</a></li>
                <li><a href="../views/eds_liquidos.php" onclick="closeMenu()">EDS Líquidos</a></li>
                <li><a href="../views/eds_gnv.php" onclick="closeMenu()">EDS GNV</a></li>
                <li><a href="../views/cuartos_gnv.php" onclick="closeMenu()">Cuartos GNV</a></li>
                <li><a href="../views/gabinetes.php" onclick="closeMenu()">Gabinetes</a></li>
                <li><a href="../views/cajas.php" onclick="closeMenu()">Caja Incendio</a></li>
            </ul>

            <a href="../logout.php" class="btn-logout" onclick="closeMenu()">Salir</a>
        </div>
    </nav>

    <script>
        const navbarToggle = document.getElementById('navbarToggle');
        const navbarMenu = document.getElementById('navbarMenu');

        // Abrir/cerrar menú hamburguesa
        navbarToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            navbarMenu.classList.toggle('active');
        });

        // Cerrar menú al hacer clic en un enlace
        function closeMenu() {
            navbarToggle.classList.remove('active');
            navbarMenu.classList.remove('active');
        }

        // Cerrar menú al hacer clic fuera de él
        document.addEventListener('click', function(event) {
            const isClickInsideNavbar = event.target.closest('.navbar');
            if (!isClickInsideNavbar && navbarMenu.classList.contains('active')) {
                closeMenu();
            }
        });
    </script>
</body>
</html>