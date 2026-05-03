@props(['name'])

@error($name)
    <p class="mt-1 text-xs font-semibold text-crm-lost">{{ $message }}</p>
@enderror
