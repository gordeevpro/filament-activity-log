<?php

return [
    'navigation_label' => '操作日志',
    'model_label' => '日志记录',
    'empty_heading' => '暂无操作记录',
    'empty_description' => '模型变更与登录认证事件将自动记录在此处。',
    'sections' => [
        'event' => '事件',
        'changes' => '变更对比（旧值 → 新值）',
        'context' => '操作者与请求上下文',
        'raw' => '原始 JSON 属性',
    ],
    'fields' => [
        'created_at' => '时间',
        'event' => '事件',
        'log_name' => '分类',
        'description' => '说明',
        'causer' => '用户',
        'subject' => '对象',
        'field' => '字段',
        'old' => '变更前',
        'new' => '变更后',
        'ip' => 'IP 地址',
        'host' => '主机',
        'user_agent' => 'User-Agent',
        'referrer' => '来源页',
    ],
    'filters' => [
        'from' => '开始日期',
        'until' => '结束日期',
    ],
    'events' => [
        'created' => '创建',
        'updated' => '更新',
        'deleted' => '删除',
        'restored' => '恢复',
        'login' => '登录',
        'logout' => '退出',
        'failed_login' => '登录失败',
        'lockout' => '触发锁定',
        'custom' => '自定义',
    ],
];
