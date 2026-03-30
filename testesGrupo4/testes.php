<?php
require_once 'testar_multa.php';


function reportar($id, $cat, $desc, $esperado, $real) {
    $status = ($esperado === $real) ? "Passou" : "Falhou";
    echo "<tr>
            <td>$id</td>
            <td>$cat</td>
            <td>$desc</td>
            <td>$esperado</td>
            <td>$real</td>
            <td>$status</td>
          </tr>";
}


function teste_TC01_CasoFeliz_Padrao() {
    $real = calculaMultaVeiculo(80, 60, false);
    reportar("TC01", "Caso feliz", "Entrada válida e típica (Multa Média)", "R$ 195,23", $real);
}

function teste_TC02_CasoFeliz_SemMulta() {
    $real = calculaMultaVeiculo(60, 60, false);
    reportar("TC02", "Caso feliz", "Entrada válida (Dentro do limite)", "R$ 0,00", $real);
}


function teste_TC03_Borda_Minimo() {
    $real = calculaMultaVeiculo(20, 20, false);
    reportar("TC03", "Caso de borda", "Valor limite mínimo (20km/h)", "R$ 0,00", $real);
}

function teste_TC04_Borda_Maximo() {
    $real = calculaMultaVeiculo(300, 100, false);
    reportar("TC04", "Caso de borda", "Valor limite máximo (300km/h)", "R$ 880,41", $real);
}


function teste_TC05_Invalida_Negativo() {
    $real = calculaMultaVeiculo(-10, 60, false);
    reportar("TC05", "Entrada inválida", "Velocidade Real negativa", "erro", $real);
}

function teste_TC06_Invalida_RangePermitida() {
    $real = calculaMultaVeiculo(100, 15, false);
    reportar("TC06", "Entrada inválida", "Permitida abaixo de 20km/h", "erro", $real);
}


function teste_TC07_Combinacao_LeveEscolar() {
    $real = calculaMultaVeiculo(70, 60, true);
    reportar("TC07", "Combinação", "Excesso leve + Zona Escolar", "R$ 260,32", $real);
}

function teste_TC08_Combinacao_GraveEscolar() {
    $real = calculaMultaVeiculo(120, 60, true);
    reportar("TC08", "Combinação", "Excesso > 50% + Zona Escolar", "R$ 1.760,82", $real);
}


?>