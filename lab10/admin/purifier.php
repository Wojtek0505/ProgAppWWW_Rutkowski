<?php

require_once __DIR__ . '/../vendor/autoload.php';

class Lab7InputType extends HTMLPurifier_AttrDef
{
    private const ALLOWED_TYPES = [
        'button',
        'checkbox',
        'email',
        'file',
        'hidden',
        'image',
        'number',
        'password',
        'radio',
        'reset',
        'search',
        'submit',
        'tel',
        'text',
        'url'
    ];

    public function validate($string, $config, $context)
    {
        $value = strtolower($this->parseCDATA($string));

        if (!in_array($value, self::ALLOWED_TYPES, true)) {
            return false;
        }

        return $value;
    }
}

$config = HTMLPurifier_HTML5Config::createDefault();

$config->set('Core.Encoding', 'UTF-8');
$config->set('HTML.Doctype', 'HTML5');

$config->set('HTML.DefinitionID', 'Lab7HTML5Custom');
$config->set('HTML.DefinitionRev', 3);

$config->set('HTML.Allowed', implode(',', [
    'section[id|class|aria-label|aria-labelledby]',
    'article[id|class]',
    'div[id|class]',
    'span[id|class]',
    'h2[id|class]',
    'h3[id|class]',
    'h4[id|class]',
    'p[id|class|aria-live|role]',
    'strong',
    'b',
    'em',
    'i',
    'u',
    'br',
    'hr',
    'ul',
    'ol',
    'li',
    'a[href|target|rel|id|class|download|hreflang|type]',
    'img[src|alt|width|height|id|class|srcset|sizes]',
    'form[action|method|id|class]',
    'label[for]',
    'input[type|id|name|value|placeholder|required|min|max|step|hidden|alt|dirname|pattern]',
    'textarea[id|name|required]',
    'select[id|name|required]',
    'option[value|selected|label]',
    'button[type|id|class]',
    'table[id|class]',
    'caption',
    'thead',
    'tbody',
    'tr',
    'th[scope|abbr]',
    'td[colspan|rowspan]',
    'iframe[src|title|width|height|style|allowfullscreen]'
]));

$config->set('HTML.SafeIframe', true);
$config->set('HTML.IframeAllowFullscreen', true);

$config->set(
    'URI.SafeIframeRegexp',
    '%^https://www\.youtube\.com/embed/[a-zA-Z0-9_-]+(?:\?.*)?$%'
);

$config->set('HTML.Forms', true);

$config->set('CSS.AllowedProperties', [
    'min-height'
]);

$config->set('Attr.AllowedFrameTargets', ['_blank']);
$config->set('AutoFormat.RemoveEmpty', false);
$config->set('Cache.SerializerPath', sys_get_temp_dir());

$definition = $config->getDefinition('HTML', true, true);

if ($definition instanceof HTMLPurifier_HTMLDefinition) {
    $definition->addAttribute('section', 'aria-label', 'Text');
    $definition->addAttribute('section', 'aria-labelledby', 'Text');
    $definition->addAttribute('p', 'aria-live', 'Text');
    $definition->addAttribute('p', 'role', 'Text');
    $definition->addAttribute('label', 'for', 'Text');
    $definition->addAttribute('input', 'hidden', 'Bool#hidden');
    $definition->addAttribute('input', 'type', new Lab7InputType());
    $definition->addAttribute('textarea', 'required', 'Bool#required');
    $definition->addAttribute('select', 'required', 'Bool#required');
} elseif ($definition !== null) {
    throw new RuntimeException('Nieprawidłowa definicja HTML5.');
}

$purifier = new HTMLPurifier($config);
