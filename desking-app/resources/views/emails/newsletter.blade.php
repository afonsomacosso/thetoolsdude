<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $newsletter->subject }}</title>
<style>
  body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background:#F1F5F9; margin:0; padding:20px; }
  .wrapper { max-width:640px; margin:0 auto; }
  .header { background:linear-gradient(135deg,#0F172A,#312E81); color:white; padding:32px; border-radius:16px 16px 0 0; text-align:center; }
  .logo { font-size:24px; font-weight:800; }
  .content { background:#FFFFFF; padding:32px; }
  .article { border:1px solid #E2E8F0; border-radius:12px; margin-bottom:20px; overflow:hidden; }
  .article img { width:100%; height:160px; object-fit:cover; }
  .article-body { padding:20px; }
  .article-title { font-size:18px; font-weight:700; color:#1E293B; margin:0 0 8px; }
  .article-excerpt { font-size:14px; color:#64748B; line-height:1.6; margin:0 0 12px; }
  .btn { display:inline-block; background:#6366F1; color:#FFFFFF; padding:10px 20px; border-radius:10px; text-decoration:none; font-size:13px; font-weight:600; }
  .footer { background:#F8FAFC; padding:24px; border-radius:0 0 16px 16px; text-align:center; font-size:12px; color:#94A3B8; }
  a { color:#6366F1; }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    <div class="logo">Desking<span style="color:#818CF8">.app</span></div>
    <p style="margin:8px 0 0;color:#CBD5E1;font-size:14px;">Your weekly software digest</p>
  </div>
  <div class="content">
    <h1 style="font-size:22px;font-weight:800;color:#1E293B;margin:0 0 24px;">{{ $newsletter->subject }}</h1>
    @foreach($posts as $post)
    <div class="article">
      <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" onerror="this.style.display='none'">
      <div class="article-body">
        <div style="margin-bottom:8px;">
            @foreach($post->categories->take(1) as $cat)
            <span style="font-size:11px;font-weight:700;color:#6366F1;text-transform:uppercase;letter-spacing:0.5px;">{{ $cat->name }}</span>
            @endforeach
        </div>
        <h2 class="article-title">{{ $post->title }}</h2>
        @if($post->excerpt)
        <p class="article-excerpt">{{ $post->excerpt }}</p>
        @endif
        <a href="{{ url('/'.$post->slug) }}" class="btn">Read Full {{ ucfirst($post->type) }}</a>
      </div>
    </div>
    @endforeach
  </div>
  <div class="footer">
    <p>You're receiving this because you subscribed at desking.app</p>
    <p><a href="{{ $unsubscribeUrl }}">Unsubscribe</a> · <a href="{{ config('app.url') }}">Visit Desking App</a></p>
    <p>&copy; {{ date('Y') }} Desking App. All rights reserved.</p>
  </div>
</div>
</body>
</html>
