<?php

namespace App;

class EmailService{

    private string $de;
    private string $para;
    private string $assunto;
    private string $conteudo;

    public function __construct(
        string $de = 'contato@site.com.br',
        string $para = '',
        string $assunto = '',
        string $conteudo = ''
    )
    {
        $this->de = $de;
        $this->para = $para;
        $this->assunto = $assunto;
        $this->conteudo = $conteudo;
    }

    public function dispararEmail(): string
    {
        return 'Enviando e-mail...';
    }
}