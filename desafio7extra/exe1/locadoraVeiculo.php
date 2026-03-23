<?php
class LocadoraVeiculo {
    private $modelo;
    private $valorDiaria;
    private $kmInicial;
    private $kmFinal;

    public function __construct($modelo, $valorDiaria, $kmInicial, $kmFinal) {
        $this->modelo = $modelo;
        $this->valorDiaria = $valorDiaria;
        $this->kmInicial = $kmInicial;
        $this->kmFinal = $kmFinal;
    }

    public function calcularDias($quantidade) {
        return $quantidade * $this->valorDiaria;
    }

    public function calcularKmRodado() {
        return $this->kmFinal - $this->kmInicial;
    }

    public function calcularCustoExtra($limiteGratis, $valorPorKm) {
        $kmTotal = $this->calcularKmRodado();
        if ($kmTotal > $limiteGratis) {
            return ($kmTotal - $limiteGratis) * $valorPorKm;
        }
        return 0;
    }

    public function gerarFatura($diasAlugados, $limiteGratis, $valorPorKm) {
        $custoBase = $this->calcularDias($diasAlugados);
        $kmRodado = $this->calcularKmRodado();
        $custoExtra = $this->calcularCustoExtra($limiteGratis, $valorPorKm);
        $total = $custoBase + $custoExtra;

        echo "<h3>Fatura: {$this->modelo}</h3>";
        echo "<p>Dias: {$diasAlugados} | KM Rodado: {$kmRodado} km</p>";
        echo "<p>Base: R$ " . number_format($custoBase, 2) . "</p>";
        echo "<p>Extra (KM): R$ " . number_format($custoExtra, 2) . "</p>";
        echo "<h4>Total a Pagar: R$ " . number_format($total, 2) . "</h4><hr>";
    }
}








