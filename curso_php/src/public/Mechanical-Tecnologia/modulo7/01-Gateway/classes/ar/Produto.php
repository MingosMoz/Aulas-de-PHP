<?php

class Produto
{
    private $data = [];   // inicializado corretamente
    private static $conn;

    public function __get($prop)
    {
        return $this->data[$prop] ?? null;
    }

    public function __set($prop, $value)
    {
        $this->data[$prop] = $value;
    }

    public static function setConnection(PDO $conn)
    {
        self::$conn = $conn;
    }

    public static function find($id)
    {
        $stmt = self::$conn->prepare("SELECT * FROM produto WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchObject(__CLASS__);
    }

    public static function all($filter = "", $params = [])
    {
        $sql = "SELECT * FROM produto";
        if ($filter) {
            $sql .= " WHERE $filter";
        }
        $stmt = self::$conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_CLASS, __CLASS__);
    }

    public function save()
    {
        if (isset($this->data['id'])) {
            $sql = "UPDATE produto SET descricao = :descricao, estoque = :estoque,
                    preco_custo = :preco_custo, preco_venda = :preco_venda,
                    codigo_barras = :codigo_barras, data_cadastro = :data_cadastro,
                    origem = :origem WHERE id = :id";
            $stmt = self::$conn->prepare($sql);
            $stmt->execute($this->data);
        } else {
            $sql = "INSERT INTO produto (descricao, estoque, preco_custo, preco_venda,
                    codigo_barras, data_cadastro, origem)
                    VALUES (:descricao, :estoque, :preco_custo, :preco_venda,
                    :codigo_barras, :data_cadastro, :origem)";
            $stmt = self::$conn->prepare($sql);
            $stmt->execute($this->data);
            $this->data['id'] = self::$conn->lastInsertId();
        }
    }

    public function delete()
    {
        if (isset($this->data['id'])) {
            $stmt = self::$conn->prepare("DELETE FROM produto WHERE id = :id");
            $stmt->bindValue(':id', $this->data['id'], PDO::PARAM_INT);
            $stmt->execute();
        }
    }

    public function getMargemLucro()
    {
        return $this->preco_venda - $this->preco_custo;
    }

    public function registraCompra($preco, $quantidade)
    {
        $this->estoque = $this->estoque + $quantidade;
        $this->preco_custo = $preco;
    }
}