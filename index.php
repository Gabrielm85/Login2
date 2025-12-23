<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<?php include "./layout/headers/headers.php"; ?>
<link href="./css/login/login.css" rel="stylesheet">
</head>
<style>

#CreateLogin {
display: flex;
flex-direction: column;  /* ✅ VERTICAL SIEMPRE */
align-items: center;     /* ✅ Centrado */
gap: 1.5 rem;            /* ✅ Espacio entre elementos */
text-align: center;
}

#ButtomSession {
padding-left: 2.5rem;
padding-right: 2.5rem;
background-color: #0b6938;
color: white;
}

#error {
color: red;
}

#BackRound {
width: 200px;
}

/* FONDO FIJO A TODA LA PANTALLA - NUEVO */
#intro-example {
/* Altura completa de la ventana */
height: 100vh;
min-height: 100vh;

/* Fondo fijo que cubre toda la pantalla */
background-image: url("https://sacyp.mx/public/BackRound.png");
background-size: cover;      /* Cubre toda el área */
background-position: center; /* Centrado */
background-repeat: no-repeat;
background-attachment: fixed; /* FIJO al hacer scroll */

/* Para móviles (performance) */
background-attachment: scroll;
}

.card-body {
width: 400px !important;
}

/* Media queries OPTIMIZADAS - solo ajustes menores */
@media (max-width: 991px) {
.card {
top: -50px !important;
}

.card-body {
width: 375px !important;
height: 480px !important;
}
}

/* Solo ajustes específicos para botón */
@media (min-width: 1028px) {
#ButtomSession {
width: 330px;
height: 50px;  /* ✅ Corregido */
}
}

</style>
<body>
    <header>
        <div id="intro-example" class="container-fluid p-1 text-center bg-image">
            <div class="mask">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-white">
                        <div class="card">
                            <div class="card-body">
                                <img id="BackRound" src="./public/SACCYP.png" alt="SACCYP">
                                <form action="./src/Auth/login.php" method="POST">
                                    <div
                                        class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                                        <p class="lead fw-normal mb-0 me-3"></p>
                                    </div>
                                    <?php
                                        if (isset($_GET['error']) && $_GET['error'] == 1) {
                                        echo '<p id="error">Por favor, inicie sesión para acceder a esta página.</p>';
                                        }
                                        if (isset($_GET['error']) && $_GET['error'] == 2) {
                                        echo '<p id="error">Usuario y/o contraseña incorrectas</p>';
                                        }
                                        if (isset($_GET['error']) && $_GET['error'] == 3) {
                                        echo '<p id="error">Contacte a sistemas</p>';
                                        }
                                        ?> 
                                    <!-- Email input -->
                                    <div class="mb-4">
                                        <label for="form3Example3" class="form-label">Usuario</label>
                                        <input type="email" id="form3Example3" class="form-control form-control-lg"
                                            placeholder="Ingresar usuario" name="username" />
                                    </div>

                                    <!-- Password input -->
                                    <div class="mb-3">
                                        <label for="form3Example4" class="form-label">Contraseña</label>
                                        <input type="password" id="form3Example4" class="form-control form-control-lg"
                                            placeholder="Ingresar contraseña" name="password" />
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <!-- Checkbox -->
                                    </div>

                                    <div id="CreateLogin" class="mt-4 pt-2">
                                        <button id="ButtomSession" type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg">
                                            Inicio de sesión
                                        </button>
                                        <a href="https://sacyp.mx/HelpDesk.php">¿Necesitas ayuda?</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Background image -->
    </header>
</body>

</html>