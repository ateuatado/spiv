<?php

namespace App\Controllers;

use App\Models\HomeModel;

/**
 * Controller: Home
 * Exibe a página inicial do SPIV.
 *
 * Segue o padrão MVC do CodeIgniter 4.
 * Views utilizam o sistema de templates nativo (extend/section).
 */
class Home extends BaseController
{
    protected HomeModel $homeModel;

    public function __construct()
    {
        $this->homeModel = new HomeModel();
    }

    /**
     * Página inicial — rota padrão /
     */
    public function index(): string
    {
        $data = [
            'page_title'       => 'Início',
            'meta_description' => 'SPIV — Sistema Integrado de Gestão de Vendas. Controle pedidos, estoque e relatórios em tempo real.',
        ];

        return view('home/index', $data);
    }
}

