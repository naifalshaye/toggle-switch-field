<?php

namespace Naif\ToggleSwitchField;

use Laravel\Nova\Fields\Field;

class ToggleSwitchField extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'toggle-switch-field';

    /**
     * Set the switch color. Only hex color codes (#RGB / #RRGGBB) are applied;
     * any other value falls back to the default green.
     *
     * @return $this
     */
    public function color($color)
    {
        if (! isset($color)) {
            return $this;
        }

        $isColorHexCode = is_string($color)
            && preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color) === 1;

        return $this->withMeta([
            'background-color' => $color,
            'color' => $isColorHexCode ? $color : '#3AB95A',
        ]);
    }

    /**
     * Show an interactive toggle (true) or a read-only icon (false) on the index view.
     *
     * @return $this
     */
    public function indexToggle($show = true)
    {
        return $this->withMeta([
            'index_toggle' => (bool) $show,
        ]);
    }

    /**
     * Show an interactive toggle (true) or a read-only icon (false) on the detail view.
     *
     * @return $this
     */
    public function detailToggle($show = true)
    {
        return $this->withMeta([
            'detail_toggle' => (bool) $show,
        ]);
    }

    /**
     * Nova 5 no longer sets extraAttributes.readonly on read-only fields. The
     * components read the readonly flag, but a 2.x build of this field, which a
     * browser may still have cached after an upgrade, only reads extraAttributes.
     */
    public function jsonSerialize(): array
    {
        $data = parent::jsonSerialize();

        if (! empty($data['readonly'])) {
            $data['extraAttributes'] = array_merge((array) ($data['extraAttributes'] ?? []), ['readonly' => true]);
        }

        return $data;
    }
}
