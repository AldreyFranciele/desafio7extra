<?php
class PedidoRestaurante {
    private $consumo;
    private $pessoas;
    private $couvert = 0;
    private $taxaPercentual = 10; // Default 10%

    public function __construct($consumo, $pessoas, $taxa = 10) {
        $this->consumo = $consumo;
        $this->pessoas = $pessoas;
        $this->taxaPercentual = $taxa;
    }

    public function adicionarCouvert($valor) {
        $this->couvert += $valor;
    }

    public function calcularTaxaServico() {
        return $this->consumo * ($this->taxaPercentual / 100);
    }

    public function totalComTaxas() {
        return $this->consumo + $this->calcularTaxaServico() + $this->couvert;
    }

    public function dividirConta() {
        return $this->totalComTaxas() / $this->pessoas;
    }

    public function exibirConta() {
        $taxa = $this->calcularTaxaServico();
        $total = $this->totalComTaxas();
        $porPessoa = $this->dividirConta();

        echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; border-radius:5px;'>";
        echo "<h3>Detalhamento da Conta</h3>";
        echo "<p>Consumo: R$ " . number_format($this->consumo, 2) . "</p>";
        echo "<p>Taxa ({$this->taxaPercentual}%): R$ " . number_format($taxa, 2) . "</p>";
        echo "<p>Couvert: R$ " . number_format($this->couvert, 2) . "</p>";
        echo "<h4>Total Geral: R$ " . number_format($total, 2) . "</h4>";
        echo "<p style='color:green'><strong>Por Pessoa ({$this->pessoas}): R$ " . number_format($porPessoa, 2) . "</strong></p>";
        echo "</div>";
    }
}




