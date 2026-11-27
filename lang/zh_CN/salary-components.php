<?php

return [
    'model' => '薪资构成项',
    'model_plural' => '薪资构成项',
    'navigation_group' => '薪资管理',
    'fields' => [
        'code' => '代码',
        'name' => '名称',
        'type' => '类型',
        'category' => '类别',
        'is_taxable' => '是否计税',
        'is_bpjs_tk_base' => '是否作为 BPJS-TK 基数',
        'is_bpjs_kes_base' => '是否作为 BPJS-KS 基数',
        'is_thr_base' => '是否作为 THR (节日津贴）基数',
        'calculation_type' => '计算方式',
        'default_amount' => '默认金额',
        'formula' => '计算公式',
        'is_active' => '是否启用',
        'sort_order' => '排序顺序',
        'description' => '描述'
    ],
    'buttons' => [
        'create_new' => '新建构成项',
        'save' => '保存',
        'save_changes' => '保存更改',
        'cancel' => '取消',
        'edit' => '编辑',
        'delete' => '删除',
    ],
    'sections' => [
        'add_salary_component' => '添加薪资构成项',
        'component_info' => '构成项信息',
        'treatment_info' => '税务与 BPJS 处理方式',
        'calculation' => '计算方式',
        'others' => '其他'
    ],
    'notifications' => [
        'added_success' => '构成项添加成功',
        'edit_salary_component' => '编辑薪资构成项',
        'update_success' => '薪资构成项已成功更新',
        'component_has_been_used' => '该构成项已被用于员工薪资数据中。',
        'delete_success' => '薪资构成项删除成功',
    ],
    'component_types' => [
        'earning' => '收入',
        'deduction' => '扣除',
        'benefit' => '福利',
        'employer_contribution' => '雇主缴款',
    ],
    'component_category' => [
        'fixed' => '固定',
        'variable' => '变量',
        'statutory' => '法定',
        'attendance' => '考勤',
        'overtime' => '加班',
    ],
    'calculation_types' => [
        'fixed' => '固定值',
        'percentage' => '百分比',
        'formula' => '公式'
    ],
    'messages' => [
        'delete_salary_component' => '删除薪资组件',
        'confirm_delete' => '确定要删除吗？已使用的组件无法删除。'
    ]
];