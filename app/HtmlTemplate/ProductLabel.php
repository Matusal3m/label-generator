<?php

use App\HtmlTemplate\HtmlTemplate;

class ProductLabel extends HtmlTemplate
{
    protected function getStyles(): string
    {
        return '
            ' . $this->defaultStyles . '

            .etiqueta {
              width: 100mm;
              height: 50mm;

              background: #0f0f0f;
              color: #eaeaea;

              border: 1.5mm solid #dcdcdc;
              border-radius: 6mm;

              padding: 6mm;

              display: flex;
              flex-direction: column;
              justify-content: space-between;
            }

            .produto {
              font-size: 5mm;
              text-align: center;
              line-height: 1.2;
              word-break: break-word;
            }

            .rodape {
              display: flex;
              align-items: flex-end;
              justify-content: space-between;
            }

            .unidade {
              font-size: 4mm;
              opacity: 0.9;
            }

            .preco {
              font-size: 14mm;
              font-weight: bold;
              letter-spacing: 0.5mm;
            }

            .moeda {
              font-size: 6mm;
              vertical-align: super;
              margin-right: 1mm;
            }
        ';
    }

    protected function getContent(): string
    {
        return '
        <div class="etiqueta">
            <div class="produto">
                {{name}}
            </div>

            <div class="rodape">
              <div class="unidade">
                {{unit}}
              </div>

              <div class="preco">
                <span class="moeda">R$</span>{{price}}
              </div>
            </div>
        </div>
        ';
    }
}
