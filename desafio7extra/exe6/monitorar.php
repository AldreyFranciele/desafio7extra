<?php
class MonitorEnergia {
    private $leituraAnterior;
    private $leituraAtual;
    private $bandeira;

    public function __construct($leituraAnterior, $leituraAtual, $bandeira) {
        $this->leituraAnterior = $leituraAnterior;
        $this->leituraAtual = $leituraAtual;
        $this->bandeira = $bandeira;
    }

    public function calcularConsumo() {
        return $this->leituraAtual - $this->leituraAnterior;
    }

    public function definirTarifa() {
        if ($this->bandeira == 'Verde') return 0.50;
        if ($this->bandeira == 'Amarela') return 0.65;
        return 0.80; // Vermelha
    }

    public function calcularValorTotal() {
        return $this->calcularConsumo() * $this->definirTarifa();
    }

    public function exibirFatura() {
        $consumo = $this->calcularConsumo();
        $tarifa = $this->definirTarifa();
        $total = $this->calcularValorTotal();

        echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; border-radius:5px;'>";
        echo "<h3>Fatura de Energia</h3>";
        echo "<p>Consumo: {$consumo} KWh</p>";
        echo "<p>Bandeira: <strong>{$this->bandeira}</strong> (R$ " . number_format($tarifa, 2) . "/KWh)</p>";
        echo "<h4>Total a Pagar: R$ " . number_format($total, 2) . "</h4>";
        echo "</div>";
    }
}