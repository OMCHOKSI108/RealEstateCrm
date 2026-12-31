<?php

namespace App\Foundation;

/** Laravel's application root is server; frontend resources live beside it. */
class Application extends \Illuminate\Foundation\Application
{
    public function resourcePath($path = '')
    {
        return $this->joinPaths(dirname($this->basePath()).'/client/resources', $path);
    }
}
