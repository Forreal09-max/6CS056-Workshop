@props(['action'])

<form method="POST" action="{{ $action }}"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
</form>