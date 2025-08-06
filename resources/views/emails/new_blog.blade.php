<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $blog->title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f4f8;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 650px;
            background-color: #ffffff;
            margin: auto;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }
        h1 {
            color: #2c3e50;
            font-size: 28px;
        }
        p {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #555;
        }
        .blog-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 25px;
        }
        .read-more {
            display: inline-block;
            padding: 12px 24px;
            background-color: #90c8ee;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: large;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            font-size: 13px;
            color: #999;
            margin-top: 40px;
            text-align: center;
        }
        .footer hr {
            border: none;
            border-top: 1px solid #eee;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Greeting --}}
        <p class="greeting">Hey dear {{ $subscriberName ?? 'Subscriber' }},</p>

        <p>We just published a fresh blog post that we think you'll love. Have a look below and enjoy reading!</p>

        {{-- Blog Title --}}
        <h1>{{ $blog->title }}</h1>

        {{-- Blog Image --}}
        @if(!empty($blog->getImageUrl()))
            <img class="blog-image" src="{{ $blog->getImageUrl() }}" alt="{{ $blog->title }}">
        @endif

        {{-- Blog Short Description --}}
        <p>{{ $blog->short_description }}</p>

        {{-- Date --}}
        <p><strong>📅 Published on:</strong> {{ \Carbon\Carbon::parse($blog->created_at)->format('F d, Y') }}</p>

        {{-- Read More Link --}}
        <a class="read-more" href="{{ route('front.blogs.show', $blog->slug) }}" target="_blank">👉 Read Full Blog</a>

        {{-- Footer --}}
        <div class="footer">
            <hr>
            <p>You're receiving this email because you subscribed to our blog updates.<br>
            Thank you for being part of our community! 💙</p>
        </div>
    </div>
</body>
</html>
