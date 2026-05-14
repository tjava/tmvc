<?php
declare(strict_types=1);

namespace Core;

final class Application
{
    public function __construct(private string $basePath)
    {
    }

    public function boot(): void
    {
        Config::load($this->basePath);
        Error::register();
        Session::start();
    }

    public function run(Router $router): void
    {
        $router->dispatch(Request::capture())->send();
    }
}
