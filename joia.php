<?php
class Joia {
    public ?int $id;
    public string $nome;
    public string $tipo;
    public float $preco;
    public int $quantidade;

    public function __construct(?int $id, string $nome, string $tipo, float $preco, int $quantidade) {
        $this->id = $id;
        $this->nome = $nome;
        $this->tipo = $tipo;
        $this->preco = $preco;
        $this->quantidade = $quantidade;
    }
}
