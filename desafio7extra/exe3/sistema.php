<?php
class SistemaLogin {
    private $usuarioCad;
    private $senhaCad;
    private $tentativas = 0;

    public function __construct($usuario, $senha) {
        $this->usuarioCad = $usuario;
        $this->senhaCad = $senha;
    }

    public function validarSenha($senhaInformada) {
        if ($senhaInformada === $this->senhaCad) {
            return true;
        }
        $this->tentativas++;
        return false;
    }

    public function verificarBloqueio() {
        return ($this->tentativas >= 3) ? "Conta Bloqueada" : false;
    }

    public function exibirStatus($usuarioInformado, $senhaInformada) {
        echo "<div style='border:1px solid #ddd; padding:10px; margin:5px;'>";
        echo "<strong>Tentativa de Login:</strong> {$usuarioInformado} | ";
        
        if ($usuarioInformado !== $this->usuarioCad) {
            echo "<span style='color:red'>Usuário Não Encontrado</span>";
        } elseif ($this->verificarBloqueio()) {
            echo "<span style='color:red'><strong>{$this->verificarBloqueio()}</strong></span>";
        } elseif ($this->validarSenha($senhaInformada)) {
            echo "<span style='color:green'>Autorizado</span> (Tentativas: {$this->tentativas})";
        } else {
            echo "<span style='color:orange'>Senha Incorreta</span> (Tentativas: {$this->tentativas})";
        }
        echo "</div>";
    }
}







