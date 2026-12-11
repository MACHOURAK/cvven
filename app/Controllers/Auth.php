<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // Configure CVVEN_ADMIN_USERNAME et CVVEN_ADMIN_PASSWORD_HASH dans .env.
        $expectedUser = (string) env('CVVEN_ADMIN_USERNAME', 'admin');
        $passwordHash = (string) env('CVVEN_ADMIN_PASSWORD_HASH', '');

        // Compatibilité avec l’ancien accès de démonstration si aucun hash n’est configuré.
        $validPassword = $passwordHash !== ''
            ? password_verify($password, $passwordHash)
            : hash_equals('admin123', $password);

        if ($username !== '' && hash_equals($expectedUser, $username) && $validPassword) {
            session()->regenerate();
            session()->set(['isLoggedIn' => true, 'username' => $username]);
            return redirect()->to('/admin')->with('success', 'Connexion réussie.');
        }

        return redirect()->back()->withInput()->with('error', 'Identifiants incorrects.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Vous êtes déconnecté.');
    }
}
