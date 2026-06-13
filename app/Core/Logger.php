<?php

namespace App\Core;

class Logger
{
    public static function log($action, $table = null, $id = null, $payload = null)
    {
        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO audit_log (usuario_id, acao, tabela, registro_id, ip, user_agent, payload)
            VALUES (:user, :action, :table, :id, :ip, :ua, :payload)");
        
        $stmt->execute([
            'user' => Auth::user()['id'] ?? null,
            'action' => $action,
            'table' => $table,
            'id' => $id,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'payload' => $payload ? json_encode($payload) : null
        ]);
    }
}
