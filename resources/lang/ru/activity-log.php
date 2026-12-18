<?php

return [
    'navigation_label' => 'Журнал действий',
    'model_label' => 'Запись журнала',
    'empty_heading' => 'Записей пока нет',
    'empty_description' => 'Изменения моделей и события входа будут фиксироваться здесь автоматически.',
    'sections' => [
        'event' => 'Событие',
        'changes' => 'Изменения (было → стало)',
        'context' => 'Участники и запрос',
        'raw' => 'Сырые данные JSON',
    ],
    'fields' => [
        'created_at' => 'Время',
        'event' => 'Событие',
        'log_name' => 'Раздел',
        'description' => 'Описание',
        'causer' => 'Пользователь',
        'subject' => 'Объект',
        'field' => 'Поле',
        'old' => 'Было',
        'new' => 'Стало',
        'ip' => 'IP-адрес',
        'host' => 'Хост',
        'user_agent' => 'Браузер',
        'referrer' => 'Источник',
    ],
    'filters' => [
        'from' => 'С даты',
        'until' => 'По дату',
    ],
    'events' => [
        'created' => 'Создание',
        'updated' => 'Изменение',
        'deleted' => 'Удаление',
        'restored' => 'Восстановление',
        'login' => 'Вход',
        'logout' => 'Выход',
        'failed_login' => 'Ошибка входа',
        'lockout' => 'Блокировка',
        'custom' => 'Событие',
    ],
];
