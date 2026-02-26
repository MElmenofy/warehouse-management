<?php

return [
    [
        'name' => 'dashboard_view',
        'group_name' => 'dashboard',
        'section_name' => 'general',
        'guard_name' => 'web',
    ],
    [
        'name' => 'settings_view',
        'group_name' => 'settings',
        'section_name' => 'settings',
        'guard_name' => 'web',
    ],
    [
        'name' => 'settings_control',
        'group_name' => 'settings',
        'section_name' => 'settings',
        'guard_name' => 'web',
    ],
    [
        'name' => 'roles_view',
        'group_name' => 'permissions',
        'section_name' => 'permissions',
        'guard_name' => 'web',
    ],
    [
        'name' => 'roles_control',
        'group_name' => 'permissions',
        'section_name' => 'permissions',
        'guard_name' => 'web',
    ],
    [
        'name' => 'set_perms',
        'group_name' => 'permissions',
        'section_name' => 'permissions',
        'guard_name' => 'web',
    ],
    [
        'name' => 'developers_perms',
        'group_name' => 'permissions',
        'section_name' => 'permissions',
        'guard_name' => 'web',
    ],
    [
        'name' => 'activity_view',
        'group_name' => 'activity_log',
        'section_name' => 'settings',
        'guard_name' => 'web',
    ],
    [
        'name' => 'cities_view',
        'group_name' => 'cities',
        'section_name' => 'cities',
        'guard_name' => 'web',
    ],
    [
        'name' => 'cities_control',
        'group_name' => 'cities',
        'section_name' => 'cities',
        'guard_name' => 'web',
    ],
    [
        'name' => 'notifications_view',
        'group_name' => 'notifications',
        'section_name' => 'notifications',
        'guard_name' => 'web',
    ],
    [
        'name' => 'notifications_create',
        'group_name' => 'notifications',
        'section_name' => 'notifications',
        'guard_name' => 'web',
    ],
    [
        'name' => 'notifications_delete',
        'group_name' => 'notifications',
        'section_name' => 'notifications',
        'guard_name' => 'web',
    ],

    // specializations
    ['name' => 'specializations_view', 'group_name' => 'specializations', 'section_name' => 'specializations', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'specializations_create', 'group_name' => 'specializations', 'section_name' => 'specializations', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'specializations_update', 'group_name' => 'specializations', 'section_name' => 'specializations', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'specializations_delete', 'group_name' => 'specializations', 'section_name' => 'specializations', 'guard_name' => 'web', 'type' => 'general'],

    // company_activities
    ['name' => 'company_activities_view', 'group_name' => 'company_activities', 'section_name' => 'company_activities', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'company_activities_create', 'group_name' => 'company_activities', 'section_name' => 'company_activities', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'company_activities_update', 'group_name' => 'company_activities', 'section_name' => 'company_activities', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'company_activities_delete', 'group_name' => 'company_activities', 'section_name' => 'company_activities', 'guard_name' => 'web', 'type' => 'general'],

    // countries
    ['name' => 'countries_view', 'group_name' => 'countries', 'section_name' => 'countries', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'countries_create', 'group_name' => 'countries', 'section_name' => 'countries', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'countries_update', 'group_name' => 'countries', 'section_name' => 'countries', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'countries_delete', 'group_name' => 'countries', 'section_name' => 'countries', 'guard_name' => 'web', 'type' => 'general'],

    // regions
    ['name' => 'regions_view', 'group_name' => 'regions', 'section_name' => 'regions', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'regions_create', 'group_name' => 'regions', 'section_name' => 'regions', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'regions_update', 'group_name' => 'regions', 'section_name' => 'regions', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'regions_delete', 'group_name' => 'regions', 'section_name' => 'regions', 'guard_name' => 'web', 'type' => 'general'],

    // users
    ['name' => 'users_view', 'group_name' => 'users', 'section_name' => 'users', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'users_create', 'group_name' => 'users', 'section_name' => 'users', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'users_update', 'group_name' => 'users', 'section_name' => 'users', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'users_delete', 'group_name' => 'users', 'section_name' => 'users', 'guard_name' => 'web', 'type' => 'general'],


    // developers
    ['name' => 'developers_view', 'group_name' => 'developers', 'section_name' => 'developers', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'developers_create', 'group_name' => 'developers', 'section_name' => 'developers', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'developers_update', 'group_name' => 'developers', 'section_name' => 'developers', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'developers_delete', 'group_name' => 'developers', 'section_name' => 'developers', 'guard_name' => 'web', 'type' => 'general'],

    // admins
    ['name' => 'admins_view', 'group_name' => 'admins', 'section_name' => 'admins', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'admins_create', 'group_name' => 'admins', 'section_name' => 'admins', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'admins_update', 'group_name' => 'admins', 'section_name' => 'admins', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'admins_delete', 'group_name' => 'admins', 'section_name' => 'admins', 'guard_name' => 'web', 'type' => 'general'],

    // generals
    ['name' => 'generals_view', 'group_name' => 'generals', 'section_name' => 'generals', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'generals_create', 'group_name' => 'generals', 'section_name' => 'generals', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'generals_update', 'group_name' => 'generals', 'section_name' => 'generals', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'generals_delete', 'group_name' => 'generals', 'section_name' => 'generals', 'guard_name' => 'web', 'type' => 'general'],

//    // employees
//    ['name' => 'employees_view', 'group_name' => 'employees', 'section_name' => 'employees', 'guard_name' => 'web', 'type' => 'general'],
//    ['name' => 'employees_create', 'group_name' => 'employees', 'section_name' => 'employees', 'guard_name' => 'web', 'type' => 'general'],
//    ['name' => 'employees_update', 'group_name' => 'employees', 'section_name' => 'employees', 'guard_name' => 'web', 'type' => 'general'],
//    ['name' => 'employees_delete', 'group_name' => 'employees', 'section_name' => 'employees', 'guard_name' => 'web', 'type' => 'general'],

    // projects
    ['name' => 'projects_view', 'group_name' => 'projects', 'section_name' => 'projects', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'projects_create', 'group_name' => 'projects', 'section_name' => 'projects', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'projects_edit', 'group_name' => 'projects', 'section_name' => 'projects', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'projects_delete', 'group_name' => 'projects', 'section_name' => 'projects', 'guard_name' => 'web', 'type' => 'general'],

    // contract_types
    ['name' => 'contract_types_view', 'group_name' => 'contract_types', 'section_name' => 'contract_types', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_types_create', 'group_name' => 'contract_types', 'section_name' => 'contract_types', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_types_edit', 'group_name' => 'contract_types', 'section_name' => 'contract_types', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_types_delete', 'group_name' => 'contract_types', 'section_name' => 'contract_types', 'guard_name' => 'web', 'type' => 'general'],

    // contract_templates
    ['name' => 'contract_templates_view', 'group_name' => 'contract_templates', 'section_name' => 'contract_templates', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_templates_create', 'group_name' => 'contract_templates', 'section_name' => 'contract_templates', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_templates_edit', 'group_name' => 'contract_templates', 'section_name' => 'contract_templates', 'guard_name' => 'web', 'type' => 'general'],
    ['name' => 'contract_templates_delete', 'group_name' => 'contract_templates', 'section_name' => 'contract_templates', 'guard_name' => 'web', 'type' => 'general'],

    // complaints
    ['name' => 'complaints_view', 'group_name' => 'complaints', 'section_name' => 'complaints', 'guard_name' => 'web', 'type' => 'general'],
];

