<?php

namespace App\Core;

/**
 * View Class
 * Template rendering with layouts
 */
class View
{
    private static string $layoutsPath = VIEW_PATH . '/layouts';
    private static string $pagesPath = VIEW_PATH . '/pages';
    private static string $componentsPath = VIEW_PATH . '/components';

    public static function render(string $view, array $data = [], ?string $layout = 'main'): string
    {
        $content = self::renderPartial($view, $data);
        
        if ($layout !== null) {
            $data['content'] = $content;
            return self::renderLayout($layout, $data);
        }
        
        return $content;
    }

    public static function renderPartial(string $view, array $data = []): string
    {
        $viewFile = self::$pagesPath . '/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewFile)) {
            return "View not found: {$view}";
        }
        
        extract($data);
        
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }

    public static function renderLayout(string $layout, array $data = []): string
    {
        $layoutFile = self::$layoutsPath . '/' . $layout . '.php';
        
        if (!file_exists($layoutFile)) {
            return $data['content'] ?? '';
        }
        
        extract($data);
        
        ob_start();
        include $layoutFile;
        return ob_get_clean();
    }

    public static function component(string $component, array $data = []): string
    {
        $componentFile = self::$componentsPath . '/' . str_replace('.', '/', $component) . '.php';
        
        if (!file_exists($componentFile)) {
            return "Component not found: {$component}";
        }
        
        extract($data);
        
        ob_start();
        include $componentFile;
        return ob_get_clean();
    }

    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public static function url(string $path = ''): string
    {
        $basePath = App::getInstance()->getConfig('base_path', '');
        return rtrim($basePath, '/') . '/public/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        return self::url('assets/' . ltrim($path, '/'));
    }
}
