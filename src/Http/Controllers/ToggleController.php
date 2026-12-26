<?php

namespace Naif\ToggleSwitchField\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\MergeValue;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;
use Naif\ToggleSwitchField\ToggleSwitchField;

class ToggleController
{
    /**
     * Toggle a field from the index or detail view. The user must be allowed to
     * update the resource, and the attribute must be a visible, writable toggle field.
     */
    public function update(NovaRequest $request): JsonResponse
    {
        $validated = $request->validate([
            'resource_name' => ['required', 'string'],
            'resource_id' => ['required', function ($attribute, $value, $fail) {
                if (! is_int($value) && ! is_string($value)) {
                    $fail("The {$attribute} field must be a single resource key.");
                }
            }],
            'attribute' => ['required', 'string'],
            'new_value' => ['required', 'boolean'],
        ]);

        $resourceClass = Nova::resourceForKey($validated['resource_name']);

        abort_if(is_null($resourceClass), 404);

        $model = $resourceClass::newModel()->newQuery()->findOrFail($validated['resource_id']);

        $resource = new $resourceClass($model);

        // Same policy check Nova runs before its own update endpoint (throws a 403).
        $resource->authorizeToUpdate($request);

        $field = $this->findToggleField($request, $resource, $validated['attribute']);

        abort_if(is_null($field), 403, 'This attribute cannot be toggled.');

        if (! $model->isFillable($field->attribute)) {
            return response()->json(['error' => 'Invalid attribute. Make sure column is a fillable field.'], 400);
        }

        $model->{$field->attribute} = $request->boolean('new_value');
        $model->timestamps = false;
        $model->save();

        return response()->json([
            'attribute' => $field->attribute,
            'value' => (bool) $model->{$field->attribute},
        ]);
    }

    /**
     * Find the visible, writable toggle field for the given attribute on the resource.
     */
    protected function findToggleField(NovaRequest $request, $resource, string $attribute): ?ToggleSwitchField
    {
        $candidates = $this->flattenFields($resource->availableFields($request));

        // Resources may define the field only for the index / detail views.
        foreach (['fieldsForIndex', 'fieldsForDetail'] as $method) {
            if (method_exists($resource, $method)) {
                $candidates = array_merge($candidates, $this->flattenFields($resource->{$method}($request)));
            }
        }

        foreach ($candidates as $field) {
            if ($field instanceof ToggleSwitchField
                && $field->attribute === $attribute
                && $field->authorizedToSee($request)
                && ! $field->isReadonly($request)
                && ! data_get($field->meta(), 'extraAttributes.readonly', false)) {
                return $field;
            }
        }

        return null;
    }

    /**
     * Flatten panels (and other merge values) into a plain list of fields.
     */
    protected function flattenFields(iterable $fields): array
    {
        $flattened = [];

        foreach ($fields as $field) {
            if ($field instanceof MergeValue) {
                array_push($flattened, ...$this->flattenFields((array) $field->data));
            } elseif (is_object($field)) {
                $flattened[] = $field;
            }
        }

        return $flattened;
    }
}
