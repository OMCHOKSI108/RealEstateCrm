<?php

return array_merge(
    require dirname(__DIR__).'/app/Configuration/Session/storage.php',
    require dirname(__DIR__).'/app/Configuration/Session/cookie.php',
);
