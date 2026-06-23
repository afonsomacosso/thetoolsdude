@extends('layouts.admin')
@section('title', 'Edit: '.$post->title)
@section('content')
<form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" x-data="postEditor()">
@csrf @method('PUT')
<input type="hidden" name="type" value="{{ $post->type }}">

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-6">
    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <div class="mb-5">
                <label class="label">Post Title</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="input text-xl font-bold h-14 text-slate-900">
            </div>
            <div>
                <label class="label">Permalink</label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400">desking.app/</span>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="input text-sm font-mono flex-1">
                    <a href="{{ url('/'.$post->slug) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium whitespace-nowrap">View Live</a>
                </div>
            </div>
        </div>

        @if($post->type === 'review')
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Software Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="label">Software Name</label><input type="text" name="software_name" value="{{ $post->software_name }}" class="input"></div>
                <div><label class="label">Software Website</label><input type="url" name="software_website" value="{{ $post->software_website }}" class="input"></div>
                <div><label class="label">Affiliate URL</label><input type="url" name="affiliate_url" value="{{ $post->affiliate_url }}" class="input"></div>
                <div><label class="label">Category</label><input type="text" name="software_category" value="{{ $post->software_category }}" class="input"></div>
                <div><label class="label">Starting Price</label><input type="number" name="starting_price" value="{{ $post->starting_price }}" step="0.01" class="input"></div>
                <div class="flex items-center gap-3 pt-5">
                    <input type="checkbox" name="has_free_plan" id="free_plan" value="1" {{ $post->has_free_plan ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600">
                    <label for="free_plan" class="text-sm font-medium text-slate-700">Has Free Plan</label>
                </div>
            </div>
            @if($post->software_logo)
            <div class="mt-4 flex items-start gap-3">
                <img src="{{ $post->software_logo_url }}" class="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-100 p-1">
                <div class="flex-1"><label class="label">Replace Logo</label><input type="file" name="software_logo" accept="image/*" class="input text-sm py-2"></div>
            </div>
            @else
            <div class="mt-4"><label class="label">Software Logo</label><input type="file" name="software_logo" accept="image/*" class="input text-sm py-2"></div>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Summary</h3>
            <textarea name="summary" rows="4" class="input resize-none">{{ $post->summary }}</textarea>
        </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <label class="label mb-3">Content</label>
            <textarea name="content" rows="20" class="input font-mono text-sm resize-y">{{ $post->content }}</textarea>
        </div>

        @if($post->type === 'review')
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-5">Pros & Cons</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="label">Pros</label>
                    <textarea name="pros_text" rows="6" class="input resize-none text-sm" x-model="prosText">{{ is_array($post->pros) ? implode("\n",$post->pros) : '' }}</textarea>
                    <input type="hidden" name="pros" :value="JSON.stringify(prosText.split('\n').filter(s => s.trim()))">
                </div>
                <div>
                    <label class="label">Cons</label>
                    <textarea name="cons_text" rows="6" class="input resize-none text-sm" x-model="consText">{{ is_array($post->cons) ? implode("\n",$post->cons) : '' }}</textarea>
                    <input type="hidden" name="cons" :value="JSON.stringify(consText.split('\n').filter(s => s.trim()))">
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-5">Rating & Verdict</h3>
            <div class="mb-5">
                <label class="label">Rating</label>
                <div class="flex items-center gap-3">
                    <input type="range" name="rating" min="1" max="5" step="0.1" value="{{ $post->rating ?? 5 }}" x-model="rating" class="w-48">
                    <span class="text-2xl font-extrabold text-amber-500" x-text="parseFloat(rating).toFixed(1)">{{ $post->rating ?? '5.0' }}</span>
                </div>
            </div>
            <div><label class="label">Verdict</label><textarea name="verdict" rows="5" class="input resize-none text-sm">{{ $post->verdict }}</textarea></div>
        </div>

        {{-- Pricing Plans --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6" x-data="pricingEditor({{ json_encode($post->pricingPlans) }})">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-slate-900">Pricing Plans</h3>
                <button type="button" @click="addPlan()" class="btn-secondary text-sm">Add Plan</button>
            </div>
            <div class="space-y-4">
                <template x-for="(plan, index) in plans" :key="plan.id">
                    <div class="border border-slate-200 rounded-xl p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold text-slate-800 text-sm">Plan <span x-text="index+1"></span></h4>
                            <button type="button" @click="removePlan(index)" class="text-red-400 hover:text-red-600 transition-colors">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5" stroke-linecap="round"/></svg>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div><label class="label">Plan Name</label><input type="text" :name="'pricing['+index+'][name]'" x-model="plan.name" class="input text-sm"></div>
                            <div><label class="label">Price</label><input type="number" step="0.01" :name="'pricing['+index+'][price]'" x-model="plan.price" class="input text-sm"></div>
                            <div><label class="label">Period</label><select :name="'pricing['+index+'][billing_period]'" x-model="plan.billing_period" class="input text-sm"><option>month</option><option>year</option><option>one-time</option></select></div>
                            <div><label class="label">Badge</label><input type="text" :name="'pricing['+index+'][badge]'" x-model="plan.badge" class="input text-sm"></div>
                            <div><label class="label">Affiliate URL</label><input type="url" :name="'pricing['+index+'][affiliate_url]'" x-model="plan.affiliate_url" class="input text-sm"></div>
                            <div class="flex items-end pb-1"><label class="flex items-center gap-2"><input type="checkbox" :name="'pricing['+index+'][is_featured]'" :checked="plan.is_featured" value="1" class="w-4 h-4 rounded text-indigo-600"><span class="text-sm font-medium text-slate-700">Featured</span></label></div>
                        </div>
                        <div><label class="label">Features (one per line)</label>
                            <textarea :name="'pricing['+index+'][features]'" x-model="plan.features_text" rows="5" class="input text-sm resize-none font-mono"></textarea>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        @endif

        {{-- Gallery --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Gallery</h3>
            @if($post->images->isNotEmpty())
            <div class="grid grid-cols-4 gap-3 mb-4">
                @foreach($post->images as $img)
                <div class="relative group aspect-video rounded-xl overflow-hidden bg-slate-100">
                    <img src="{{ $img->url }}" class="w-full h-full object-cover">
                    <button type="button" onclick="deleteImage({{ $img->id }}, this)" class="absolute top-1 right-1 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg width="10" height="10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="3"/></svg>
                    </button>
                </div>
                @endforeach
            </div>
            @endif
            <input type="file" name="gallery_images[]" multiple accept="image/*" class="input text-sm py-2">
            <p class="text-xs text-slate-400 mt-2">Add more images. All will be converted to WebP.</p>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Publish</h3>
            <div class="mb-4">
                <label class="label">Status</label>
                <select name="status" class="input text-sm">
                    <option value="draft" {{ $post->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $post->status === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <button type="submit" class="btn-primary w-full justify-center">Update Post</button>
            <a href="{{ route('admin.posts.index') }}" class="btn-secondary w-full justify-center mt-2 text-sm">Back to Posts</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Featured Image</h3>
            @if($post->featured_image)
            <img src="{{ $post->featured_image_url }}" class="w-full rounded-xl object-cover mb-3" style="max-height:150px">
            @endif
            <input type="file" name="featured_image" accept="image/*" class="input text-sm py-2 mb-3" @change="previewImage($event.target, 'featuredPreview')">
            <img id="featuredPreview" class="w-full rounded-xl object-cover hidden mt-2" style="max-height:150px">
            <div class="mt-3"><label class="label">Alt Text</label><input type="text" name="featured_image_alt" value="{{ $post->featured_image_alt }}" class="input text-sm"></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Categories</h3>
            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                @foreach($categories as $cat)
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ $post->categories->contains($cat->id) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600">
                    <span class="text-sm text-slate-700">{{ $cat->name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Authors</h3>
            <div class="space-y-3">
                <div><label class="label">Author</label>
                    <select name="author_id" class="input text-sm">
                        <option value="">None</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ $post->author_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Co-Author</label>
                    <select name="co_author_id" class="input text-sm">
                        <option value="">None</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ $post->co_author_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Reviewed By</label>
                    <select name="reviewed_by_id" class="input text-sm">
                        <option value="">None</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ $post->reviewed_by_id == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">SEO</h3>
            <div class="space-y-3">
                <div><label class="label">SEO Title</label><input type="text" name="seo_title" value="{{ $post->getRawOriginal('seo_title') }}" maxlength="70" class="input text-sm"></div>
                <div><label class="label">Meta Description</label><textarea name="seo_description" maxlength="160" rows="3" class="input text-sm resize-none">{{ $post->seo_description }}</textarea></div>
                <div><label class="label">Tags</label><input type="text" name="seo_tags" value="{{ is_array($post->seo_tags) ? implode(', ', $post->seo_tags) : '' }}" class="input text-sm"></div>
                <label class="flex items-center gap-2.5"><input type="checkbox" name="noindex" value="1" {{ $post->noindex ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600"><span class="text-sm text-slate-700">No-index</span></label>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <label class="label">Excerpt</label>
            <textarea name="excerpt" rows="3" maxlength="500" class="input text-sm resize-none">{{ $post->excerpt }}</textarea>
        </div>
    </div>
</div>
</form>

<script>
function postEditor() {
    return {
        title: '{{ addslashes($post->title) }}',
        slug: '{{ $post->slug }}',
        rating: {{ $post->rating ?? 5 }},
        prosText: `{{ is_array($post->pros) ? implode("\n", $post->pros) : '' }}`,
        consText: `{{ is_array($post->cons) ? implode("\n", $post->cons) : '' }}`,
        seoTitle: '',
        seoDesc: '',
        previewImage(input, previewId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { const img = document.getElementById(previewId); img.src = e.target.result; img.classList.remove('hidden'); };
                reader.readAsDataURL(file);
            }
        }
    };
}

function pricingEditor(existingPlans) {
    return {
        plans: (existingPlans || []).map((p, i) => ({
            id: i,
            name: p.name || '',
            price: p.price || '',
            billing_period: p.billing_period || 'month',
            badge: p.badge || '',
            affiliate_url: p.affiliate_url || '',
            is_featured: p.is_featured || false,
            features_text: Array.isArray(p.features) ? p.features.join('\n') : (p.features || '')
        })),
        nextId: (existingPlans || []).length,
        addPlan() { this.plans.push({ id: this.nextId++, name:'', price:'', billing_period:'month', badge:'', affiliate_url:'', is_featured:false, features_text:'' }); },
        removePlan(i) { this.plans.splice(i, 1); }
    };
}

async function deleteImage(id, btn) {
    if (!confirm('Delete this image?')) return;
    const res = await fetch(`/admin/images/${id}`, { method:'DELETE', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}', 'Accept':'application/json'}});
    if (res.ok) btn.closest('.relative').remove();
}
</script>
@endsection
