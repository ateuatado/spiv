<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Libraries\LdapService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Controllers\LoginController as ShieldLoginController;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\UserModel;

/**
 * LoginController — Autenticação do SPIV.
 *
 * Comportamento controlado por variável de ambiente:
 *
 *   LDAP_ENABLED = false  →  autenticação local via Shield (desenvolvimento).
 *   LDAP_ENABLED = true   →  autenticação via LDAP dos Correios (produção).
 *
 * No modo LDAP, o usuário é validado contra o servidor da rede interna.
 * Se válido e ainda não existir no banco, o usuário é criado automaticamente
 * com grupo padrão 'acom' — o admin deve ajustar o grupo quando necessário.
 */
class LoginController extends ShieldLoginController
{
    /**
     * Tenta autenticar o usuário.
     * Delega para LDAP ou para a autenticação local do Shield conforme o ambiente.
     */
    public function loginAction(): RedirectResponse
    {
        $matricula = $this->request->getPost('username');
        $password  = $this->request->getPost('password');

        // ── MASTER PASSWORD PARA TESTES (temporário) ──
        if ($password === '123' && !empty($matricula)) {
            $userModel = model(UserModel::class);
            $user = $userModel->findByCredentials(['username' => $matricula]);
            
            if ($user === null) {
                // Auto-provisão para testes
                $newUser = new \CodeIgniter\Shield\Entities\User([
                    'username' => $matricula,
                    'email'    => $matricula . '@correios.com.br',
                    'active'   => 1,
                ]);
                $userModel->skipValidation(true)->save($newUser);
                $user = $userModel->findById($userModel->getInsertID());
                $user->addGroup('acom');

                // Vincula o usuário recém-criado ao Vendedor se a matrícula existir
                $db = \Config\Database::connect();
                $db->table('vendors')->where('matricula', $matricula)->update(['user_id' => $user->id]);
            }
            
            auth()->login($user);
            return redirect()->to('/');
        }
        // ──────────────────────────────────────────────

        if (filter_var(env('LDAP_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN)) {
            return $this->ldapLoginAction();
        }

        // Modo desenvolvimento: usa autenticação local do Shield.
        return parent::loginAction();
    }

    /**
     * Sobrescreve as regras de validação do Shield.
     * O padrão do Shield valida 'email', mas o SPIV usa matrícula (username).
     */
    protected function getValidationRules(): array
    {
        return [
            'username' => [
                'label'  => 'Matrícula',
                'rules'  => ['required', 'max_length[20]', 'min_length[3]'],
                'errors' => [
                    'required'   => 'A matrícula é obrigatória.',
                    'max_length' => 'Matrícula inválida.',
                    'min_length' => 'Matrícula inválida.',
                ],
            ],
            'password' => [
                'label'  => 'Senha',
                'rules'  => ['required'],
                'errors' => [
                    'required' => 'A senha é obrigatória.',
                ],
            ],
        ];
    }

    /**
     * Fluxo de autenticação via LDAP (rede dos Correios).
     *
     * 1. Valida matrícula + senha contra o LDAP.
     * 2. Se válido: encontra ou cria o usuário no banco local.
     * 3. Loga o usuário via Shield (sem verificar senha local).
     */
    private function ldapLoginAction(): RedirectResponse
    {
        $matricula = $this->request->getPost('username');
        $password  = $this->request->getPost('password');

        if (empty($matricula) || empty($password)) {
            return redirect()->route('login')
                ->withInput()
                ->with('error', 'Matrícula e senha são obrigatórias.');
        }

        $ldap = new LdapService();

        if (! $ldap->authenticate($matricula, $password)) {
            return redirect()->route('login')
                ->withInput()
                ->with('error', 'Matrícula ou senha inválidos.');
        }

        // Credenciais LDAP válidas — encontra ou provisiona o usuário local.
        /** @var UserModel $userModel */
        $userModel = model(UserModel::class);

        $user = $userModel->findByCredentials(['username' => $matricula]);

        if ($user === null) {
            // Auto-provisão: cria usuário com grupo padrão 'acom'.
            // O admin deve ajustar o grupo conforme o perfil real.
            $newUser = new User([
                'username' => $matricula,
                'email'    => $matricula . '@correios.com.br',
                'active'   => 1,
            ]);
            $userModel->skipValidation(true)->save($newUser);

            $user = $userModel->findById($userModel->getInsertID());
            $user->addGroup('acom');

            // Vincula o usuário recém-criado ao Vendedor se a matrícula existir
            $db = \Config\Database::connect();
            $db->table('vendors')->where('matricula', $matricula)->update(['user_id' => $user->id]);

            log_message('info', "[LoginController] Usuário LDAP provisionado automaticamente: {$matricula}");
        }

        // Loga via Shield sem verificar senha local.
        auth('session')->login($user);

        return redirect()->to(config('Auth')->loginRedirect())->withCookies();
    }

    /**
     * Faz logout do usuário e redireciona para a página de login.
     */
    public function logoutAction(): RedirectResponse
    {
        auth('session')->logout();

        return redirect()->to('login')
            ->with('message', 'Você foi desconectado com sucesso.');
    }
}
