<?php

return [
    'model' => '员工',
    'model_plural' => '员工',
    'navigation_group' => '员工管理',
    'fields' => [
        'nip' => '员工编号',
        'nik' => '身份证号码',
        'npwp' => '税号',
        'bpjs_tk_number' => 'BPJS 劳动社会保障卡号',
        'bpjs_ks_number' => 'BPJS 健康社会保障卡号',
        'full_name' => '姓名',
        'gender' => '性别',
        'birth_place' => '出生地',
        'birth_date' => '出生日期',
        'religion' => '宗教',
        'marital_status' => '婚姻状况',
        'mothers_name' => '母亲姓名',
        'blood' => '血型',
        'dependents_count' => '抚养人数',
        'email' => '电子邮箱',
        'phone' => '电话号码',
        'ktp_address' => '身份证地址',
        'current_address' => '现居住地址',
        'department_id' => '部门',
        'position_id' => '职位',
        'join_date' => '入职日期',
        'exit_date' => '离职日期',
        'exit_reason' => '离职原因',
        'status' => '状态',
        'emergency_contact_name' => '紧急联系人姓名',
        'emergency_contact_phone' => '紧急联系人电话',
        'emergency_contact_relation' => '与紧急联系人关系',
        'last_education_level' => '最高学历',
        'bank_name' => '银行名称',
        'bank_account_number' => '银行账号',
        'ptkp_status' => 'PTKP 状态 (免税所得额状态)',
        'photo' => '照片',
    ],
    'gender' => [
        'male' => '男',
        'female' => '女'
    ],
    'marital_status' => [
        'single' => '单身',
        'married' => '已婚',
        'divorced' => '离异',
        'widowed' => '丧偶',
        'unknown' => '未知'
    ],
    'religion' => [
        'islam' => '伊斯蘭教',
        'christian' => '基督教',
        'catholic' => '天主教',
        'hindu' => '印度教',
        'buddha' => '佛教',
    ],
    'education' => [
        'high_school' => '高中',
        'diploma' => '大專',
        'bachelor' => '大學',
        'master' => '碩士',
        'doctor' => '博士',
    ],
    'status' => [
        'active'    => '活跃',
        'inactive'  => '不活跃',
        'resigned'  => '已辞职',
        'terminated'=> '已终止',
        'retired'   => '已退休',
    ],
    'education_level' => [
        'high_school' => '高中',
        'diploma' => '文凭',
        'bachelor' => '学士学位',
        'master' => '硕士学位',
        'doctorate' => '博士学位'
    ],
    'create_sections' => [
        'personal_information' => '个人信息',
        'company_information' => '公司信息',
        'others_information' => '其他信息'
    ],
    'actions' => [
        'more_actions' => '更多操作',
        'exit_employees' => '员工离职',
    ],
    'exit_page' => [
        'page_name' => '离职员工',
        'process_now'   => '立即处理',
        'list_employee' => '员工列表',
        'add_employee'  => '添加员工',
        'success_notification' => ' 名员工已成功完成处理',
    ]
];