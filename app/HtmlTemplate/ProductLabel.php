<?php

namespace App\HtmlTemplate;

class ProductLabel extends HtmlTemplate
{
    protected function getStyles(): string
    {
        return '
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        @page {
            size: 50mm 30mm;
            margin: 0;
        }

        html, body {
            height: 95%;
            overflow: hidden;
            font-family: Arial, Helvetica, sans-serif;
        }

        .etiqueta {
            position: relative;
            height: 95%;
            padding: 2%;
            overflow: hidden;
        }

        .code {
            position: absolute;
            top: 2%;
            right: 2%;
            font-size: 0.7em;
            white-space: nowrap;
        }

        .name {
            position: absolute;
            top: 18%;
            left: 2%;
            right: 2%;

            font-size: 0.7em;
            font-weight: bold;
            line-height: 1.1;

            height: 20%;
            overflow: hidden;
            white-space: nowrap;
        }

        .price {
            position: absolute;
            bottom: 10%;
            right: 8%;

            font-size: 1.8em;
            font-weight: bold;
            white-space: nowrap;
        }

        .unit {
            position: absolute;
            bottom: 4%;
            right: 2%;

            font-size: 0.7em;
            white-space: nowrap;
        }
        ';
    }

    protected function getContent(): string
    {
        return '
            <div class="etiqueta">
                <div class="code">{{code}}</div>
                <div class="name">{{name}}</div>
                <div class="price">R$ {{price}}</div>
                <div class="unit">{{unit}}</div>
            </div>
        ';
    }
}
