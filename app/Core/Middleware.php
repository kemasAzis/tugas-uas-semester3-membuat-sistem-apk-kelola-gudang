<?php

class Middleware {
    public static function handle($middlewares) {
        foreach ($middlewares as $middleware) {
            if ($middleware === 'auth' && !isset($_SESSION['user'])) {
                header("Location: /");
                exit;
            }

            if (str_contains($middleware, 'role')) {
                $role = explode(':', $middleware)[1];
                if ($_SESSION['user']['role'] !== $role) {
                    die("403 - Forbidden");
                }
            }
        }
    }
}
