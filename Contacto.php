<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f2f5f9;
        }

        .navbar-ut {
            background-color: #003B71;
        }

        .formulario-ut {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 59, 113, 0.1);
        }

        .formulario-ut h1 {
            color: #003B71;
            font-size: 30px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .formulario-ut .form-control {
            border-radius: 8px;
            border: 1px solid #D5DFEA;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .formulario-ut .form-control:focus {
            border-color: #003B71;
            box-shadow: 0 0 0 3px rgba(0, 59, 113, 0.12);
            outline: none;
        }

        .formulario-ut .form-label {
            color: #003B71;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .btn-ut {
            background-color: #003B71;
            border-color: #003B71;
            color: #ffffff;
            padding: 11px 28px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-ut:hover {
            background-color: #00294F;
            border-color: #00294F;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 59, 113, 0.2);
        }

        .btn-ut:focus,
        .btn-ut:active {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 59, 113, 0.20);
        }

        .tabla-ut thead tr {
            background-color: #003B71;
        }

        .tabla-ut thead th {
            background-color: #003B71;
            color: #ffffff;
            font-weight: 600;
            padding: 16px;
            text-align: center;
        }

        .tabla-ut th {
            color: #ffffff;
            font-weight: 600;
            padding: 16px;
            border-color: #003B71;
            text-align: center;
        }

        .tabla-ut td {
            padding: 14px;
            vertical-align: middle;
        }

        .btn-eliminar-ut {
            background-color: #dc3545;
            border-color: #dc3545;
            border-radius: 7px;
            padding: 10px 13px;
            transition: all 0.3s ease;
        }

        .btn-eliminar-ut:hover {
            background-color: #b02a37;
            border-color: #b02a37;
            transform: translateY(-2px);
        }

        .btn-actualizar-ut {
            background-color: #003B71;
            border-color: #003B71;
            border-radius: 7px;
            padding: 10px 13px;
            transition: all 0.3s ease;
        }

        .btn-actualizar-ut:hover {
            background-color: #00294F;
            border-color: #00294F;
            transform: translateY(-2px);
        }

        .footer-ut {
            background-color: #003B71;
            padding: 20px 15px;
            margin-top: 40px;
        }

        .footer-ut p {
            font-size: 14px;
            font-weight: 400;
            margin: 0;
        }

        .tabla-ut tbody tr:hover {
            background-color: #e5eff9;
            transition: background-color 0.3s ease;
        }

        .tabla-ut tbody tr:not(:first-child):nth-child(even) {
            background-color: #f2f5f9;
        }

        .tabla-ut tbody tr:not(:first-child):nth-child(odd) {
            background-color: #ffffff;
        }

        .tabla-ut tbody tr:not(:first-child):hover {
            background-color: #e5eff9;
            transition: background-color 0.3s ease;
        }

        .menu-hamburguesa {
            border: none;
            outline: none;
            padding: 8px;
            width: 45px;
            height: 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 6px;
        }

        .hamburguesa-linea {
            width: 27px;
            height: 3px;
            background-color: #ffffff;
            border-radius: 5px;
            transition: all 0.35s ease;
        }

        .menu-hamburguesa[aria-expanded="true"]
        .hamburguesa-linea:nth-child(1) {
            transform: rotate(45deg) translateY(9px);
        }

        .menu-hamburguesa[aria-expanded="true"]
        .hamburguesa-linea:nth-child(2) {
            opacity: 0;
        }

        .menu-hamburguesa[aria-expanded="true"]
        .hamburguesa-linea:nth-child(3) {
            transform: rotate(-45deg) translateY(-9px);
        }

        .buscador-contenedor {
            max-width: 450px;
            margin: 0 0 20px auto;
        }

        .buscador-ut {
            border-radius: 8px;
            border: 1px solid #D5DFEA;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .buscador-ut:focus {
            border-color: #003B71;
            box-shadow: 0 0 0 3px rgba(0, 59, 113, 0.12);
        }

        .controles-tabla{
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .controles-tabla select {
            height: 45px;
            padding: 8px 15px;
            line-height: normal;
            cursor: pointer;
        }

        .controles-tabla .buscador-ut {
            width: 100%;
            max-width: 100%;
            height: 45px;
            padding: 8px 15px;
            line-height: 1.5;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            .controles-tabla {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>
<body>

    <header>
    <nav class="navbar navbar-expand-md navbar-dark px-3 mb-4 navbar-ut">
        <div class="container-fluid">
        <img src="LOGO UT.png" alt="LOGO UT.png" class="navbar-brand">
        <a class="navbar-brand fw-bold" href="#"></a>
        <button class="navbar-toggler menu-hamburguesa collapsed" 
                type="button" 
                data-toggle="collapse" 
                data-target="#navbarNav" 
                aria-controls="navbarNav" 
                aria-expanded="false" 
                aria-label="abrir menú">

            <span class="hamburguesa-linea"></span>
            <span class="hamburguesa-linea"></span>
            <span class="hamburguesa-linea"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link active" href="index.html">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="Cursos.html">Cursos</a></li>
            <li class="nav-item"><a class="nav-link" href="Nosotros.html">Nosotros</a></li>
            <li class="nav-item"><a class="nav-link" href="Contacto.php">Contacto</a></li>
            <li class="nav-item"><a class="nav-link" href="Alumnos.php">Alumnos</a></li>

            </ul>
        </div>
        </div>
    </nav>
    </header>

    <div class="container my-5">
        <div class="formulario-ut">
            <h1>Contactanos aqui</h1>
            <div>
                <form action="Contacto.php" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido:</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="terminos" name="terminos" required>
                        <label class="form-check-label" for="terminos">Acepto los términos de privacidad</label>
                    </div>
                    <div class="mb-3">
                        <label for="comentarios" class="form-label">Comentarios:</label>
                        <textarea class="form-control" id="comentarios" name="comentarios"   rows="3"></textarea>
                    </div>
                    <button type="submit" name="registrar" class="btn btn-primary btn-ut">Registrarse</button>
                </form>
            </div>
        </div>
    </div>
<?php

require_once "conexion.php";

$base = new Database();
$conn = $base->connect();

if (isset($_POST['registrar'])){

$SQL = "insert into contacto (nombre, apellido, correo, telefono, mensaje) values (:nombre, :apellido, :correo, :telefono, :mensaje)";
$stmt = $conn->prepare($SQL);


$stmt->bindParam(':nombre', $_POST['nombre']);
$stmt->bindParam(':apellido', $_POST['apellido']);
$stmt->bindParam(':correo', $_POST['email']);
$stmt->bindParam(':telefono', $_POST['telefono']);
$stmt->bindParam(':mensaje', $_POST['comentarios']);
$stmt->execute();
}

if(isset($_POST['actualizar'])) {
$SQL = "UPDATE contacto SET nombre=:nombre, apellido=:apellido, correo=:correo, telefono=:telefono, mensaje=:mensaje WHERE Idcontacto=:Idcontacto";
$stmt = $conn->prepare($SQL);

$stmt->bindParam(':nombre', $_POST['nombre']);
$stmt->bindParam(':apellido', $_POST['apellido']);
$stmt->bindParam(':correo', $_POST['email']);
$stmt->bindParam(':telefono', $_POST['telefono']);
$stmt->bindParam(':mensaje', $_POST['comentarios']);
$stmt->bindParam(':Idcontacto', $_POST['Idcontacto']);
$stmt->execute();
}

if(isset($_POST['eliminar'])) {
$SQL = "DELETE FROM contacto WHERE Idcontacto=:Idcontacto";
$stmt = $conn->prepare($SQL);
$stmt->bindParam(':Idcontacto', $_POST['Idcontacto']);
$stmt->execute();
}

$SQL = $conn->query("SELECT * FROM contacto");
$contacto = $SQL->fetchAll(PDO::FETCH_ASSOC);

echo "<div class='container my-4'>";
echo "<h2>Datos de Contacto</h2>";
echo "<div class='controles-tabla'>";
echo "<input type='text' id='buscadorContactos'
class='form-control buscador-ut'
placeholder='Buscar contactos...'>";

echo "<select id='ordenarContactos' class='form-control buscador-ut'>";

echo "<option value=''>Ordenar por...</option>";
echo "<option value='apellido-asc'>Apellido (A-Z)</option>";
echo "<option value='apellido-desc'>Apellido (Z-A)</option>";
echo "<option value='nombre-asc'>Nombre (A-Z)</option>";
echo "<option value='nombre-desc'>Nombre (Z-A)</option>";

echo "</select>";

echo "</div>";
echo "<div class='table-responsive'>";
echo "<table class='table table-bordered table-hover align-middle tabla-ut'>
    <thead>
     <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Correo</th>
        <th>Telefono</th>
        <th>Mensaje</th>  
        <th>       </th>
    </tr>
    </thead>
    <tbody>";
echo "</div>";

foreach ($contacto as $conta){
    echo "<tr class='fila-contacto'>";
    echo "<td>" . $conta['nombre'] . "</td>";
    echo "<td>" . $conta['apellido'] . "</td>";
    echo "<td>" . $conta['correo'] . "</td>";
    echo "<td>" . $conta['telefono'] . "</td>";
    echo "<td>" . $conta['mensaje'] . "</td>";

    echo "<td>";
    echo "  <button type=button' name='eliminar' class='btn btn-danger btn-eliminar-ut'
    data-toggle='modal'
    data-target='#eliminarModal".$conta['Idcontacto']."'>
    <i class='bi bi-trash'></i>
    </button>";

    echo "  <button type='button' name='actualizar' class='btn btn-primary btn-actualizar-ut'
    data-toggle='modal'
    data-target='#actualizarModal".$conta['Idcontacto']."'>
    <i class='bi bi-arrow-clockwise'></i>
    </button>";
    echo "</td>";

    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

foreach ($contacto as $conta) {
    ?>
    <div class="modal fade" id="eliminarModal<?php echo $conta['Idcontacto']; ?>" tabindex="-1" aria-labelledby="eliminarModalLabel<?php echo $conta['Idcontacto']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eliminarModalLabel<?php echo $conta['Idcontacto']; ?>">Eliminar Contacto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas eliminar este contacto?</p>
                    <form action="Contacto.php" method="POST">
                        <input type="hidden" name="Idcontacto" value="<?= $conta['Idcontacto'] ?>">
                        <button type="submit" name="eliminar" class="btn btn-danger">Eliminar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
}

foreach ($contacto as $conta) {
    ?>
    <div class ="modal fade" id="actualizarModal<?php echo $conta['Idcontacto']; ?>" tabindex="-1" aria-labelledby="actualizarModalLabel<?php echo $conta['Idcontacto']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actualizarModalLabel<?php echo $conta['Idcontacto']; ?>">Actualizar Contacto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="Contacto.php" method="POST">
                        <input type="hidden" name="Idcontacto" value="<?= $conta['Idcontacto'] ?>"> 
                        <div class="mb-3">
                            <label for="nombre<?php echo $conta['Idcontacto']; ?>" class="form-label">Nombre:</label>
                            <input type="text" class="form-control" id="nombre<?php echo $conta['Idcontacto']; ?>" name="nombre" value="<?= $conta['nombre'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido<?php echo $conta['Idcontacto']; ?>" class="form-label">Apellido:</label>
                            <input type="text" class="form-control" id="apellido<?php echo $conta['Idcontacto']; ?>" name="apellido" value="<?= $conta['apellido'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email<?php echo $conta['Idcontacto']; ?>" class="form-label">Correo electrónico:</label>
                            <input type="email" class="form-control" id="email<?php echo $conta['Idcontacto']; ?>" name="email" value="<?= $conta['correo'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono<?php echo $conta['Idcontacto']; ?>" class="form-label">Teléfono:</label>
                            <input type="tel" class="form-control" id="telefono<?php echo $conta['Idcontacto']; ?>" name="telefono" value="<?= $conta['telefono'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="comentarios<?php echo $conta['Idcontacto']; ?>" class="form-label">Comentarios:</label>
                            <textarea class="form-control" id="comentarios<?php echo $conta['Idcontacto']; ?>" name="comentarios" rows="3"><?= $conta['mensaje']?></textarea>
                        </div>
                        <button type="submit" name="actualizar" class="btn btn-primary">Actualizar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php
}
?>
    


    <!-- PIE DE PÁGINA -->
    <footer class="footer-ut text-white text-center py-3 mt-auto">
    <p class="m-0">&copy; 2026 UT Mayab. Todos los derechos reservados.</p>
    </footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
const buscador = document.getElementById('buscadorContactos');
const selectorOrden = document.getElementById('ordenarContactos');
const tabla = document.querySelector('.tabla-ut');
const cuerpoTabla = tabla.querySelector('tbody');

function actualizarTabla() {

    const filtro = buscador.value.toLowerCase().trim();
    const orden = selectorOrden.value;

    const filas = Array.from(
        cuerpoTabla.querySelectorAll('.fila-contacto')
    );

    // Ordenar contactos
    filas.sort(function(a, b) {

        let columna = 0;
        let direccion = 1;

        if (orden === 'apellido-asc') {
            columna = 1;
            direccion = 1;
        } else if (orden === 'apellido-desc') {
            columna = 1;
            direccion = -1;
        } else if (orden === 'nombre-asc') {
            columna = 0;
            direccion = 1;
        } else if (orden === 'nombre-desc') {
            columna = 0;
            direccion = -1;
        }

        const textoA = a.cells[columna].textContent.trim();
        const textoB = b.cells[columna].textContent.trim();

        return direccion * textoA.localeCompare(
            textoB,
            'es',
            { sensitivity: 'base' }
        );
    });

    // Mostrar resultados de búsqueda
    filas.forEach(function(fila) {

        const contenido = fila.textContent.toLowerCase();

        fila.style.display = contenido.includes(filtro) ? '' : 'none';

        cuerpoTabla.appendChild(fila);

    });
}

buscador.addEventListener('input', actualizarTabla);
selectorOrden.addEventListener('change', actualizarTabla);
</script>
</body>
</html>
