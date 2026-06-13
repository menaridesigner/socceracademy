<?php

namespace App\Core;

class Auth
{
    public static function check()
    {
        return Session::get('user_id') !== null;
    }

    public static function user()
    {
        return Session::get('user');
    }

    public static function login($user)
    {
        Session::set('user_id', $user['id']);
        Session::set('user', $user);
        Session::set('perfil', $user['perfil']);
    }

    public static function logout()
    {
        Session::remove('user_id');
        Session::remove('user');
        Session::remove('perfil');
        Session::destroy();
    }

    public static function hasRole($roles)
    {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        return in_array(Session::get('perfil'), $roles);
    }
}
