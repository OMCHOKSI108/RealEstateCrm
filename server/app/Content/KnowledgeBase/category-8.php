<?php

return ['name' => __('Settings & Configuration'), 'icon' => 'settings', 'articles' => [require __DIR__ . '/general-settings.php', require __DIR__ . '/team-management.php', require __DIR__ . '/api-setup.php', require __DIR__ . '/ai-setup.php', require __DIR__ . '/security-sso.php', require __DIR__ . '/storage.php', require __DIR__ . '/backups.php', require __DIR__ . '/gdpr.php', require __DIR__ . '/notifications-settings.php']];
