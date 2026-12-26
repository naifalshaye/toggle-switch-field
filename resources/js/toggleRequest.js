/**
 * Normalize a stored value (1/0, "1"/"0", true/false, null) the same way as before: 1, 0 or null.
 */
export function toggleValue(value) {
  const number = Number(value)

  return number === 1 ? 1 : number === 0 ? 0 : null
}

/**
 * Persist a toggle change from the index / detail views.
 *
 * The UI is updated optimistically and rolled back when the request fails
 * (e.g. 403 when the user is not allowed to update the resource).
 */
export default function toggleRequest(vm, event) {
  const previous = vm.value
  const next = event.target.checked ? 1 : 0

  vm.value = next
  vm.saving = true

  return Nova.request()
    .post('/nova-vendor/naif/toggle-switch-field/update-toggle', {
      resource_id: vm.resource?.id?.value ?? vm.resourceId,
      resource_name: vm.resourceName,
      attribute: vm.field.attribute,
      new_value: next === 1,
    })
    .catch(error => {
      vm.value = previous
      event.target.checked = previous === 1

      const data = error?.response?.data || {}
      Nova.error(data.message || data.error || 'The value could not be updated.')
    })
    .finally(() => {
      vm.saving = false
    })
}
