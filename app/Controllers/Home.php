<?php

namespace App\Controllers;
use App\Models\ClientesModel;

class Home extends BaseController
{
    public function index(): string {
        $model = new ClientesModel();
        // return view('productos/index', [
        //     'productos' => $model->paginate(10),
        //     'pager'     => $model->pager,
        // ]);

        $tmp = [
            0 => ['nombre' => 'Jose Perez', 'dni' => '78451023'],
            1 => ['nombre' => 'Jasmin Cordova', 'dni' => '70984787'],
        ];
        $data = $model->get_all();
        return view('template/dashboard', ['clientes' => $data]);
    }
}
