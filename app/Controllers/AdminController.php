<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Controller: Admin
 * Dashboard administrativo — redireciona para a listagem de vendedores.
 */
class AdminController extends BaseController
{
    public function dashboard(): RedirectResponse
    {
        return redirect()->to('/admin/vendors');
    }
}
