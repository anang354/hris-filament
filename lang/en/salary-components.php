<?php

return [
    'model' => 'Salary Component',
    'model_plural' => 'Salary Components',
    'navigation_group' => 'Salary Management',
    'fields' => [
        'code' => 'Code', 
        'name' => 'Name', 
        'type' => 'Type', 
        'category' => 'Category', 
        'is_taxable' => 'PPH21 Base', 
        'is_bpjs_tk_base' => 'BPJS-TK Base', 
        'is_bpjs_kes_base' => 'BPJS-KS Base', 
        'is_thr_base' => 'THR Base', 
        'calculation_type' => 'Calculation Type', 
        'default_amount' => 'Default Amount', 
        'formula' => 'Formula', 
        'is_active' => 'is Active', 
        'sort_order' => 'Sort Order', 
        'description' => 'Description'
    ],
    'buttons' => [
        'create_new' => 'Create New Component',
        'save' => 'Save',
        'save_changes' => 'Save Changes',
        'cancel' => 'Cancel',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ],
    'sections' => [
        'add_salary_component' => 'Add Salary Component',
        'edit_salary_component' => 'Edit Salary Component',
        'component_info' => 'Component Info',
        'treatment_info' => 'tax and BPJS treatment',
        'calculation' => 'Calculation',
        'others' => 'Others'
    ],
    'notifications' => [
        'added_success' => 'Component successfully added',
        'update_success' => 'Salary components have been successfully updated',
        'component_has_been_used' => 'This component is already being used for employee salary data.',
        'delete_success' => 'Salary component successfully deleted',
    ],
    'component_types' => [
        'earning'               => 'Earning',
        'deduction'             => 'Deduction',
        'benefit'               => 'Benefit',
        'employer_contribution' => 'Employer Contribution',
    ],
    'component_category' => [
        'fixed' => 'Fixed',
        'variable' => 'Variable',
        'statutory' => 'Statutory',
        'attendance' => 'Attendance',
        'overtime' => 'Overtime',
    ],
    'calculation_types' => [
        'fixed' => 'Fixed',
        'percentage' => 'Percentage',
        'formula' => 'Formula'
    ],
    'messages' => [
        'delete_salary_component' => 'Delete Salary Component',
        'confirm_delete' => 'Are you sure? Components that have already been used cannot be deleted.'
    ]
];