<?php
declare(strict_types=1);

namespace Core;

final class Flash
{
    public static function add(string $message, string $type = 'success'): void
    {
        $_SESSION['_flash'][] = [
            'message' => $message,
            'type' => $type,
        ];
    }

    /**
     * @return array<int, array{message: string, type: string}>
     */
    public static function all(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return is_array($messages) ? $messages : [];
    }
}
