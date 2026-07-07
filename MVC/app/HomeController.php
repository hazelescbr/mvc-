<?php
class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'titulo' => 'Mini Framework MVC con PHP',
            'mensaje' => 'Bienvenido, esta vista fue renderizada por HomeController.'
        ];

        $this->view('home/index', $data);
    }

    public function saludo($nombre = 'invitado')
    {
        $data = [
            'titulo' => 'Saludo',
            'nombre' => $nombre
        ];

        $this->view('home/saludo', $data);
    }
}
