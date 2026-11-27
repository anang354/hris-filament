<?php

return [
    'model' => 'Employee',
    'model_plural' => 'Employees',
    'navigation_group' => 'Employee Management',
    'fields' => [
        'nip' => 'Employee ID',
        'nik' => 'NIK KTP',
        'npwp' => 'NPWP',
        'bpjs_tk_number' => 'BPJS-TK Number',
        'bpjs_ks_number' => 'BPJS-KS Number',
        'full_name' => 'Fullname',
        'gender' => 'Gender',
        'birth_place' => 'Birthplace',
        'birth_date' => 'Birthdate',
        'religion' => 'Religion',
        'marital_status' => 'Marital Status',
        'mothers_name' => 'Mothers Name',
        'blood' => 'Blood',
        'dependents_count' => 'Dependents Count',
        'email' => 'Email',
        'phone' => 'Phone',
        'ktp_address' => 'KTP Address',
        'current_address' => 'Current Address',
        'department_id' => 'Department',
        'position_id' => 'Position',
        'join_date' => 'Join Date',
        'exit_date' => 'Exit Date',
        'exit_reason' => 'Exit Reason',
        'status' => 'Status',
        'emergency_contact_name' => 'Emergency Contact Name',
        'emergency_contact_phone' => 'Emergency Contact Phone',
        'emergency_contact_relation' => 'Emergency Contact Relation',
        'last_education_level' => 'Last Education Level',
        'bank_name' => 'Bank Name',
        'bank_account_number' => 'Bank Account Number',
        'ptkp_status' => 'PTKP Status',
        'photo' => 'Photo',
    ],
    'gender' => [
        'male' => 'Male',
        'female' => 'Female'
    ],
    'marital_status' => [
        'single' => 'Single',
        'married' => 'Married',
        'divorced' => 'Devorced',
        'widowed' => 'Windowed',
        'unknown' => 'unknown'
    ],
    'religion' => [
        'islam' => 'Islam',
        'christian' => 'Christian',
        'catholic' => 'Catholic',
        'hindu' => 'Hindu',
        'buddha' => 'Buddha',
    ],
    'education' => [
        'high_school' => 'High School',
        'diploma' => 'Diploma',
        'bachelor' => 'Bachelor',
        'master' => 'Master',
        'doctor' => 'Doctor',
    ],
    'status' => [
        'active'    => 'Active',
        'inactive'  => 'Inactive',
        'resigned'  => 'Resigned',
        'terminated'=> 'Terminated',
        'retired'   => 'Retired',
    ],
    'education_level' => [
        'high_school' => 'High School',
        'diploma' => 'Diploma',
        'bachelor' => 'Bachelors Degree',
        'master' => 'Masters Degree',
        'doctorate' => 'Doctorate'
    ],
    'create_sections' => [
        'personal_information' => 'Personal',
        'company_information' => 'Company',
        'others_information' => 'Other'
    ],
    'actions' => [
        'more_actions' => 'More Actions',
        'exit_employees' => 'Exit/Lay Off',
    ],
    'exit_page' => [
        'page_name' => 'Exit Employee',
        'process_now'   => 'Process Now',
        'list_employee' => 'List Employee',
        'add_employee'  => 'Add Employee',
        'success_notification' => ' Employees have been successfully processed '
    ]
];