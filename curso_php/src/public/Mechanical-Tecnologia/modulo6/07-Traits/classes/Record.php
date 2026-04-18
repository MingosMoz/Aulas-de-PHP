<?php
class Record
{
    protected $data;

    public function __set($prop, $value)
    {
        $this->data[$prop] = $value;
    }

    public function __get($prop)
    {
        return $this->data[$prop];
    }

    public function save()
    {
        return "INSERT INTO ".$this::TABLENAME.
         '('.implode(',', array_keys($this->data)).') '.
         ' values ' .
          "('" . implode("','", array_values($this->data)). "')";
    }

    public function delete($id)
    {
        return "DELETE FROM ".$this::TABLENAME . ' WHERE id= '.$id;
    }

    public function load($id)
    {
      return "SELECT * FROM ".$this::TABLENAME . ' WHERE id= '.$id;
    }
}

// class Produto extends Record
// {
//     const TABLENAME = 'produto';
// }

// $x = new Produto;
// $x->preco = 10;
// $x->nome = 'Chocolate';
// print $x->save();
// echo "<br>";
// print $x->delete(10);
// echo "<br>";
// print $x->load(10);