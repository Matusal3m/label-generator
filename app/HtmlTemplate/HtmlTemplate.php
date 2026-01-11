<?php

namespace App\HtmlTemplate;

abstract class HtmlTemplate
{
    protected string $defaultStyles = '
        * {
          box-sizing: border-box;
        }

        body {
          margin: 0;
          padding: 0;
          background: #000;
          font-family: Arial, Helvetica, sans-serif;
        }
    ';

    protected array $inserts;

    public function __construct(array $inserts = [])
    {
        $this->inserts = $inserts;
    }

    abstract protected function getContent(): string;

    protected function getStyles(): string
    {
        return $this->defaultStyles;
    }

    protected function render(string $html): string
    {
        foreach ($this->inserts as $key => $value) {
            $html = str_replace(
                '{{' . $key . '}}',
                htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'),
                $html
            );
        }

        return $html;
    }

    public function content(): string
    {
        $html = '
            <html>
                <head>
                    <style>
                        ' . $this->getStyles() . '
                    </style>
                </head>
                <body>
                    ' . $this->getContent() . '
                </body>
            </html>
        ';

        return $this->render($html);
    }
}
