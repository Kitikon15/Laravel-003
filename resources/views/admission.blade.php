<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission - NPRU</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .text-outline {
            color: white;
            text-shadow:
                -1px -1px 0 #808080,
                1px -1px 0 #808080,
                -1px 1px 0 #808080,
                1px 1px 0 #808080;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-teal-400 to-teal-500">
    <header class="bg-cover bg-center shadow-sm" style="background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20231019/pngtree-vibrant-corrugated-paper-texture-in-shades-of-red-and-yellow-image_13690479.png');">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="https://www.npru.ac.th/2019/img/Npru-logo.png"
                    alt="NPRU Logo" class="h-20 w-auto">
                <div>
                    <h1 class="text-2xl font-bold text-black-900">มหาวิทยาลัยราชภัฏนครปฐม</h1>
                    <p class="text-2xl font-bold text-outline">Nakhon Pathom Rajabhat University</p>
                </div>
            </div>
            <div class="text-4xl font-bold text-black-600">Admission</div>
        </div>
    </header>
    <div class="flex">
        <aside class="w-64 bg-gray-700 min-h-screen">
            <div class="p-4">
                <h2 class="text-white font-bold mb-4">เมนูหลัก</h2>
                @if(Session::has('applicant_logged_in'))
                    <div class="bg-green-600 text-white p-3 rounded mb-4">
                        <p class="text-sm">ยินดีต้อนรับ</p>
                        <p class="font-semibold">{{ Session::get('applicant_name', 'ผู้ใช้') }}</p>
                    </div>
                @endif
                <nav class="space-y-2">
                    @if(Session::has('applicant_logged_in'))
                        <form action="{{ route('logout') }}" method="POST" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left text-white hover:bg-gray-600 px-3 py-2 rounded">ออกจากระบบ</button>
                        </form>
                    @else
                    @endif
                    <a href="{{ route('admin.login') }}" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">ระบบจัดการ (Admin)</a>
                    <a href="#" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">สาขาและจำนวนที่รับสมัคร</a>
                    <a href="#" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">ตอบคำถาม</a>
                    <a href="#" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">รายงานการสมัคร</a>
                    <a href="#" class="block text-white hover:bg-gray-600 px-3 py-2 rounded">ขั้นตอนการสมัคร</a>
                </nav>
            </div>
        </aside>

        <main class="flex-1 p-6">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">ข่าวประชาสัมพันธ์</h2>

                <div class="space-y-8">
                    @forelse($posts ?? [] as $index => $post)
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition-shadow duration-300">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center">
                                    <span class="bg-blue-100 text-blue-800 rounded-full w-8 h-8 flex items-center justify-center mr-3">{{ $index + 1 }}</span>
                                    {{ $post->title }}
                                </h3>
                                @if($index === 0)
                                    <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full mb-3">
                                        ด่วนที่สุด
                                    </span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ $post->created_at->format('j M Y') }}
                            </div>
                        </div>
                        <div class="mt-4 text-gray-700">
                            <p class="whitespace-pre-line">{{ $post->content }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                            <div class="text-sm text-gray-600 flex items-center">
                                <i class="fas fa-user mr-2 text-blue-500"></i>
                                ผู้ดูแลระบบ
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="text-blue-600 hover:text-blue-800 text-sm flex items-center">
                                    <i class="fas fa-edit mr-1"></i> แก้ไข
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 bg-gray-50 rounded-lg">
                        <i class="fas fa-newspaper text-5xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">ไม่มีข่าวประชาสัมพันธ์</h3>
                        <p class="text-gray-500 mb-4">ยังไม่มีข่าวหรือประกาศใหม่ในขณะนี้</p>
                        @if(session('admin_logged_in'))
                        <a href="{{ route('admin.posts.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            <i class="fas fa-plus mr-2"></i> เพิ่มข่าวใหม่
                        </a>
                        @endif
                    </div>
                    @endforelse
                </div>
                <div class="mt-8 text-center">
                    <a href="{{ url('/') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg inline-block transition-colors">
                        ← กลับหน้าหลัก
                    </a>
                </div>
            </div>
        </main>
    </div>

</body>

</html>