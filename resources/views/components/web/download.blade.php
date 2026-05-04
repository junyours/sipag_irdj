@php
  $items = [
    ['name' => 'DisKURSO_IMJR-Journal-Template', 'path' => 'files/downloads/DisKURSO_IMJR-Journal-Template.docx'],
  ]
@endphp

<div>
  <h1 class="bg-[#10174b] text-white p-2 font-semibold uppercase rounded-t-md">Downloads</h1>
  @foreach ($items as $item)
    <a href={{ asset($item['path']) }} target="_blank"
      class="flex items-center gap-2 border-x border-b rounded-b-md border-gray-200 hover:bg-gray-200 p-2 hover:text-[#0f6e9b]">
      <i data-lucide="download" class="size-5" stroke-width="1.5"></i>
      <span class="font-medium">{{ $item['name'] }}</span>
    </a>
  @endforeach
</div>