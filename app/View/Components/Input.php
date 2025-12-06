<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Input extends Component
{
    public $title, $name, $type, $placeholder, $value;

    public function __construct($title, $name, $type = 'text', $placeholder = '', $value = '')
    {
        $this->title = $title;
        $this->name = $name;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->value = $value;
    }

    public function render()
    {
        return view('components.input');
    }
}
