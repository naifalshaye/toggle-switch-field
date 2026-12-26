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

    public function color($color)
    {
        if (isset($color)) {
            $isColorHexCode = preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color) === 1;
            if ($isColorHexCode) {
                return $this->withMeta([
                    'background-color' => $color,
                    'color' => $color,
                ]);
            }
            return $this->withMeta([
                'background-color' => $color,
                'color' => '#3AB95A',

            ]);
        }
    }

    public function indexToggle($show)
    {
        return $this->withMeta([
            'index_toggle' => $show
        ]);
    }

    public function detailToggle($show)
    {
        return $this->withMeta([
            'detail_toggle' => $show
        ]);
    }

    /**
     * Nova 5 no longer sets extraAttributes.readonly on read-only fields,
     * which the toggle uses to show itself disabled.
     *
     * @return array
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
