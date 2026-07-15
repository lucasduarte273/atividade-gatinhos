<section class="card">
<h2>1. O Primeiro Miau</h2>
<?php
echo "Miau, mundo!";
?>
</section>

<section class="card">
<h2>2. Identidade Felina</h2>
<?php
$nome = "Mingau";
echo "O nome do gato é: $nome";
?>
</section>

<section class="card">
<h2>3. Contador de Sachês</h2>
<?php
$frango = 5;
$peixe = 3;
$total = $frango + $peixe;

echo "Total de sachês: $total";
?>
</section>

<section class="card">
<h2>4. Nome Completo</h2>
<?php
$primeiroNome = "Mingau";
$sobrenome = "Silva";

echo $primeiroNome . " " . $sobrenome;
?>
</section>

<section class="card">
<h2>5. Hora do Lanche</h2>
<?php
$estaComFome = true;

if($estaComFome){
    echo "Hora de miar por comida!";
}else{
    echo "Hora de tirar uma soneca.";
}
?>
</section>

<section class="card">
<h2>6. Verificador de Idade</h2>
<?php
$idadeGato = 8;

if($idadeGato > 7){
    echo "O gato é Sênior.";
}else{
    echo "O gato é Jovem.";
}
?>
</section>

<section class="card">
<h2>7. Lista de Compras</h2>
<?php
$favoritos = ["Ratinho de borracha", "Caixa de papelão", "Catnip"];

echo $favoritos[1];
?>
</section>

<section class="card">
<h2>8. Função Ronronar</h2>
<?php
function fazerCarinho($nome){
    return "$nome está ronronando... Purrr!";
}

echo fazerCarinho("Mingau");
?>
</section>