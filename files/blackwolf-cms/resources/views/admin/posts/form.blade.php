@extends('layouts.admin')
@section('title', $post->exists ? 'Edit post' : 'New post')
@push('head')<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/easymde/2.18.0/easymde.min.css">
<style>.EasyMDEContainer .CodeMirror{background:#0d1020;color:#e8eaf3;border-color:#232842}.editor-toolbar{background:#141826;border-color:#232842}.editor-toolbar button{color:#cbd0e4!important}.editor-toolbar button:hover,.editor-toolbar button.active{background:#232842;border-color:#232842}.CodeMirror-cursor{border-color:#fff}.editor-preview,.editor-preview-side{background:#0d1020;color:#e8eaf3}.editor-statusbar{color:#8d94ad}</style>@endpush
@section('content')
<div class="top"><div><h1>{{ $post->exists ? 'Edit post' : 'New post' }}</h1><p class="sub">Write in Markdown using the toolbar. Headings, bold, lists, links and images are supported.</p></div><a class="btn" href="{{ route('admin.posts.index') }}">Back</a></div>
<form method="post" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="card">
  @csrf @if($post->exists) @method('PUT') @endif
  <label>Title</label><input type="text" name="title" value="{{ old('title', $post->title) }}" required>
  <div class="row">
    <div><label>URL slug</label><input type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="auto-generated from title"><div class="hint">Lowercase letters, numbers and dashes only.</div></div>
    <div><label>Publish date</label><input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"><div class="hint">A future date schedules the post.</div></div>
  </div>
  <label>Short summary (shown on cards)</label><textarea name="excerpt" style="min-height:70px" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
  <label>Content</label><textarea id="body" name="body">{{ old('body', $post->body) }}</textarea>
  <div class="row">
    <div><label>Cover image</label><input type="file" name="cover" accept="image/*">
      @if($post->cover_url)<div style="margin-top:10px"><img class="thumb" style="width:140px;height:80px" src="{{ $post->cover_url }}" alt=""><label class="chk"><input type="checkbox" name="remove_cover" value="1"> Remove current image</label></div>@endif
    </div>
    <div><label>SEO description</label><textarea name="meta_description" style="min-height:70px" maxlength="300">{{ old('meta_description', $post->meta_description) }}</textarea></div>
  </div>
  <label class="chk"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}> Published (untick to keep as draft)</label>
  <div class="actions" style="margin-top:22px"><button class="btn p">{{ $post->exists ? 'Save changes' : 'Create post' }}</button></div>
</form>
@endsection
@push('scripts')<script src="https://cdnjs.cloudflare.com/ajax/libs/easymde/2.18.0/easymde.min.js"></script>
<script>if(window.EasyMDE){new EasyMDE({element:document.getElementById('body'),spellChecker:false,minHeight:'320px',status:['words'],forceSync:true})}</script>@endpush
