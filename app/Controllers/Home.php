<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Controller: Home
 * Ponto de entrada após o login — redireciona conforme o perfil autenticado.
 */
class Home extends BaseController
{
    /**
     * Rota padrão /
     * - Usuário não autenticado → login
     * - admin              → /admin/dashboard
     * - acom / gerente_conta → /carteira
     */
    public function index(): RedirectResponse
    {
        if (! auth()->loggedIn()) {
            return redirect()->to('/login');
        }

        $user = auth()->user();

        if ($user->inGroup('admin')) {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/carteira');
    }
}

