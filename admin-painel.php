<?php
session_start();
$senhaCorreta = "1234"; // Senha para login
if ($_POST['senha'] != $senhaCorreta) {
    die("Senha incorreta!");
}
require 'config.php';
$result = $conn->query("SELECT * FROM pedidos ORDER BY data_pedido DESC");
?>
<h2>Pedidos Recebidos</h2>
<table border="1" cellpadding="5">
<tr><th>Nick</th><th>ID</th><th>Número</th><th>Email</th><th>Produto</th><th>Data</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['nick']; ?></td>
<td><?php echo $row['id_jogo']; ?></td>
<td><?php echo $row['numero']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['produto']; ?></td>
<td><?php echo $row['data_pedido']; ?></td>
</tr>
<?php endwhile; ?>
</table>
<a href="logout.php">Sair</a>