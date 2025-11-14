<?php
// ==========================
// 1) CONEXIÓN A LA BD
// ==========================
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "basedatos";

$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos, 3307);

if (!$enlace) {
    die("Error de conexión: " . mysqli_connect_error());
}

// ==========================
// 2) AGREGAR LIBRO
// ==========================
if (isset($_POST['btnSave']) && empty($_POST['editId'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $editorial = $_POST['editorial'];

    $insertar = "INSERT INTO libros (Titulo, Autor, editorial)
                 VALUES ('$title', '$author', '$editorial')";

    mysqli_query($enlace, $insertar);
    header("Location: index.php");
    exit;
}

// ==========================
// 3) CARGAR DATOS PARA EDITAR
// ==========================
$editData = null;

if (isset($_GET['editar'])) {
    $idEdit = $_GET['editar'];

    $consulta = "SELECT * FROM libros WHERE id = $idEdit";
    $resultado = mysqli_query($enlace, $consulta);

    if (mysqli_num_rows($resultado) === 1) {
        $editData = mysqli_fetch_assoc($resultado);
    }
}

// ==========================
// 4) ACTUALIZAR LIBRO
// ==========================
if (isset($_POST['btnSave']) && !empty($_POST['editId'])) {

    $id = $_POST['editId'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $editorial = $_POST['editorial'];

    $actualizar = "UPDATE libros 
                   SET Titulo='$title', Autor='$author', editorial='$editorial' 
                   WHERE id=$id";

    mysqli_query($enlace, $actualizar);
    header("Location: index.php");
    exit;
}

// ==========================
// 5) ELIMINAR LIBRO
// ==========================
if (isset($_GET['eliminar'])) {
    $idEliminar = $_GET['eliminar'];

    $borrar = "DELETE FROM libros WHERE id=$idEliminar";
    mysqli_query($enlace, $borrar);

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Administrador de Libros</title>
  <link rel="stylesheet" href="styles.css" />
</head>

<body>
<header>
    <h1>Administrador de Libros</h1>
    <p>Agregar, buscar, editar y eliminar libros.</p>
</header>

<main>


<section class="form-section">
<input id="searchAll" type="search" placeholder="Buscar" />
<button id="btnSearchAll">Buscar</button>
<button id="btnShowAll">Mostrar todos</button>


    <h2 id="formTitle">
        <?php echo $editData ? "Editar libro" : "Agregar libro"; ?>
    </h2>

    <!-- FORMULARIO -->
    <form id="bookForm" action="" method="post">

        <input type="hidden" name="editId" value="<?php echo $editData['id'] ?? ""; ?>">

        <label>
          Título
          <input type="text" name="title" id="title" 
          value="<?php echo $editData['Titulo'] ?? ""; ?>" required />
        </label>

        <label>
          Autor
          <input type="text" name="author" id="author" 
          value="<?php echo $editData['Autor'] ?? ""; ?>" required />
        </label>

        <label>
          Editorial
          <input type="text" name="editorial" id="editorial" 
          value="<?php echo $editData['editorial'] ?? ""; ?>" />
        </label>

        <div class="form-actions">
          <button type="submit" name="btnSave" id="btnSave">
            <?php echo $editData ? "Actualizar" : "Guardar"; ?>
          </button>

          <?php if ($editData): ?>
          <a href="index.php">
            <button type="button">Cancelar</button>
          </a>
          <?php endif; ?>
        </div>
    </form>
</section>

<!-- TABLA -->
<section class="table-section">
  <h2>Lista de libros</h2>

  <table id="booksTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Editorial</th>
        <th>Acciones</th>
      </tr>
    </thead>

    <tbody>
      <?php
$busqueda = "";

if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
    $busqueda = $_GET['buscar'];
    $consulta = "SELECT * FROM libros 
                 WHERE Titulo LIKE '%$busqueda%' 
                 OR Autor LIKE '%$busqueda%' 
                 OR editorial LIKE '%$busqueda%'";
} else {
    $consulta = "SELECT * FROM libros";
}

$resultado = mysqli_query($enlace, $consulta);
    ?>
          <?php
        $resultado = mysqli_query($enlace, $consulta);

        while ($fila = mysqli_fetch_assoc($resultado)) {
          echo "<tr>";
          echo "<td>".$fila['id']."</td>";
          echo "<td>".$fila['Titulo']."</td>";
          echo "<td>".$fila['Autor']."</td>";
          echo "<td>".$fila['editorial']."</td>";

          echo "<td class='actions'>
                  <a href='index.php?editar=".$fila['id']."'>
                    <button class='edit'>Editar</button>
                  </a>

                  <a href='index.php?eliminar=".$fila['id']."' 
                     onclick='return confirm(\"¿Eliminar este libro?\")'>
                    <button class='delete'>Eliminar</button>
                  </a>
                </td>";
          echo "</tr>";
        }
      ?>
    </tbody>
  </table>
</section>

</main>
<script>
document.getElementById("btnSearchAll").addEventListener("click", function() {
    let texto = document.getElementById("searchAll").value;
    window.location = "index.php?buscar=" + encodeURIComponent(texto);
});

document.getElementById("btnShowAll").addEventListener("click", function() {
    window.location = "index.php";
});
</script>
</body>
</html>
