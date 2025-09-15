<?php
require_once 'joia.php';

class JoiaFactory {
    public static function criar(array $data): Joia {
        $id = isset($data['id']) && $data['id'] !== '' ? (int)$data['id'] : null;
        $nome = $data['nome'] ?? '';
        $tipo = $data['tipo'] ?? '';
        $preco = isset($data['preco']) ? (float)$data['preco'] : 0.0;
        $quantidade = isset($data['quantidade']) ? (int)$data['quantidade'] : 0;

        return new Joia($id, $nome, $tipo, $preco, $quantidade);
    }
}
