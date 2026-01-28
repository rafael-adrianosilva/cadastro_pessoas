<?php
$svname = "localhost";
$user = "root";
$password = "";
$db = "atv1";
$porta = 3308;

$conn = mysqli_connect($svname, $user, $password, $db, $porta);

if (isset($_GET['idcadastro'])) {
    $id = $_GET['idcadastro'];

    $sql = "DELETE FROM cadastro WHERE idcadastro = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: consulta.php");
    exit();
}
?>
