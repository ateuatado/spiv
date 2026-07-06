<?php

namespace App\Controllers;

/**
 * Controller: Carteira
 * Portal operacional — acessível por acom e gerente_conta.
 */
class CarteiraController extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();

        return view('carteira/index', [
            'page_title' => 'Minha Carteira',
            'username'   => $user->username,
        ]);
    }
}
