<?php
require 'config.php';

$nick = $_POST['nick'];
$id_jogo = $_POST['id_jogo'];
$numero = $_POST['numero'];
$email = $_POST['email'];
$produto = $_POST['produto'];

$sql = "INSERT INTO pedidos (nick, id_jogo, numero, email, produto) VALUES ('$nick', '$id_jogo', '$numero', '$email', '$produto')";
$conn->query($sql);

// Sua chave Pix
$pix = "00020126720014BR.GOV.BCB.PIX0111107064581840235qualquer entra em contato 63 99301-520400005303986540510.005802BR5924Mateus Henrique de Souza6009SAO PAULO62140510gVR8oCGRP863043FB8";
?>
<h2>Pagamento via Pix</h2>
<p>Copie e cole no seu banco:</p>
<textarea style="width:100%; height:100px;"><?php echo $pix; ?></textarea>
<p>Após o pagamento, o produto será entregue no seu e-mail ou WhatsApp.</p>