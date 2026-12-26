<template>
  <PanelItem :index="index" :field="field">
    <template #value>
      <div v-if="!showToggle">
        <span v-show="value === 1">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            width="24"
            height="24"
            class="inline-block text-green-500"
            role="presentation"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </span>
        <span v-show="value === 0">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            width="24"
            height="24"
            class="inline-block text-red-500"
            role="presentation"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </span>
      </div>
      <div v-else>
        <input
          :id="field.attribute"
          type="checkbox"
          class="custom-color"
          :style="switchStyle"
          :aria-label="field.name"
          :checked="value === 1"
          :disabled="isDisabled"
          @click.stop
          @change="toggle"
        />
      </div>
    </template>
  </PanelItem>
</template>

<script>
import toggleRequest, { toggleValue } from '../toggleRequest'

export default {
  props: ['index', 'resource', 'resourceName', 'resourceId', 'field'],

  data() {
    return {
      value: toggleValue(this.field.value),
      saving: false,
    }
  },

  watch: {
    // Keep in sync when Nova refreshes the resource (e.g. index polling, after an action).
    'field.value'(value) {
      this.value = toggleValue(value)
    },
  },

  computed: {
    showToggle() {
      return this.field.detail_toggle === undefined || Boolean(this.field.detail_toggle)
    },

    isDisabled() {
      return (
        this.saving ||
        Boolean(this.field.readonly || this.field.extraAttributes?.readonly) ||
        this.resource?.authorizedToUpdate === false
      )
    },

    switchStyle() {
      return { backgroundColor: this.field.color || '#3AB95A' }
    },
  },

  methods: {
    toggle(event) {
      toggleRequest(this, event)
    },
  },
}
</script>
