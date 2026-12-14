@props(['action'])

<form class="inline" method="POST" action="{{ $action }}"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')

    <button class="min-h-11 cursor-pointer rounded-md px-2 py-2 text-sm font-semibold text-red-700 hover:bg-red-50 hover:text-red-900 focus-visible:outline-2 focus-visible:outline-red-600" type="submit">Delete</button>
</form>