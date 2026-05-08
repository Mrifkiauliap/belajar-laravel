@props(['messages', 'field'])

<div {{ $attributes }} class="text-sm text-red-600 dark:text-red-400">
  @foreach ($messages as $message)
    <p>{{ $message }}</p>
  @endforeach
</div>
