<?php

return [
    'model' => '合同',
    'model_plural' => '合同',
    'navigation_group' => '员工管理',
    'fields' => [
        'contract_number' => '合同编号',
        'employee_id' => '员工',
        'type' => '类型',
        'start_date' => '开始日期',
        'end_date' => '结束日期',
        'signed_date' => '签署日期',
        'status' => '状态',
        'department_id' => '部门',
        'position_id' => '职位',
        'previous_contract_id' => '前一份合同',
        'notes' => '备注',
        'signatures_snapshot' => '签名快照',
        'document_path' => '文档路径',
        
        'source' => '来源',
        'effective_date' => '生效日期',

        'contract_id' => '合同 ID',
        'basic_salary' => '基本工资',
        'allowance_position' => '岗位津贴',
        'allowance_language' => '语言津贴',
        'allowance_transport' => '交通津贴',
        'unfix_allowance' => '非固定津贴',
        'total_fixed' => '固定薪资总额'
    ],
    'notes' => [
        'select_employee_first' => '请先选择一名员工，以查看其最新的合同记录。',
        'same_previous_salary' => '薪资与上一份合同相同。',
        'contract_number_info' => '自动生成, 如有需要，可进行修改。',
        'end_date_info' => '如选择PKWTT/永久，请留空。',
        'previous_contract_unavailable' => '暂无近期合同数据'
    ],
    'sections' => [
        'contract_info' => '合同信息',
        'last_contract_info' => '上一份合同信息',
        'salary_components' => '薪资构成',
        'salary_histories' => '薪资历史记录'
    ],
    'contract_types' => [
        'job_training' => '职业培训',
        'pkwt' => 'PKWT (合同工)',
        'permanent' => 'PKWTT (永久）',
        'internship' => '实习',
        'probation' => '试用期',
        'other' => '其他',
    ],
    'contract_status' => [
        'draft' => '草稿',
        'active' => '有效',
        'expired' => '已过期',
        'terminated' => '已终止',
    ],
    'buttons' => [
        'print' => '打印',
        'preview' => '预览合同',
    ]
];