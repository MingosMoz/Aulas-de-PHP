<?php

interface Crud {
    public function create($data);
    public function read();
    public function update();
    public function delete();

}

class Noticias implements Crud {
    public function create ($data) {
        // logica para criar uma noticia
    }

    public function read()
    {
        // logiaca para ler uma noticia
    }

    public function update() {
        // logica para actualizar uma noticia
    }

    public function delete()
    {
        // logica para apagar uma noticia
    }
}