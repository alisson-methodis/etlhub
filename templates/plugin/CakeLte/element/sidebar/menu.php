<?php 
$menu = [
    'dashboard' => [
        'label' => __('Dashboard'),
        'icon' => 'fas fa-tachometer-alt',
        'uri' => ['controller' => 'Pages', 'action' => 'display' , 'home' ],
    ],
    'dataLevels' => [
        'label' => __('DATA LEVELS'),
        'type' => $this->MenuLte::ITEM_TYPE_HEADER, // Changed to header
    ]
    ];
    
// build levels from $data_levels if available, otherwise fall back to static list
if (!empty($data_levels) && is_array($data_levels)) {
    foreach ($data_levels as $k => $v) {
        // detect label and slug/key
        $label = $v->name;
        $slug = is_string($k) ? $k : strtolower(preg_replace('/[^a-z0-9]+/i', '', $label));
        if ($label === '') {
            $label = ucfirst(str_replace(['-', '_'], ' ', $slug));
        }
        $menu[$slug] = [
            'label' => __($label),
            'icon' => 'fas fa-layer-group',
            'uri' => ['controller' => 'Tasks', 'action' => 'index', '?' => ['data_level_id' => $v->id]],
        ];
    }
} else {
    // fallback to original static levels
    $menu += [
        'level1' => [
            'label' => __('No Data Level'),
            'icon' => 'fas fa-layer-group',
            'uri' => ['controller' => 'Tasks', 'action' => 'index', 'level1'],
        ],
    ];
}

// remaining menu entries
$menu += [
    'workspacesHeader' => [
        'label' => __('WORKSPACES'),
        'type' => $this->MenuLte::ITEM_TYPE_HEADER,
    ],
    'workspaces' => [
        'label' => __('Workspaces'),
        'icon' => 'fas fa-briefcase',
        'uri' => ['controller' => 'Workspaces', 'action' => 'index'],
    ],
    'projects' => [
        'label' => __('Projects'),
        'icon' => 'fas fa-project-diagram',
        'uri' => ['controller' => 'Projects', 'action' => 'index'],
    ],
    'tags' => [
        'label' => __('Tags'),
        'icon' => 'fas fa-tags',
        'uri' => ['controller' => 'Tags', 'action' => 'index'],
    ],
    'data-levels' => [
        'label' => __('Data Levels'),
        'icon' => 'fas fa-layer-group',
        'uri' => ['controller' => 'DataLevels', 'action' => 'index'],
    ],
    'settingsHeader' => [
        'label' => __('SETTINGS'),
        'type' => $this->MenuLte::ITEM_TYPE_HEADER,
    ],
    'instances' => [
        'label' => __('Instances'),
        'icon' => 'fas fa-server',
        'uri' => ['controller' => 'Instances', 'action' => 'index'],
    ],
    'connections' => [
        'label' => __('Connections'),
        'icon' => 'fas fa-network-wired',
        'uri' => ['controller' => 'Connections', 'action' => 'index'],
    ],
    'preferences' => [
        'label' => __('Preferences'),
        'icon' => 'fas fa-cogs',
        'uri' => ['controller' => 'Preferences', 'action' => 'index'],
    ],
    'plugins' => [
        'label' => __('Plugins (Cronicle)'),
        'icon' => 'fas fa-puzzle-piece',
        'uri' => ['controller' => 'Plugins', 'action' => 'index'],
    ],
    'users' => [
        'label' => __('Users'),
        'icon' => 'fas fa-users',
        'uri' => ['controller' => 'Users', 'action' => 'index'],
    ],
];

echo $this->MenuLte->render($menu);

/*
- To activate an item, you can pass the `active` variable, or use method `activeItem` from the template
    Example: 
        $this->MenuLte->activeItem('startPages.activePage');

- It is also possible to create the menu using the html code
    <li class="nav-item has-treeview menu-open">
        <a href="#" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
                Starter Pages
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Active Page</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Inactive Page</p>
                </a>
            </li>
        </ul>
    </li>
    <li class="nav-item">
        <a href="#" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>
                Simple Link
                <span class="right badge badge-danger">New</span>
            </p>
        </a>
    </li>
*/
