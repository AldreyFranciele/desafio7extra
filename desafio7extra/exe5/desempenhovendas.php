<?php
class DesempenhoVendas {
    private $nome;
    private $salarioBase;
    private $totalVendas;

    public function __construct($nome, $salarioBase, $totalVendas) {
        $this->nome = $nome;
        $this->salarioBase = $salarioBase;
        $this->totalVendas = $totalVendas;
    }

    public function calcularComissao() {
        return $this->totalVendas * 0.05;
    }

    public function verificarMeta($meta) {
        return ($this->totalVendas > $meta) ? 500.00 : 0.00;
    }

    public function getSalarioFinal($meta) {
        return $this->salarioBase + $this->calcularComissao() + $this->verificarMeta($meta);
    }

    public function exibirContraCheque($meta) {
        $comissao = $this->calcularComissao();
        $bonus = $this->verificarMeta($meta);
        $total = $this->getSalarioFinal($meta);

        echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; border-radius:5px;'>";
        echo "<h3>Contra Cheque: {$this->nome}</h3>";
        echo "<p>Vendas: R$ " . number_format($this->totalVendas, 2) . "</p>";
        echo "<p>Comissão (5%): R$ " . number_format($comissao, 2) . "</p>";
        echo "<p>Bônus Meta: R$ " . number_format($bonus, 2) . "</p>";
        echo "<h4>Salário Líquido: R$ " . number_format($total, 2) . "</h4>";
        echo "</div>";
    }
}






