<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\AuthorController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SubscribeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\AuthorController as AdminAuthorController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\SubscriberController;

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/api/search', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
Route::get('/our-authors', [AuthorController::class, 'index'])->name('authors.index');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe');
Route::get('/unsubscribe/{token}', [SubscribeController::class, 'unsubscribe'])->name('unsubscribe');

// Static pages
Route::view('/about-us', 'frontend.pages.about')->name('about');
Route::view('/contact', 'frontend.pages.contact')->name('contact');
Route::view('/privacy-policy', 'frontend.pages.privacy')->name('privacy');
Route::view('/terms-and-conditions', 'frontend.pages.terms')->name('terms');
Route::view('/cookie-policy', 'frontend.pages.cookie')->name('cookie');
Route::view('/affiliate-disclosure', 'frontend.pages.affiliate')->name('affiliate');
Route::view('/editorial-guidelines', 'frontend.pages.editorial')->name('editorial');
Route::view('/do-not-track', 'frontend.pages.donottrack')->name('donottrack');
Route::view('/data-processing-addendum', 'frontend.pages.dpa')->name('dpa');
Route::view('/categories', 'frontend.pages.categories')->name('categories');

// Authors
Route::get('/zari-mbale', fn() => redirect()->route('author.show', 'zari-mbale'));
Route::get('/author/{author:slug}', [AuthorController::class, 'show'])->name('author.show');

// Categories
Route::get('/topics/{slug}', [CategoryController::class, 'show'])->where('slug', '.*')->name('category.show');

// User review submission
Route::post('/{post:slug}/reviews', [PostController::class, 'storeReview'])->name('post.review.store');

// SEO files
Route::get('/sitemap.xml', fn() => response()->view('sitemap.index', [], 200, ['Content-Type' => 'application/xml']));
Route::get('/robots.txt', fn() => response()->view('robots', [], 200, ['Content-Type' => 'text/plain']));
Route::get('/manifest.json', fn() => response()->view('pwa.manifest', [], 200, ['Content-Type' => 'application/manifest+json']));
Route::get('/sw.js', fn() => response()->view('pwa.sw', [], 200, ['Content-Type' => 'application/javascript']));

// Admin Panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('posts', AdminPostController::class)->except(['show']);
    Route::resource('authors', AdminAuthorController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show','create','edit']);
    Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');
    Route::get('newsletters', [SubscriberController::class, 'newsletters'])->name('newsletters.index');
    Route::post('newsletters/send', [SubscriberController::class, 'sendNewsletter'])->name('newsletters.send');
    Route::get('reviews', function() {
        $reviews = \App\Models\UserReview::with('post')->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    })->name('reviews.index');
    Route::patch('reviews/{review}/approve', function(\App\Models\UserReview $review) {
        $review->update(['approved' => true]);
        return back()->with('success','Review approved.');
    })->name('reviews.approve');
    Route::delete('reviews/{review}', function(\App\Models\UserReview $review) {
        $review->delete();
        return back()->with('success','Review deleted.');
    })->name('reviews.destroy');
    Route::delete('images/{image}', function(\App\Models\PostImage $image) {
        (new \App\Services\ImageService())->delete($image->path);
        $image->delete();
        return response()->json(['success' => true]);
    })->name('images.destroy');
});

require __DIR__.'/auth.php';

// All posts/pages (catch-all - must be LAST)
Route::get('/{slug}', [PostController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('post.show');
