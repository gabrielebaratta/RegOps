<?php

namespace App\View\Components;


use Illuminate\View\Component;
use Illuminate\View\View;

class Textarea extends Component
{
    public $id;
    public $name;
    public $value;
    public $rows;
    public $required;

    public function __construct($id, $name, $value = null, $rows = 3, $required = false)
    {
        $this->id = $id;
        $this->name = $name;
        $this->value = $value;
        $this->rows = $rows;
        $this->required = $required;
    }

    public function render(): View
    {
        return view('components.textarea');
    }
}
