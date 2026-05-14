<?php
declare(strict_types=1);

namespace Core;

use ErrorException;
use Throwable;

class Error
{
    public static function register(): void
    {
        error_reporting(E_ALL);
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleError(int $level, string $message, string $file, int $line): bool
    {
        if (error_reporting() !== 0) {
            throw new ErrorException($message, 0, $level, $file, $line);
        }

        return false;
    }

    public static function handleException(Throwable $exception): void
    {
        $status = (int) $exception->getCode();
        if ($status < 400 || $status > 599) {
            $status = 500;
        }

        self::log($exception);

        if (Request::capture()->expectsJson()) {
            Response::json([
                'message' => Config::get('app.debug', false) ? $exception->getMessage() : 'Server error',
            ], $status)->send();
            return;
        }

        $template = $status === 404 ? 'errors/404.html' : 'errors/500.html';
        if (is_file(Config::get('view.path') . '/' . $template)) {
            Response::html(View::render($template, [
                'exception' => Config::get('app.debug', false) ? $exception : null,
            ]), $status)->send();
            return;
        }

        Response::html('Server error', $status)->send();
    }

    private static function log(Throwable $exception): void
    {
        $path = Config::get('app.log_path');
        if (! is_string($path) || $path === '') {
            return;
        }

        $message = sprintf(
            "[%s] %s: %s in %s:%d\n%s\n\n",
            date('c'),
            $exception::class,
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString()
        );

        error_log($message, 3, $path);
    }
}
