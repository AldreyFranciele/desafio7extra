<?php
class ClubeFidelidade {
    private $nome;
    private $saldoPontos;
    private $valorCompra;

    public function __construct($nome, $saldoInicial = 0) {
        $this->nome = $nome;
        $this->saldoPontos = $saldoInicial;
    }

    public function setValorCompra($valor) {
        $this->valorCompra = $valor;
    }

    public function converterParaPontos() {
        $pontosGanhos = floor($this->valorCompra / 10); // R$ 10 = 1 ponto
        $this->saldoPontos += $pontosGanhos;
        return $pontosGanhos;
    }

    public function verificarResgate($custoBrinde) {
        return ($this->saldoPontos >= $custoBrinde) ? "Resgate Autorizado" : "Pontos Insuficientes";
    }

    public function aplicarResgate($custoBrinde) {
        if ($this->verificarResgate($custoBrinde) == "Resgate Autorizado") {
            $this->saldoPontos -= $custoBrinde;
            return "Brinde Resgatado com Sucesso!";
        }
        return "Falha no Resgate.";
    }

    public function extrato() {
        $valorEquivalente = $this->saldoPontos * 0.50; // 1 ponto = R$ 0,50
        echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; border-radius:5px;'>";
        echo "<h3>Extrato: {$this->nome}</h3>";
        echo "<p>Saldo de Pontos: <strong>{$this->saldoPontos}</strong></p>";
        echo "<p>Valor em Desconto: R$ " . number_format($valorEquivalente, 2) . "</p>";
        echo "</div>";
    }
}














