<?php

class VendaMapper
{
    private static $conn;

    // precisa ser public para ser chamado externamente
    public static function setConnection(PDO $conn)
    {
        self::$conn = $conn;
    }

    public static function save(Venda $venda)
    {
        $data = date('Y-m-d');
        $sql = "INSERT INTO venda (data_venda) VALUES (:data_venda)";
        print $sql . "<br>";

        $stmt = self::$conn->prepare($sql);
        $stmt->bindValue(':data_venda', $data);
        $stmt->execute();

        $id = self::getLastId();
        $venda->setId($id);

        foreach ($venda->getItens() as $item) {
            $quantidade = $item[0];
            $produto    = $item[1];
            $preco      = $produto->preco;
            $id_produto = $produto->id;   // 👈 agora consistente

            $sql = "INSERT INTO item_venda (id_venda, id_produto, quantidade, preco) 
                    VALUES (:id_venda, :id_produto, :quantidade, :preco)";
            print $sql . '<br>';

            $stmt = self::$conn->prepare($sql);
            $stmt->bindValue(':id_venda', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_produto', $id_produto, PDO::PARAM_INT);
            $stmt->bindValue(':quantidade', $quantidade, PDO::PARAM_INT);
            $stmt->bindValue(':preco', $preco);
            $stmt->execute();
        }
    }

    // método estático para obter último ID inserido
    public static function getLastId()
    {
        return self::$conn->lastInsertId();
    }

    // se quiser manter este método, pode servir para pegar o maior ID
    public static function getListId()
    {
        $sql = "SELECT max(id) as max FROM venda";
        $result = self::$conn->query($sql);
        $data = $result->fetchObject();
        return $data->max;
    }
}