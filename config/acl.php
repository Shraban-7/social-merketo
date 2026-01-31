<?php

return [

    'permissions' => [

        'advertisers.index' => [
            'title' => 'Advertiser List',
            'roles' => ['super_admin', 'admin', 'moderator', 'accountant']
        ],
        'advertisers.create' => [
            'title' => 'Advertiser Create',
            'roles' => ['super_admin', 'admin']
        ],
        'advertisers.edit' => [
            'title' => 'Advertiser Edit',
            'roles' => ['super_admin', 'admin']
        ],

        'publishers.index' => [
            'title' => 'Publishers List',
            'roles' => ['super_admin', 'admin', 'moderator', 'accountant'],
        ],
        'publishers.create' => [
            'title' => 'Publishers Create',
            'roles' => ['super_admin', 'admin'],
        ],
        'publishers.edit' => [
            'title' => 'Publishers Edit',
            'roles' => ['super_admin', 'admin'],
        ],

        'packages.index' => [
            'title' => 'Packages List',
            'roles' => ['super_admin', 'admin'],
        ],
        'packages.create' => [
            'title' => 'Packages Create',
            'roles' => ['super_admin', 'admin'],
        ],
        'packages.edit' => [
            'title' => 'Packages Edit',
            'roles' => ['super_admin', 'admin'],
        ],

        'fb-accounts.index' => [
            'title' => 'Facebook Account List',
            'roles' => ['super_admin', 'admin'],
        ],
        'fb-accounts.create' => [
            'title' => 'Facebook Account Create',
            'roles' => ['super_admin', 'admin'],
        ],

        'channels.index' => [
            'title' => 'Channels List',
            'roles' => ['super_admin', 'admin'],
        ],

        'campaigns.index' => [
            'title' => 'Campaigns List',
            'roles' => ['super_admin', 'admin'],
        ],
        'campaigns.show' => [
            'title' => 'Campaigns Show',
            'roles' => ['super_admin', 'admin'],
        ],
        'campaigns.contents' => [
            'title' => 'Campaigns Contents',
            'roles' => ['super_admin', 'admin'],
        ],

        'users.index' => [
            'title' => 'User List',
            'roles' => ['super_admin', 'admin'],
        ],
        'users.edit' => [
            'title' => 'User Edit',
            'roles' => ['super_admin', 'admin'],
        ],
        'users.show' => [
            'title' => 'User Show',
            'roles' => ['super_admin', 'admin'],
        ],

        'roles.index' => [
            'title' => 'Roles List',
            'roles' => ['super_admin', 'admin'],
        ],
        'roles.create' => [
            'title' => 'Roles Create',
            'roles' => ['super_admin', 'admin'],
        ],
        'roles.edit' => [
            'title' => 'Roles Edit',
            'roles' => ['super_admin', 'admin'],
        ],

        'pages.index' => [
            'title'=> 'Page List',
            'roles'=> ['super_admin', 'admin'],
        ],
        'pages.updateToken' => [
            'title'=> 'Page Token Update',
            'roles'=> ['super_admin', 'admin'],
        ],

        'settings.index' => [
            'title'=> 'Settings Edit',
            'roles'=> ['super_admin', 'admin'],
        ],
    ],
];
