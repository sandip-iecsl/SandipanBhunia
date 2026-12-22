@extends('admin.layout')
@section('title','Section Builder')
@section('page-title','Section Builder')
@section('page-description','Visibility, order, layout and section copy')
@section('content')
<div id="sections" class="space-y-4">
@foreach($sections as $section)
<form method="POST" action="{{ route('admin.sections.update',$section) }}" data-section-id="{{ $section->id }}" class="bg-gray-800 border border-gray-700 rounded-xl p-5">
@csrf @method('PUT')
<div class="grid lg:grid-cols-[1fr_2fr_1fr_1fr_auto] gap-3 items-end">
    <div class="flex gap-1 pb-1">
        <button type="button" class="move-section px-2 py-2 bg-gray-700 rounded" data-direction="-1" title="Move up"><i class="fas fa-arrow-up"></i></button>
        <button type="button" class="move-section px-2 py-2 bg-gray-700 rounded" data-direction="1" title="Move down"><i class="fas fa-arrow-down"></i></button>
    </div>
    <div><label class="text-xs text-gray-400">Key</label><input value="{{ $section->key }}" disabled class="w-full px-3 py-2 bg-gray-900 border border-gray-700 rounded"></div>
    <div><label class="text-xs text-gray-400">Title</label><input name="title" value="{{ $section->title }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded"></div>
    <div><label class="text-xs text-gray-400">Layout</label><select name="layout_variant" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded">@foreach(['grid-2','grid-3','bento','masonry','list','carousel','hero'] as $variant)<option @selected($section->layout_variant === $variant)>{{ $variant }}</option>@endforeach</select></div>
    <div><label class="text-xs text-gray-400">Sort</label><input name="sort_order" type="number" min="0" value="{{ $section->sort_order }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded"></div>
    <button class="px-4 py-2 bg-indigo-600 rounded">Save</button>
</div>
<div class="grid lg:grid-cols-[auto_1fr] gap-3 mt-3">
    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($section->is_active)> Active</label>
    <input name="subtitle" value="{{ $section->subtitle }}" placeholder="Subtitle" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded">
</div>
</form>
@endforeach
</div>
<button id="saveOrder" class="mt-4 px-4 py-2 bg-green-700 rounded">Save Current Order</button>
@push('scripts')
<script>
const container=document.getElementById('sections');
container.querySelectorAll('.move-section').forEach(button=>{
 button.addEventListener('click',()=>{
  const form=button.closest('form');
  const sibling=button.dataset.direction==='-1' ? form.previousElementSibling : form.nextElementSibling;
  if(sibling) button.dataset.direction==='-1' ? container.insertBefore(form,sibling) : container.insertBefore(sibling,form);
 });
});
container.querySelectorAll('form').forEach((form,index)=>{
 const title=form.querySelector('[name=title]');
 title.insertAdjacentHTML('afterend','');
});
document.getElementById('saveOrder').addEventListener('click',async()=>{
 const ids=[...container.querySelectorAll('form')].map(f=>Number(f.dataset.sectionId));
 const response=await fetch('{{ route("admin.sections.reorder") }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({order:ids})});
 if(response.ok) location.reload();
});
</script>
@endpush
@endsection
