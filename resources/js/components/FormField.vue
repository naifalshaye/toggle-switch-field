<template>
  <DefaultField
    :field="field"
    :errors="errors"
    :show-help-text="showHelpText"
    :full-width-content="fullWidthContent"
  >
    <template #field>
      <input
        :id="field.uniqueKey"
        v-model="value"
        type="checkbox"
        class="custom-color"
        :style="switchStyle"
        :true-value="1"
        :false-value="0"
        :disabled="isDisabled"
      />
    </template>
  </DefaultField>
</template>

<script>
import { FormField, HandlesValidationErrors } from 'laravel-nova'

export default {
  mixins: [FormField, HandlesValidationErrors],

  props: ['resourceName', 'resourceId', 'field'],

  computed: {
    isDisabled() {
      return Boolean(this.isReadonly || this.field.extraAttributes?.readonly)
    },

    switchStyle() {
      return { backgroundColor: this.field.color || '#3AB95A' }
    },
  },

  methods: {
    /*
     * Set the initial, internal value for the field.
     */
    setInitialValue() {
      this.value = [1, '1', true, 'true'].includes(this.field.value) ? 1 : 0
    },

    /**
     * Fill the given FormData object with the field's internal value.
     */
    fill(formData) {
      this.fillIfVisible(formData, this.fieldAttribute, this.value === 1 ? 1 : 0)
    },
  },
}
</script>
