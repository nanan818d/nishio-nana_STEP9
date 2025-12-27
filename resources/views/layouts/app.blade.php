<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title',config('app.name', 'CyTech EC'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CDNから読み込む例 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- フォントなど（必要なら） -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    


</head>

<body>
    <!-- ヘッダー -->
    <header class="py-3 mb-4 bg-primary-subtle">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <!-- 左：タイトル -->
                <div class="col-6 text-start">
                    <a href="{{ route('product.index') }}" class="text-decoration-none link-dark">
                        <h3 class="mb-0">{{ config('app.name', 'CyTech EC') }}</h3>
                    </a>
                </div>

                <!-- 右：ログイン情報 -->
                <div class="col-6 text-end">
                    @auth
                        <div class="d-flex justify-content-end align-items-center gap-3 flex-nowrap">
                            <a href="{{ route('product.index') }}" class="text-primary">Home</a>
                            <a href="{{ route('mypage') }}" class="text-primary">マイページ</a>
                            <span class="white-space-nowrap">ログインユーザー: {{ Auth::user()->name }}</span>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">ログアウト</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- メインコンテンツ -->
    <div class="container">
        <div class="row justify-content-center">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="col-10">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- フッター -->
    <footer class="d-flex flex-column align-items-center text-center py-3 mt-5 bg-primary-subtle">
        <div class="mb-3">
            <a href="{{ route('contact') }}" class="btn btn-primary">お問い合わせ</a>
        </div>

        <div class="mb-3">
            <a href="{{ route('product.index') }}" class="text-primary ms-3">Home</a>
            <a href="{{ route('mypage') }}" class="text-primary ms-3">マイページ</a>
        </div>

        <p class="mb-0">&copy; 2024 Company, Inc</p>
    </footer>


    <!-- Bootstrap JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
