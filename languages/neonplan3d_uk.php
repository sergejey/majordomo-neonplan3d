<?php
/**
 * Ukrainian language file for NeonPlan 3D module
 */

$dictionary = array(
    'NEONPLAN3D' => 'NeonPlan 3D',
    'MODULE_NEONPLAN3D' => 'NeonPlan 3D',
    'NEONPLAN3D_ADMIN_TITLE' => 'Керування NeonPlan 3D',
    'NEONPLAN3D_OPEN_FULLSCREEN' => 'Відкрити 3D-план на весь екран',
    'NEONPLAN3D_OPEN_EDITOR' => 'Відкрити 3D-план і редактор',
    'NEONPLAN3D_PLANS_STORED' => 'Збережені плани',
    'NEONPLAN3D_RESET_DEMO' => 'Завантажити демо-план',
    'NEONPLAN3D_BACKUP' => 'Завантажити резервну копію (.json)',
    'NEONPLAN3D_EMBED_TITLE' => 'Вбудовування в MajorDoMo',
    'NEONPLAN3D_EMBED_SCENES' => 'Для вбудовування в Сцени або Меню MajorDoMo використовуйте iframe з адресою:',
    'NEONPLAN3D_CONNECTED_DEVICES' => 'Підключені пристрої (Simple Devices)',
    'NEONPLAN3D_CONNECTED_ROOMS' => 'Синхронізовані кімнати (Locations)',
    'NEONPLAN3D_DOCUMENTATION' => 'Інструкція та документація',
    'NEONPLAN3D_DEFAULT_HOUSE' => 'Дім',
    'NEONPLAN3D_DEFAULT_FLOOR' => '1 поверх',
    'NEONPLAN3D_NEW_PLAN' => 'Новий план',
    'NEONPLAN3D_LOADING' => 'Завантаження 3D-плану NeonPlan...',
    'NEONPLAN3D_LOAD_ERROR' => 'Помилка завантаження NeonPlan 3D',
);

foreach ($dictionary as $k => $v) {
    if (!defined('LANG_' . $k)) {
        define('LANG_' . $k, $v);
    }
}
