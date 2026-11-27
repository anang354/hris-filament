<?php

return [
    'model' => '班次',
    'model_plural' => '班次',
    'navigation_group' => '时间管理',
    'fields' => [
        'code' => '代码',
        'name' => '名称',
        'start_time' => '开始时间',
        'end_time' => '结束时间',
        'is_cross_day' => '跨日',
        'late_tolerance_minutes' => '迟到容忍分钟数',
        'early_leave_tolerance_minutes' => '早退容忍分钟数',
        'grace_period_after_end' => '下班后宽限期',
        'break_duration_minutes' => '休息分钟数',
        'min_overtime_minutes' => '最短加班时间分钟',
        'max_overtime_minutes' => '最大加班分钟数',
        'is_flexible' => '灵活',
        'is_active' => '活跃'
    ],
    'helpers' => [
        'grace_period_after_end' => '下班时间到结束时间之间的分钟数均视为加班时间。',
        'break_duration_minutes' => '员工休息时长',
        'is_flexible' => '如果工作时间灵活（无严格的开始/结束时间），则为 TRUE',
        'minute' => '分钟',
    ],
    'notifications' => [
        'create_success' => '班次创建成功',
        'update_success' => '班次组件已成功更新',
        'delete_success' => '班次删除成功',
    ],
    'messages' => [
        'delete_record' => '删除班次',
        'confirm_delete' => '班次一旦删除，将无法恢复。'
    ]
];