<?php

if (!function_exists('is_role')) {
    function is_role(...$roles): bool
    {
        return in_array(session()->get('user_role'), $roles);
    }
}

if (!function_exists('require_role')) {
    function require_role(...$roles): void
    {
        if (!in_array(session()->get('user_role'), $roles)) {
            session()->setFlashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            header('Location: /dashboard');
            exit;
        }
    }
}