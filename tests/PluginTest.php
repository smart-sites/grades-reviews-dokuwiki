<?php

/**
 * Runs the syntax plugin on top of the real DokuWiki plugin classes, with no wiki:
 * DOKUWIKI_ROOT=/path/to/dokuwiki php tests/PluginTest.php
 */

$root = getenv('DOKUWIKI_ROOT');

if (!$root || !is_file($root . '/inc/Extension/SyntaxPlugin.php')) {
    echo 'Set DOKUWIKI_ROOT to a DokuWiki download.' . PHP_EOL;
    exit(2);
}

define('DOKU_INC', rtrim(str_replace('\\', '/', $root), '/') . '/');
define('DOKU_PLUGIN', str_replace('\\', '/', dirname(__DIR__, 2)) . '/');
spl_autoload_register(static function (string $class): void {
    if (strpos($class, 'dokuwiki\\') === 0 && is_file($file = DOKU_INC . 'inc/' . str_replace('\\', '/', substr($class, 9)) . '.php')) {
        require_once $file;
    }
});
require __DIR__ . '/../syntax.php';

/** The plugin with settings given directly in place of the wiki configuration. */
class GradesTestSyntax extends syntax_plugin_gradesreviews
{
    /** @var array<string, string> */
    public $settings = [];

    public function getConf($setting, $notset = false)
    {
        return $this->settings[$setting] ?? '';
    }
}

$failures = 0;
$check = static function (string $name, bool $ok) use (&$failures): void {
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failures += $ok ? 0 : 1;
};
$loader = '<script src="https://app.grades.com/embed/widget.js" defer></script>';
$render = static function (GradesTestSyntax $plugin, string $text): string {
    $renderer = new stdClass();
    $renderer->doc = '';
    $plugin->render('xhtml', $renderer, $plugin->handle($text, 0, 0, null));

    return $renderer->doc;
};

$plugin = new GradesTestSyntax();
$check('plugin is a DokuWiki syntax plugin', $plugin instanceof dokuwiki\Extension\SyntaxPlugin && $plugin->getType() === 'substition');
$check('pattern matches the syntax', preg_match('/^\{\{grades>[^}\n]*\}\}$/', '{{grades>carousel key=abc}}') === 1);
$check('nothing printed without settings', $render($plugin, '{{grades>}}') === '');
$check('widget from layout and key', $render($plugin, '{{grades>carousel key=abc theme=dark}}')
    === '<div class="grades-widget" data-grades-widget="carousel" data-key="abc" data-theme="dark"></div>' . $loader);
$check('other formats are left alone', $plugin->render('metadata', new stdClass(), []) === false);
$check('hostile values are refused or escaped', strpos($render($plugin, '{{grades>list key=k label="><script>alert(1)</script>}}'), '<script>alert') === false);

$plugin->settings = ['widget_type' => 'grid', 'widget_key' => 'demo'];
$check('default widget from type and key', $render($plugin, '{{grades>}}') === '<div class="grades-widget" data-grades-widget="grid" data-key="demo"></div>' . $loader);
$check('layout alone uses the configured key', $render($plugin, '{{grades>pill}}') === '<span class="grades-widget" data-grades-widget="pill" data-key="demo"></span>' . $loader);

$plugin->settings = ['widget_code' => '<div data-grades-widget="list" data-key="k" onclick="x()"></div><script src="https://example.com/evil.js"></script>'];
$check('default widget from code drops scripts', $render($plugin, '{{grades>}}') === '<div class="grades-widget" data-grades-widget="list" data-key="k"></div>' . $loader);

$info = [];
foreach (file(__DIR__ . '/../plugin.info.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    [$name, $value] = preg_split('/\s+/', $line, 2);
    $info[$name] = $value;
}
$check('plugin.info.txt has the required fields', $info['base'] === 'gradesreviews'
    && !array_diff(['base', 'author', 'email', 'date', 'name', 'desc', 'url'], array_keys($info)));

echo $failures ? "$failures failed" . PHP_EOL : 'All passed' . PHP_EOL;
exit($failures ? 1 : 0);
