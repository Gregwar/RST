<?php

namespace Gregwar\RST\HTML\Nodes;

use Gregwar\RST\Nodes\CodeNode as Base;

class CodeNode extends Base
{
    public function render()
    {
        if ($this->raw) {
            return $this->value;
        } else {
            $attributes = $this->language ? " class=\"".htmlspecialchars((string) $this->language)."\"" : "";
            return "<pre><code$attributes>".htmlspecialchars((string) $this->value)."</code></pre>";
        }
    }
}
