<?php

class PropertyTest
{
    // Armazena dados definidos dinamicamente via __set()
    private $data = array();

    // Propriedade pública acessível diretamente
    public $declared = 1;

    // Propriedade privada acessível somente dentro da classe
    private $hidden = 2;

    public function __set($name, $value)
    {
        echo "Definindo '$name' para '$value' \n";
        $this->data[$name] = $value;
    }

    public function __get($name)
    {
        echo "Obtendo '$name'\n";
        if (array_key_exists($name, $this->data)) {
            return $this->data[$name];

        }

        if ($name === 'hidden') {
            return $this->getHidden();
        }
          
            $trace = debug_backtrace();
            trigger_error(
                'Propriedade indefinida via __get(): ' .$name . 
                ' em ' . $trace[0]['file'] . 
                ' na linha ' . $trace[0] ['line'],
                E_USER_NOTICE);
        return null;        
        }

    

    public function __isset($name)
    {
        echo "'$name' esta definido?\n";
        return isset($this->data[$name]);
    }

    public function __unset($name)
    {
        echo "Removendo a definicao de '$name'\n";
        unset($this->data[$name]);  
    }
  
    // Nao e um metodo magico, esta aqui somente para exemplo
    public function getHidden()
    {
        return $this->hidden;
    }


}


$obj = new PropertyTest;

$obj->a = 1;
echo $obj->a . "<pre>";

var_dump(isset($obj->a));
unset($obj->a);
var_dump(isset($obj->a));
echo "\n";

echo $obj->declared . "\n\n";

echo "Vamos experimentar com a propriedade privatda chamada 'hidden': \n";
echo "Propriedades privadas sao visiveis dentro da classe, por isso __get() nao eh usado..\n";
echo $obj->getHidden() . "\n";
echo "Propriedade privada não são visíveis fora da classe, por isso __get() é usada...\n</pre>";
echo $obj->hidden . "\n";
?>