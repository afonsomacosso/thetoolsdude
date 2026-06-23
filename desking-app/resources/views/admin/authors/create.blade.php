@extends('layouts.admin')
@section('title', 'Add Author')
@section('content')
<div class="max-w-2xl"><form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
@csrf
<div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><label class="label">Full Name</label><input type="text" name="name" required class="input"></div>
        <div><label class="label">Title / Role</label><input type="text" name="title" class="input" placeholder="Senior Editor"></div>
        <div><label class="label">Email</label><input type="email" name="email" class="input"></div>
        <div><label class="label">Twitter Handle</label><input type="text" name="twitter" class="input" placeholder="handle"></div>
        <div><label class="label">LinkedIn URL</label><input type="url" name="linkedin" class="input"></div>
        <div><label class="label">Website</label><input type="url" name="website" class="input"></div>
    </div>
    <div><label class="label">Bio</label><textarea name="bio" rows="5" class="input resize-none" placeholder="Author biography..."></textarea></div>
    <div><label class="label">Photo</label><input type="file" name="photo" accept="image/*" class="input text-sm py-2"></div>
</div>
<div class="flex gap-3"><button type="submit" class="btn-primary">Create Author</button><a href="{{ route('admin.authors.index') }}" class="btn-secondary">Cancel</a></div>
</form></div>
@endsection
