<?php

return [
    'model' => 'Contract',
    'model_plural' => 'Contracts',
    'navigation_group' => 'Employee Management',
    'fields' => [
        'contract_number' => 'Contract Number', 
        'employee_id' => 'Employee', 
        'type' => 'Type', 
        'start_date' => 'Start Date', 
        'end_date' => 'End Date', 
        'signed_date' => 'Signed Date', 
        'status' => 'Status', 
        'department_id' => 'Department', 
        'position_id' => 'Position', 
        'previous_contract_id' => 'Previous Contract', 
        'notes' => 'Notes', 
        'signatures_snapshot' => 'Signatures Snapshot', 
        'document_path' => 'Document Path',

        
        'source' => 'Source',
        'effective_date' => 'Effective Date',

        'contract_id' => 'Contract Id', 
        'basic_salary' => 'Basic Salary', 
        'allowance_position' => 'Allowance Position', 
        'allowance_language' => 'Allowance Language', 
        'allowance_transport' => 'Allowance Transport',
        'unfix_allowance' => 'Unfix Allowance', 
        'total_fixed' => 'Total Fixed'
    ],
    'notes' => [
        'select_employee_first' => 'Please select an employee first to view their most recent contract history.',
        'same_previous_salary' => 'Same salary as previous contract',
        'contract_number_info' => 'Automatically generated, can be modified if needed.',
        'end_date_info' => 'Leave blank if PKWTT / Permanent',
        'previous_contract_unavailable' => 'No recent contract data available',
    ],
    'sections' => [
        'contract_info' => 'Contract Info',
        'last_contract_info' => 'Last Contract Info',
        'salary_components' => 'Salary Components',
        'salary_histories' => 'Salary Histories'
    ],
    'contract_types' => [
        'job_training' => 'Job Training',
        'pkwt' => 'PKWT',
        'permanent' => 'PKWTT (Permanent)',
        'internship' => 'Internship',
        'probation' => 'Probation',
        'other' => 'Other',
    ],
    'contract_status' => [
        'draft' => 'Draft',
        'active' => 'Active',
        'expired' => 'Expired',
        'terminated' => 'Terminated',
    ],
    'buttons' => [
        'print' => 'Print',
        'preview' => 'Preview Contract',
    ]
];