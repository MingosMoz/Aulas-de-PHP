<?php

class CSVParser
{
    private $filename;
    private $separator;
    private $counter;
    private $data;
    private $header;

    public function __construct($filename, $separator = ',')
    {
        $this->filename  = $filename;
        $this->separator = $separator;
        $this->counter   = 1;
    }

    public function parse()
    {
        // Usando Die
        // if(!file_exists($this->filename)){
        //     die("Arquivo {$this->filename} não existe");
        // }
        // if(!is_readable($this->filename)){
        //     die("Arquivo {$this->filename} não existe");
        // }

        // Usando o return
        //  if(!file_exists($this->filename)){
        //     return false;
        // }
        // if(!is_readable($this->filename)){
        //    return false;
        // }

        if(!file_exists($this->filename)){
           throw new Exception("Arquivo {$this->filename} não encontrado");
        }
        if(!is_readable($this->filename)){
           throw new Exception("Arquivo {$this->filename} não pode ser lido");
        }

        $this->data   = file($this->filename);
        $this->header = str_getcsv($this->data[0], $this->separator);
        return TRUE;
    }

    public function fetch()
    {
        if(isset($this->data[$this->counter]))
        {
            $row = str_getcsv($this->data[$this->counter++], $this->separator);
            foreach($row as $key =>$value)
            {
                $row[$this->header[$key]] = $value;
            }
            return $row;
        }
    }
}