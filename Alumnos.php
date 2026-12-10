
<?php
require_once 'conexion.php';

$base = new Database();
$conn = $base->connect();

// REGISTRAR ALUMNO
if (isset($_POST['registrar'])) {

    $SQL = "INSERT INTO alumnos
    (matricula, nombre, apellidopaterno, apellidomaterno, correo, telefono, carrera)
    VALUES
    (:matricula, :nombre, :apellidopaterno, :apellidomaterno, :correo, :telefono, :carrera)";

    $stmt = $conn->prepare($SQL);

    $stmt->bindParam(':matricula', $_POST['matricula']);
    $stmt->bindParam(':nombre', $_POST['nombre']);
    $stmt->bindParam(':apellidopaterno', $_POST['apellidopaterno']);
    $stmt->bindParam(':apellidomaterno', $_POST['apellidomaterno']);
    $stmt->bindParam(':correo', $_POST['correo']);
    $stmt->bindParam(':telefono', $_POST['telefono']);
    $stmt->bindParam(':carrera', $_POST['carrera']);

    $stmt->execute();

    header("Location: Alumnos.php");
    exit();
}

// ELIMINAR ALUMNO
if (isset($_POST['eliminar'])) {

    $matricula = $_POST['matricula'];

    $SQL = "DELETE FROM alumnos WHERE matricula = :matricula";

    $stmt = $conn->prepare($SQL);
    $stmt->bindParam(':matricula', $matricula);
    $stmt->execute();

    header("Location: Alumnos.php");
    exit();
}

// ACTUALIZAR ALUMNO
if (isset($_POST['actualizar'])) {

    $SQL = "UPDATE alumnos SET
    matricula = :matricula,
    nombre = :nombre,
    apellidopaterno = :apellidopaterno,
    apellidomaterno = :apellidomaterno,
    correo = :correo,
    telefono = :telefono,
    carrera = :carrera
    WHERE IdAlumno = :IdAlumno";

    $stmt = $conn->prepare($SQL);

    $stmt->bindParam(':matricula', $_POST['matricula']);
    $stmt->bindParam(':nombre', $_POST['nombre']);
    $stmt->bindParam(':apellidopaterno', $_POST['apellidopaterno']);
    $stmt->bindParam(':apellidomaterno', $_POST['apellidomaterno']);
    $stmt->bindParam(':correo', $_POST['correo']);
    $stmt->bindParam(':telefono', $_POST['telefono']);
    $stmt->bindParam(':carrera', $_POST['carrera']);
    $stmt->bindParam(':IdAlumno', $_POST['IdAlumno']);

    $stmt->execute();

    header("Location: Alumnos.php");
    exit();
}

