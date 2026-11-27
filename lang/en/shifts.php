<?php

return [
    'model' => 'Shift',
    'model_plural' => 'Shifts',
    'navigation_group' => 'Time Management',
    'fields' => [
        'code' => 'Code',
        'name' => 'Name',
        'start_time' => 'Start Time', 
        'end_time' => 'End Time', 
        'is_cross_day' => 'Cross Day', 
        'late_tolerance_minutes' => 'Late Tolerance minute', 
        'early_leave_tolerance_minutes' => 'Early Leave Tolerance', 
        'grace_period_after_end' => 'Grace Period After End', 
        'break_duration_minutes' => 'Break Minute', 
        'min_overtime_minutes' => 'Min Overtime Minute', 
        'max_overtime_minutes' => 'Max Overtime Minute', 
        'is_flexible' => 'is Flexible', 
        'is_active' => 'Active'
    ],
    'helpers' => [
        'grace_period_after_end' => 'Minutes after the end_time, prior to clocking out, are considered overtime.',
        'break_duration_minutes' => 'Employee break duration',
        'is_flexible' => 'TRUE if working hours are flexible (no strict start/end times)',
        'minute' => 'Minute',
    ],
    'notifications' => [
        'create_success' => 'Shift successfully created',
        'update_success' => 'Shift components have been successfully updated',
        'delete_success' => 'Shift successfully deleted',
    ],
    'messages' => [
        'delete_record' => 'Delete Shift',
        'confirm_delete' => 'A shift that has been deleted cannot be restored.'
    ]
];