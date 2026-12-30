<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

class Pager extends BaseConfig
{
    /**
     * Default template to use when rendering pagination links
     */
    public string $defaultTemplate = 'default_full';

    /**
     * Available templates for pagination
     * Format: 'template_name' => 'path/to/view'
     */
    public array $templates = [
        'bootstrap_pagination' => 'pager/bootstrap_pagination',
        'default_full' => 'CodeIgniter\Pager\Views\default_full',
        'default_simple' => 'CodeIgniter\Pager\Views\default_simple',
        'bootstrap_pager' => 'pager/bootstrap_pager', // Path relative to app/Views
    ];

    /**
     * Number of items per page
     */
    public int $perPage = 10;

    /**
     * Whether to show First and Last links
     */
    public bool $showFirstLast = true;

    /**
     * Query string variable name for page number
     */
    public string $pageQueryVar = 'page';
}