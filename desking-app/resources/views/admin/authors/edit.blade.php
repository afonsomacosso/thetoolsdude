@extends('layouts.admin')
@section('title', 'Edit '.$author->name)
@section('content')
<div class="max-w-2xl"><form action="{{ route('admin.authors.update', $author) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
@csrf @method('PUT')
<div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
    @if($author->photo)<img src="{{ $author->photo_url }}" class="w-20 h-20 rounded-2xl object-cover">@endif
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="label">Full Name</label><input type="text" name="name" value="{{ $author->name }}" required class="input"></div>
        <div><label class="label">Title</label><input type="text" name="title" value="{{ $author->title }}" class="input"></div>
        <div><label class="label">Email</label><input type="email" name="email" value="{{ $author->email }}" class="input"></div>
        <div><label class="label">Twitter</label><input type="text" name="twitter" value="{{ $author->twitter }}" class="input"></div>
        <div><label class="label">LinkedIn</label><input type="url" name="linkedin" value="{{ $author->linkedin }}" class="input"></div>
    </div>
    <div><label class="label">Bio</label><textarea name="bio" rows="5" class="input resize-none">{{ $author->bio }}</textarea></div>
    <div><label class="label">Replace Photo</label><input type="file" name="photo" accept="image/*" class="input text-sm py-2"></div>
</div>
<div class="flex gap-3"><button type="submit" class="btn-primary">Update Author</button><a href="{{ route('admin.authors.index') }}" class="btn-secondary">Cancel</a></div>
</form></div>
@endsection
