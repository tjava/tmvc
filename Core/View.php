<?php
declare(strict_types=1);

namespace Core;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class View
{
    private static ?Environment $twig = null;

    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = []): string
    {
        return self::twig()->render($template, $data);
    }

    public static function twig(): Environment
    {
        if (self::$twig === null) {
            $loader = new FilesystemLoader(Config::get('view.path'));
            self::$twig = new Environment($loader, [
                'cache' => Config::get('view.cache') ?: false,
                'debug' => Config::get('app.debug', false),
                'auto_reload' => Config::get('app.debug', false),
            ]);
            self::$twig->addGlobal('app', [
                'name' => Config::get('app.name', 'TMVC'),
                'url' => Config::get('app.url', ''),
            ]);
            self::$twig->addGlobal('flash_messages', Flash::all());
        }

        return self::$twig;
    }
}
