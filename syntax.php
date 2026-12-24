<?php

/**
 * Grades.com Reviews for DokuWiki.
 *
 * Syntax:
 *   {{grades>}}                                  the default widget from the configuration
 *   {{grades>carousel key=YOUR_WIDGET_KEY}}      a widget from its layout and key
 *   {{grades>grid key=YOUR_WIDGET_KEY theme=dark}}
 *
 * @copyright  Copyright (C) 2026 Grades.com
 * @license    MIT License; see LICENSE
 * @author     Grades.com <support@grades.com>
 */

use dokuwiki\Extension\SyntaxPlugin;
use GradesCom\GradesReviewsDokuWiki\WidgetCode;

require_once __DIR__ . '/WidgetCode.php';

class syntax_plugin_gradesreviews extends SyntaxPlugin
{
    /** @inheritdoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritdoc */
    public function getPType()
    {
        return 'block';
    }

    /** @inheritdoc */
    public function getSort()
    {
        return 319;
    }

    /** @inheritdoc */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern('\{\{grades>[^}\n]*\}\}', $mode, 'plugin_gradesreviews');
    }

    /**
     * Reads the layout and settings out of the wiki text. Only validated widget settings leave this method.
     *
     * @inheritdoc
     */
    public function handle($match, $state, $pos, $handler)
    {
        return self::settingsFromSyntax((string) $match);
    }

    /** @inheritdoc */
    public function render($format, $renderer, $data)
    {
        if ($format !== 'xhtml') {
            return false;
        }

        $settings = is_array($data) ? $data : [];

        if (!empty($settings['default'])) {
            unset($settings['default']);
            $defaults = $this->defaults();

            // {{grades>}} is the default widget; {{grades>pill}} is that layout with the configured key.
            $settings = $settings
                ? WidgetCode::fromParams($settings + ['type' => $defaults['grades-widget'] ?? '', 'key' => $defaults['key'] ?? ''])
                : $defaults;
        }

        $renderer->doc .= WidgetCode::embed($settings);

        return true;
    }

    /**
     * The default widget settings from the configuration: the embed code, or the layout and widget key from it.
     *
     * @return array<string, string>
     */
    public function defaults()
    {
        $code = (string) $this->getConf('widget_code');

        if (trim($code) !== '') {
            return WidgetCode::parse($code);
        }

        return WidgetCode::fromParams([
            'type' => (string) $this->getConf('widget_type'),
            'key' => (string) $this->getConf('widget_key'),
        ]);
    }

    /**
     * Settings for {{grades>...}}: validated widget settings, or a map with "default" when the wiki text gives
     * no key and the configured widget is to be used.
     *
     * @param string $match Such as "{{grades>carousel key=abc theme=dark}}".
     *
     * @return array<string, string|bool>
     */
    public static function settingsFromSyntax($match)
    {
        $inner = trim(substr($match, strlen('{{grades>'), -2));
        $params = [];

        foreach (preg_split('/\s+/', $inner, -1, PREG_SPLIT_NO_EMPTY) as $index => $word) {
            if (strpos($word, '=') === false) {
                if ($index === 0) {
                    $params['type'] = strtolower($word);
                }
                continue;
            }

            [$name, $value] = explode('=', $word, 2);
            $params[strtolower($name)] = trim($value, '"\'');
        }

        if (!isset($params['key']) && !isset($params['showcase'])) {
            return ['default' => true] + (isset($params['type']) ? ['type' => $params['type']] : []);
        }

        return WidgetCode::fromParams($params);
    }
}
