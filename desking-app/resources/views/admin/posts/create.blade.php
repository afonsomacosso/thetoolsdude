@extends('layouts.admin')
@section('title', 'New '.ucfirst($type))
@section('content')
<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" x-data="postEditor()">
@csrf
<input type="hidden" name="type" value="{{ $type }}">

<div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-6">

    {{-- Left: Main editor --}}
    <div class="space-y-5">
        {{-- Title --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <div class="mb-5">
                <label class="label">Post Title</label>
                <input type="text" name="title" x-model="title" @input="generateSlug()" required class="input text-xl font-bold h-14 text-slate-900" placeholder="{{ $type === 'review' ? 'e.g. Notion Review 2026: Features, Pricing & Verdict' : 'Post title...' }}">
            </div>
            <div>
                <label class="label">Permalink (Slug)</label>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400 flex-shrink-0">desking.app/</span>
                    <input type="text" name="slug" x-model="slug" class="input text-sm font-mono flex-1" placeholder="auto-generated">
                </div>
            </div>
        </div>

        {{-- Software info (reviews only) --}}
        @if($type === 'review')
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Software Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="label">Software Name</label><input type="text" name="software_name" class="input" placeholder="e.g. Notion"></div>
                <div><label class="label">Software Website</label><input type="url" name="software_website" class="input" placeholder="https://notion.so"></div>
                <div><label class="label">Affiliate URL</label><input type="url" name="affiliate_url" class="input" placeholder="https://...?ref=desking"></div>
                <div><label class="label">Category</label><input type="text" name="software_category" class="input" placeholder="e.g. Project Management"></div>
                <div><label class="label">Starting Price (USD/mo)</label><input type="number" name="starting_price" step="0.01" class="input" placeholder="0.00"></div>
                <div class="flex items-center gap-3 pt-5">
                    <input type="checkbox" name="has_free_plan" id="free_plan" value="1" class="w-4 h-4 rounded text-indigo-600">
                    <label for="free_plan" class="text-sm font-medium text-slate-700">Has Free Plan</label>
                </div>
            </div>
            <div class="mt-4">
                <label class="label">Software Logo</label>
                <input type="file" name="software_logo" accept="image/*" class="input text-sm py-2">
            </div>
        </div>
        @endif

        {{-- Summary (review) --}}
        @if($type === 'review')
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Summary</h3>
            <textarea name="summary" rows="4" class="input resize-none" placeholder="Quick 2-3 sentence overview. This appears in the highlighted summary box at the top of the review."></textarea>
        </div>
        @endif

        {{-- Content --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <label class="label mb-3">Content</label>
            <textarea name="content" rows="20" class="input font-mono text-sm resize-y" placeholder="Write your content here... HTML is supported."></textarea>
        </div>

        {{-- Pros & Cons (review) --}}
        @if($type === 'review')
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-5">Pros & Cons</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="label">Pros (one per line)</label>
                    <textarea name="pros_text" rows="6" class="input resize-none text-sm" placeholder="Easy to use&#10;Great collaboration&#10;Affordable pricing" x-model="prosText"></textarea>
                    <input type="hidden" name="pros" :value="JSON.stringify(prosText.split('\n').filter(s => s.trim()))">
                </div>
                <div>
                    <label class="label">Cons (one per line)</label>
                    <textarea name="cons_text" rows="6" class="input resize-none text-sm" placeholder="Limited storage on free plan&#10;No offline mode" x-model="consText"></textarea>
                    <input type="hidden" name="cons" :value="JSON.stringify(consText.split('\n').filter(s => s.trim()))">
                </div>
            </div>
        </div>

        {{-- Rating & Verdict (review) --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-5">Rating & Verdict</h3>
            <div class="mb-5">
                <label class="label">Editorial Rating (1-5)</label>
                <div class="flex items-center gap-3">
                    <input type="range" name="rating" min="1" max="5" step="0.1" x-model="rating" class="w-48">
                    <span class="text-2xl font-extrabold text-amber-500" x-text="parseFloat(rating).toFixed(1)">5.0</span>
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg width="20" height="20" :fill="${{ $i }} <= Math.round(rating) ? '#F59E0B' : '#CBD5E1'" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endfor
                    </div>
                </div>
            </div>
            <div>
                <label class="label">Verdict</label>
                <textarea name="verdict" rows="5" class="input resize-none text-sm" placeholder="Your final assessment of this software. What makes it stand out? Who should use it?"></textarea>
            </div>
        </div>

        {{-- Pricing Plans (review) --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6" x-data="pricingEditor()">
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
                            <div><label class="label">Plan Name</label><input type="text" :name="'pricing['+index+'][name]'" x-model="plan.name" class="input text-sm" placeholder="Starter"></div>
                            <div><label class="label">Price/mo</label><input type="number" step="0.01" :name="'pricing['+index+'][price]'" x-model="plan.price" class="input text-sm" placeholder="0"></div>
                            <div><label class="label">Period</label>
                                <select :name="'pricing['+index+'][billing_period]'" x-model="plan.period" class="input text-sm">
                                    <option>month</option><option>year</option><option>one-time</option>
                                </select>
                            </div>
                            <div><label class="label">Badge</label><input type="text" :name="'pricing['+index+'][badge]'" x-model="plan.badge" class="input text-sm" placeholder="Most Popular"></div>
                            <div><label class="label">Affiliate URL</label><input type="url" :name="'pricing['+index+'][affiliate_url]'" x-model="plan.affiliateUrl" class="input text-sm" placeholder="Leave blank to use main URL"></div>
                            <div class="flex items-end pb-1">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" :name="'pricing['+index+'][is_featured]'" x-model="plan.featured" value="1" class="w-4 h-4 rounded text-indigo-600">
                                    <span class="text-sm font-medium text-slate-700">Featured</span>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="label">Features (one per line)</label>
                            <textarea :name="'pricing['+index+'][features]'" x-model="plan.features" rows="5" class="input text-sm resize-none font-mono" placeholder="5 users&#10;10 GB storage&#10;Email support"></textarea>
                        </div>
                    </div>
                </template>
                <div x-show="plans.length === 0" class="text-center py-8 text-slate-400 text-sm border-2 border-dashed border-slate-200 rounded-xl">
                    No pricing plans yet. Click "Add Plan" to get started.
                </div>
            </div>
        </div>
        @endif

        {{-- Ranking items --}}
        @if($type === 'ranking')
        <div class="bg-white rounded-2xl border border-slate-100 p-6" x-data="rankingEditor({{ json_encode($reviews) }})">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-slate-900">Ranking Items</h3>
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open=!open" class="btn-secondary text-sm">Add Software</button>
                    <div x-show="open" @click.outside="open=false" class="absolute right-0 top-full mt-1 w-72 bg-white rounded-xl shadow-xl border border-slate-100 py-1 max-h-64 overflow-y-auto z-10">
                        <template x-for="review in availableReviews" :key="review.id">
                            <button type="button" @click="addItem(review); open=false" class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-indigo-50 flex items-center gap-3">
                                <span class="font-medium" x-text="review.software_name || review.title"></span>
                                <span class="text-xs text-slate-400 ml-auto" x-text="review.rating ? review.rating+'/5' : ''"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <template x-for="(item, index) in selectedItems" :key="item.id">
                    <div class="flex items-center gap-3 border border-slate-200 rounded-xl p-3">
                        <span class="w-7 h-7 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center text-sm font-bold flex-shrink-0" x-text="index+1"></span>
                        <input type="hidden" :name="'ranking_items['+index+'][review_post_id]'" :value="item.id">
                        <span class="flex-1 text-sm font-medium" x-text="item.software_name || item.title"></span>
                        <input type="text" :name="'ranking_items['+index+'][badge]'" placeholder="Badge (opt.)" class="input text-xs w-36">
                        <button type="button" @click="moveUp(index)" class="text-slate-400 hover:text-slate-700">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 15l7-7 7 7" stroke-width="2" stroke-linecap="round"/></svg>
                        </button>
                        <button type="button" @click="moveDown(index)" class="text-slate-400 hover:text-slate-700">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"/></svg>
                        </button>
                        <button type="button" @click="removeItem(index)" class="text-red-400 hover:text-red-600">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>
        @endif

        {{-- Gallery --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6">
            <h3 class="font-bold text-slate-900 mb-4">Gallery Images</h3>
            <input type="file" name="gallery_images[]" multiple accept="image/*" class="input text-sm py-2">
            <p class="text-xs text-slate-400 mt-2">All images will be automatically converted to WebP and named after the post title.</p>
        </div>

    </div>

    {{-- Right: Sidebar options --}}
    <div class="space-y-5">

        {{-- Publish --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Publish</h3>
            <div class="mb-4">
                <label class="label">Status</label>
                <select name="status" class="input text-sm">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <button type="submit" class="btn-primary w-full justify-center">Save Post</button>
            <a href="{{ route('admin.posts.index') }}" class="btn-secondary w-full justify-center mt-2 text-sm">Cancel</a>
        </div>

        {{-- Featured Image --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Featured Image</h3>
            <input type="file" name="featured_image" accept="image/*" class="input text-sm py-2 mb-3" x-ref="featuredImg" @change="previewImage($refs.featuredImg, 'featuredPreview')">
            <img id="featuredPreview" class="w-full rounded-xl object-cover hidden" style="max-height:160px">
            <div class="mt-3">
                <label class="label">Alt Text</label>
                <input type="text" name="featured_image_alt" class="input text-sm" placeholder="Describe the image...">
            </div>
        </div>

        {{-- Categories --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Categories</h3>
            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                @foreach($categories as $cat)
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="categories[]" value="{{ $cat->id }}" class="w-4 h-4 rounded text-indigo-600">
                    <span class="text-sm text-slate-700">{{ $cat->name }}</span>
                    @if($cat->parent)<span class="text-xs text-slate-400">({{ $cat->parent->name }})</span>@endif
                </label>
                @endforeach
            </div>
        </div>

        {{-- Authors --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">Authors</h3>
            <div class="space-y-3">
                <div><label class="label">Author</label>
                    <select name="author_id" class="input text-sm">
                        <option value="">Select author</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Co-Author</label>
                    <select name="co_author_id" class="input text-sm">
                        <option value="">None</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="label">Reviewed By</label>
                    <select name="reviewed_by_id" class="input text-sm">
                        <option value="">None</option>
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <h3 class="font-bold text-slate-900 mb-4">SEO</h3>
            <div class="space-y-3">
                <div>
                    <label class="label">SEO Title <span class="text-slate-400 normal-case font-normal">(<span x-text="(seoTitle || title).length"></span>/70)</span></label>
                    <input type="text" name="seo_title" x-model="seoTitle" maxlength="70" class="input text-sm" placeholder="Auto-generated from title">
                    <div class="mt-1 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full transition-all" :style="'width:'+Math.min(100,(seoTitle||title).length/70*100)+'%'"></div>
                    </div>
                </div>
                <div>
                    <label class="label">Meta Description <span class="text-slate-400 normal-case font-normal">(<span x-text="seoDesc.length"></span>/160)</span></label>
                    <textarea name="seo_description" x-model="seoDesc" maxlength="160" rows="3" class="input text-sm resize-none" placeholder="Brief description for search engines..."></textarea>
                </div>
                <div>
                    <label class="label">Tags</label>
                    <input type="text" name="seo_tags" class="input text-sm" placeholder="tag1, tag2, tag3">
                </div>
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="noindex" value="1" class="w-4 h-4 rounded text-indigo-600">
                    <span class="text-sm text-slate-700">No-index this page</span>
                </label>
            </div>
        </div>

        {{-- Excerpt --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <label class="label">Excerpt</label>
            <textarea name="excerpt" rows="3" maxlength="500" class="input text-sm resize-none" placeholder="Short description for listings..."></textarea>
        </div>

    </div>
</div>
</form>

<script>
function postEditor() {
    return {
        title: '',
        slug: '',
        rating: 5.0,
        prosText: '',
        consText: '',
        seoTitle: '',
        seoDesc: '',
        generateSlug() {
            if (!this.slug || this.slug === this._lastAutoSlug) {
                this._lastAutoSlug = this.title.toLowerCase().replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-').trim('-');
                this.slug = this._lastAutoSlug;
            }
        },
        previewImage(input, previewId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.getElementById(previewId);
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
    };
}

function pricingEditor() {
    return {
        plans: [],
        nextId: 0,
        addPlan() { this.plans.push({ id: this.nextId++, name:'', price:'', period:'month', badge:'', affiliateUrl:'', featured:false, features:'' }); },
        removePlan(i) { this.plans.splice(i, 1); }
    };
}

function rankingEditor(reviews) {
    return {
        availableReviews: reviews,
        selectedItems: [],
        addItem(review) {
            if (!this.selectedItems.find(i => i.id === review.id)) this.selectedItems.push(review);
        },
        removeItem(i) { this.selectedItems.splice(i, 1); },
        moveUp(i) { if (i > 0) { [this.selectedItems[i-1], this.selectedItems[i]] = [this.selectedItems[i], this.selectedItems[i-1]]; this.selectedItems = [...this.selectedItems]; } },
        moveDown(i) { if (i < this.selectedItems.length-1) { [this.selectedItems[i], this.selectedItems[i+1]] = [this.selectedItems[i+1], this.selectedItems[i]]; this.selectedItems = [...this.selectedItems]; } }
    };
}
</script>
@endsection