// CONSULTAR ALUMNOS
$SQL = $conn->query("SELECT * FROM alumnos ORDER BY IdAlumno DESC");
$alumnos = $SQL->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de Alumnos - UT Mayab</title>

    <!-- Bootstrap 4.5.2 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

    <style>

        body {
            background-color: #F2F5F9;
        }

        .navbar-ut {
            background-color: #003B71;
        }

        .navbar-brand {
            width: 90px;
            height: 55px;
            object-fit: contain;
        }

        .formulario-alumnos {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.10);
        }

        .formulario-alumnos h1 {
            color: #003B71;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .titulo-tabla {
            color: #003B71;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-ut {
            background-color: #003B71;
            color: white;
        }

        .btn-ut:hover {
            background-color: #00264A;
            color: white;
        }

        .tabla-alumnos {
            background-color: white;
            border-radius: 10px;
            overflow-x: auto;
            padding: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .tabla-alumnos thead {
            background-color: #003B71;
            color: white;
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

        .acciones {
            min-width: 150px;
        }

    </style>
</head>

<body>

    <!-- ENCABEZADO -->
    <header>

        <nav class="navbar navbar-expand-md navbar-dark px-3 mb-4 navbar-ut">

            <div class="container-fluid">

                <a class="navbar-brand" href="Index.html">
                    <img src="LOGO UT.png" alt="Logo UT Mayab" class="navbar-brand">
                </a>

                <button class="navbar-toggler" type="button"
                    data-toggle="collapse" data-target="#navbarNav">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="Index.html">Inicio</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="Cursos.html">Cursos</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="Nosotros.html">Nosotros</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="Contacto.php">Contacto</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="Alumnos.php">Alumnos</a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>

    </header>


    <!-- FORMULARIO DE REGISTRO -->
    <div class="container my-5">

        <div class="formulario-alumnos">

            <h1>Registro de Alumnos</h1>

            <form action="Alumnos.php" method="POST">

                <div class="form-row">

                    <div class="form-group col-md-6">

                        <label for="matricula">Matrícula:</label>

                        <input type="text"
                            class="form-control"
                            id="matricula"
                            name="matricula"
                            maxlength="8"
                            minlength="8"
                            pattern="^[0-9]{8}$"
                            title="La matrícula debe tener exactamente 8 dígitos"
                            required>

                    </div>

                    <div class="form-group col-md-6">

                        <label for="nombre">Nombres:</label>

                        <input type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]+"
                            title="Solo se permiten letras"
                            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]/g, '')"
                            required>

                    </div>

                    <div class="form-group col-md-6">

                        <label for="apellidopaterno">Apellido paterno:</label>

                        <input type="text"
                            class="form-control"
                            id="apellidopaterno"
                            name="apellidopaterno"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]+"
                            title="Solo se permiten letras"
                            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]/g, '')"
                            required>

                    </div>

                    <div class="form-group col-md-6">

                        <label for="apellidomaterno">Apellido materno:</label>

                        <input type="text"
                            class="form-control"
                            id="apellidomaterno"
                            name="apellidomaterno"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]+"
                            title="Solo se permiten letras"
                            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÜüÑñ ]/g, '')"
                            required>

                    </div>

                    <div class="form-group col-md-6">

                        <label for="correo">Correo electrónico:</label>

                        <input type="email"
                            class="form-control"
                            id="correo"
                            name="correo"
                            required>

                    </div>

                    <div class="form-group col-md-6">

                        <label for="telefono">Teléfono:</label>

                        <input type="text"
                            class="form-control"
                            id="telefono"
                            name="telefono"
                            maxlength="10"
                            pattern="^[0-9]{10}$"
                            inputmode="numeric"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                            title="El teléfono debe tener exactamente 10 dígitos"
                            required>

                    </div>

                    <div class="form-group col-md-12">

                        <label for="carrera">Carrera:</label>

                        <select class="form-control" id="carrera" name="carrera" required>

                            <option value="">Seleccione una carrera</option>

                            <option value="Licenciatura en ingeneria en tecnologias de la informacion e innovacion digital">
                                Licenciatura en ingeniería en tecnologías de la información e innovación digital
                            </option>

                            <option value="Licenciatura en gastronomia">
                                Licenciatura en gastronomía
                            </option>

                            <option value="Ingeniería en mecanica automotriz">
                                Ingeniería en mecánica automotriz
                            </option>

                            <option value="Licenciatura en agricultura sustentable y protegida">
                                Licenciatura en agricultura sustentable y protegida
                            </option>

                        </select>

                    </div>

                </div>

                <button type="submit" name="registrar" class="btn btn-ut">
                    <i class="bi bi-person-plus-fill"></i> Registrar alumno
                </button>

            </form>

        </div>

    </div>


    <!-- TABLA DE ALUMNOS -->
    <div class="container my-5">

        <h2 class="titulo-tabla">Lista de Alumnos Registrados</h2>

        <div class="tabla-alumnos">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>Matrícula</th>
                            <th>Nombre</th>
                            <th>Apellido paterno</th>
                            <th>Apellido materno</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Carrera</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($alumnos as $alumno) { ?>

                            <tr>

                                <td><?php echo htmlspecialchars($alumno['matricula']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['apellidopaterno']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['apellidomaterno']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['correo']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['telefono']); ?></td>

                                <td><?php echo htmlspecialchars($alumno['carrera']); ?></td>

                                <td class="acciones">

                                    <!-- BOTÓN EDITAR -->
                                    <button type="button"
                                        class="btn btn-warning btn-sm"
                                        data-toggle="modal"
                                        data-target="#editar<?php echo $alumno['IdAlumno']; ?>">

                                        <i class="bi bi-pencil-square"></i> Editar

                                    </button>

                                    <!-- BOTÓN ELIMINAR -->
                                    <form action="Alumnos.php" method="POST" style="display:inline;">

                                        <input type="hidden"
                                            name="matricula"
                                            value="<?php echo htmlspecialchars($alumno['matricula']); ?>">

                                        <button type="submit"
                                            name="eliminar"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Seguro que deseas eliminar este alumno?')">

                                            <i class="bi bi-trash"></i> Eliminar

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- MODALES PARA EDITAR ALUMNOS -->
    <?php foreach ($alumnos as $alumno) { ?>

        <div class="modal fade" id="editar<?php echo $alumno['IdAlumno']; ?>" tabindex="-1" role="dialog">

            <div class="modal-dialog modal-lg" role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">Actualizar datos del alumno</h5>

                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>

                    </div>

                    <form action="Alumnos.php" method="POST">

                        <div class="modal-body">

                            <input type="hidden"
                                name="IdAlumno"
                                value="<?php echo htmlspecialchars($alumno['IdAlumno']); ?>">

                            <div class="form-row">

                                <div class="form-group col-md-6">

                                    <label>Matrícula:</label>

                                    <input type="text"
                                        name="matricula"
                                        class="form-control"
                                        maxlength="8"
                                        pattern="^[0-9]{8}$"
                                        value="<?php echo htmlspecialchars($alumno['matricula']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-6">

                                    <label>Nombre:</label>

                                    <input type="text"
                                        name="nombre"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($alumno['nombre']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-6">

                                    <label>Apellido paterno:</label>

                                    <input type="text"
                                        name="apellidopaterno"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($alumno['apellidopaterno']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-6">

                                    <label>Apellido materno:</label>

                                    <input type="text"
                                        name="apellidomaterno"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($alumno['apellidomaterno']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-6">

                                    <label>Correo electrónico:</label>

                                    <input type="email"
                                        name="correo"
                                        class="form-control"
                                        value="<?php echo htmlspecialchars($alumno['correo']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-6">

                                    <label>Teléfono:</label>

                                    <input type="text"
                                        name="telefono"
                                        class="form-control"
                                        maxlength="10"
                                        pattern="^[0-9]{10}$"
                                        value="<?php echo htmlspecialchars($alumno['telefono']); ?>"
                                        required>

                                </div>

                                <div class="form-group col-md-12">

                                    <label>Carrera:</label>

                                    <select name="carrera" class="form-control" required>

                                        <option value="Licenciatura en ingeneria en tecnologias de la informacion e innovacion digital"
                                            <?php if ($alumno['carrera'] == "Licenciatura en ingeneria en tecnologias de la informacion e innovacion digital") echo "selected"; ?>>
                                            Licenciatura en ingeniería en tecnologías de la información e innovación digital
                                        </option>

                                        <option value="Licenciatura en gastronomia"
                                            <?php if ($alumno['carrera'] == "Licenciatura en gastronomia") echo "selected"; ?>>
                                            Licenciatura en gastronomía
                                        </option>

                                        <option value="Ingeniería en mecanica automotriz"
                                            <?php if ($alumno['carrera'] == "Ingeniería en mecanica automotriz") echo "selected"; ?>>
                                            Ingeniería en mecánica automotriz
                                        </option>

                                        <option value="Licenciatura en agricultura sustentable y protegida"
                                            <?php if ($alumno['carrera'] == "Licenciatura en agricultura sustentable y protegida") echo "selected"; ?>>
                                            Licenciatura en agricultura sustentable y protegida
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="submit" name="actualizar" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Guardar cambios
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    <?php } ?>


    <!-- PIE DE PÁGINA -->
    <footer class="footer-ut text-white text-center py-3 mt-auto">

        <p class="m-0">
            &copy; 2026 UT Mayab. Todos los derechos reservados.
        </p>

    </footer>


    <!-- SCRIPTS DE BOOTSTRAP 4.5.2 -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
