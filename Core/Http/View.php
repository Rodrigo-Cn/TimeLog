<?php

namespace Core\Http;

class View
{
    protected mixed $viewPath;

    protected mixed $templatePath;

    public function __construct(
        public string $template = 'default'
    )
    {
        $config = require basePath('config/views.php');
        $this->templatePath = $config['template_path'];
        $this->viewPath = $config['views_path'];
    }

    public function withTemplate(string $template)
    {
        $this->template = $template;
    }

    public function render(string $view, array $data)
    {
        $data = array_merge([
            'view' => $this->viewPath . $view . '.php'
        ], $data);

        ob_start();
        extract($data);
        include $this->templatePath . $this->template . '.php';

        return ob_get_clean();
    }
}
