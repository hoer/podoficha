<?php
/*
 * Templates do FormHelper com as classes do Tailwind (ver resources/css/app.css).
 */
return [
    'inputContainer' => '<div class="field {{type}}{{required}}">{{content}}{{help}}</div>',
    'inputContainerError' => '<div class="field {{type}}{{required}} error">{{content}}{{error}}{{help}}</div>',
    'label' => '<label class="field-label"{{attrs}}>{{text}}</label>',
    'input' => '<input type="{{type}}" name="{{name}}" class="input"{{attrs}}/>',
    'textarea' => '<textarea name="{{name}}" class="input"{{attrs}}>{{value}}</textarea>',
    'select' => '<select name="{{name}}" class="input"{{attrs}}>{{content}}</select>',
    'error' => '<p class="error-message" role="alert">{{content}}</p>',
    'help' => '<p class="help">{{content}}</p>',
    'checkboxWrapper' => '<div class="checkbox">{{label}}</div>',
    'nestingLabel' => '{{hidden}}<label class="flex items-center gap-3 text-lg"{{attrs}}>{{input}}{{text}}</label>',
    'checkbox' => '<input type="checkbox" name="{{name}}" value="{{value}}" class="w-7 h-7 accent-brand-600"{{attrs}}>',
];
