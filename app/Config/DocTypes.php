<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class DocTypes extends BaseConfig
{
    public array $doctypes = [
        'xhtml11' => [
            'doctype' => '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">',
            'strict' => true,
        ],
        'xhtml1-strict' => [
            'doctype' => '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">',
            'strict' => true,
        ],
        'xhtml1-trans' => [
            'doctype' => '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">',
            'strict' => false,
        ],
        'xhtml1-frame' => [
            'doctype' => '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Frameset//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-frameset.dtd">',
            'strict' => false,
        ],
        'html5' => [
            'doctype' => '<!DOCTYPE html>',
            'strict' => false,
        ],
        'html4-strict' => [
            'doctype' => '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">',
            'strict' => true,
        ],
        'html4-trans' => [
            'doctype' => '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">',
            'strict' => false,
        ],
        'html4-frame' => [
            'doctype' => '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">',
            'strict' => false,
        ],
    ];
} 