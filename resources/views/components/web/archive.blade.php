@php
  $archives = App\Models\Archive::query()
    ->orderByDesc('volume')
    ->orderByDesc('issue')
    ->orderByDesc('from_month')
    ->orderByDesc('to_month')
    ->limit(10)
    ->get();
@endphp

<div>
  <h1 class="bg-[#10174b] text-white p-2 font-semibold uppercase rounded-t-md">Quarterly Archive</h1>
  @foreach ($archives as $archive)
    <a href="{{ route('archive', [
      'volume' => $archive->volume,
      'issue' => $archive->issue,
      'from_month' => $archive->from_month,
      'to_month' => $archive->to_month
    ]) }}"
      class="flex items-center gap-2 border-x border-b rounded-b-md border-gray-200 hover:bg-gray-200 p-2 hover:text-[#0f6e9b]  {{ request()->is("archive/volume-{$archive->volume}/issue-{$archive->issue}/{$archive->from_month}/{$archive->to_month}") ? 'text-[#0f6e9b]' : '' }}">
      <i data-lucide="circle-plus" class="size-5 shrink-0" stroke-width="1.5"></i>
      <span class="font-medium">Volume {{ $archive->volume }}, Issue {{ $archive->issue }},
        {{ Carbon\Carbon::parse($archive->from_month)->format('F Y') }} -
        {{ Carbon\Carbon::parse($archive->to_month)->format('F Y') }}</span>
    </a>
  @endforeach
</div>