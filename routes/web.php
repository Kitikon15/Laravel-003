<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    $homepageContent = App\Models\HomepageContent::first();
    if (!$homepageContent) {
        $homepageContent = new App\Models\HomepageContent([
            'general_info' => [
                'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์) วท.บ.',
                'degree_en' => 'Bachelor of Science (Software Engineering) B.Sc.',
                'course_type' => 'ระดับปริญญาตรี หลักสูตร 4 ปี',
                'credits' => 'ไม่น้อยกว่า 128 หน่วยกิต',
                'language' => 'ไทย/Thai/泰สุ (Tàiyǔ)',
                'tuition' => '11,400 บาท/เทอม',
                'additional' => 'หลักสูตรปรับปรุง พ.ศ.2564'
            ],
            'career_opportunities' => [
                'เจ้าหน้าที่ตรวจสอบคุณภาพซอฟต์แวร์',
                'โปรแกรมเมอร์',
                'วิศวกรซอฟต์แวร์',
                'นักทดสอบระบบ'
            ],
            'regular_faculty' => [
                [
                    'name' => 'ผศ.ดร.อุษณีย์ ภักดีศระกุลวงศ์',
                    'position' => 'ประธาน สาขาวิชา',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1706694016_43d4f45dca2d4f9011a4.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ผศ.ดร. วรเชษฐ์ อุทิassa',
                    'position' => 'รองประธานสาขา (ประธานสาขา)',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1706693986_c5a3e8541b6f087048fa.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ผศ.สมเกียรติ ซ่อนเหลื่อม',
                    'position' => 'รองประธานฯ ฝ่ายนโยบายและแผน',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1706694064_e094c4d933ac0ed7cd03.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ผศ.นฤพล สุวรรณวิจิตร',
                    'position' => 'รองประธานฯ ฝ่ายประกันคุณภาพฯ',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1716485261_38d6e57b8d63fe377d25.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'อาจารย์ ดร.สุพิลาภ์ จันทร์เรือง',
                    'position' => 'รองประธานฯ ฝ่ายกิจการนักศึกษา',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1706694139_d6a2ba899f7470f5fd45.png',
                    'description' => ''
                ]
            ],
            'special_faculty' => [
                [
                    'name' => 'อาจารย์สมหมาย กรังพานิช',
                    'position' => 'กรรมการผู้จัดการ บริษัท ที เอ็น ที โซลูชั่น จำกัด',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/lecturer/1706697016_17296e0d4cca0c92558f.jpg',
                    'description' => ''
                ]
            ],
            'laboratories' => [
                [
                    'name' => 'อาคารปฏิบัติการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏนครปฐม',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/laboratory/1706695830_4cfc50904539177efe52.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ห้องปฏิบัติการคอมพิวเตอร์ C408',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/laboratory/1706696144_9c9da38b4de6b2f98859.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ห้องปฏิบัติการคอมพิวเตอร์ C409',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/laboratory/1706696156_5feb9ba120f4489dd75b.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'อาคารปฏิบัติการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏนครปฐม',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/laboratory/1706696068_17458c1c1b0af86cf5b1.jpg',
                    'description' => ''
                ]
            ],
            'video_urls' => ['https://www.youtube.com/embed/jXyZb58_eMo'],
            'activities' => [
                [
                    'name' => 'พักผ่อนหย่อนใจ',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1717372516_c7f4c286dd3fea87e017.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ทานไอติมคลายร้อน',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1717372783_1bebfdb263427d406bf4.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'ตรวจประกันคุณภาพการศึกษาภายใน ระดับหลักสูตร 2566',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1718085446_fe7aac7f8c0b2b2a7dcb.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'เตรียมความพร้อม 2567',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1718085289_aad2e4743b4d5a1323d8.jpg',
                    'description' => ''
                ]
            ],
            'student_works' => [
                [
                    'name' => 'เอกชัย และศักดิ์กริน 2565',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/working/1706703910_f7b7ef037305b57dec1a.png',
                    'description' => ''
                ],
                [
                    'name' => 'งานประชุมวิชาการระดับชาติ ครั้งที่ 15 มหาวิยทาลัยราชภัฏนครปฐม',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/working/1706695980_b1a0de835162fffb433f.jpg',
                    'description' => ''
                ],
                [
                    'name' => 'นับเนยและกฤษณะ 2566',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/working/1706703942_7bb521a333709de8a562.png',
                    'description' => ''
                ],
                [
                    'name' => 'ดาวปี 2563',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/working/1706703920_10cfa7f0e24d4277853b.png',
                    'description' => ''
                ]
            ],
            'alumni' => [
                [
                    'name' => 'วิทยากรโครงการเสริมสร้างสมรรถนะนักเรียนที่มีศักยภาพปฏิบัติดี',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1718085646_22810071087faddb8e90.png',
                    'description' => ''
                ],
                [
                    'name' => 'ศิษย์เก่าเข้าร่วมโครงการปฐมนิเทศ',
                    'image' => 'https://sc.npru.ac.th/sc_major/assets/images/activity/1706696727_979a1db33b2534678fe5.jpg',
                    'description' => ''
                ]
            ],
        ]);
    }
    return view('index', compact('homepageContent'));
})->name('home');

Route::get('/admission', function () {
    $posts = App\Models\Post::latest()->get();
    return view('admission', compact('posts'));
})->name('admission');

Route::get('/system', [AuthController::class, 'showSystem'])->name('system');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin login routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

// Demo route to show test credentials
Route::get('/test-credentials', [AuthController::class, 'createTestCredentials'])->name('test.credentials');

Route::get('/forgot', function () {
    return view('forgot');
})->name('forgot');

Route::get('/web', function () {
    return view('web');
})->name('web');

// Route สำหรับการส่งข้อมูลจากฟอร์ม
Route::post('/register-applicant', [ApplicantController::class, 'store'])->name('register.applicant');

Route::get('/registration/success', function () {
    return view('registration_success');
})->name('registration.success');

// Admin routes (protected by middleware in a real application)
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/applicant/create', [AdminController::class, 'create'])->name('admin.applicant.create');
Route::post('/admin/applicant', [AdminController::class, 'store'])->name('admin.applicant.store');
Route::get('/admin/applicant/{id}/edit', [AdminController::class, 'edit'])->name('admin.applicant.edit');
Route::put('/admin/applicant/{id}', [AdminController::class, 'update'])->name('admin.applicant.update');
Route::get('/admin/applicant/{id}', [AdminController::class, 'show'])->name('admin.applicant.show');
Route::post('/admin/applicant/{id}/update-image', [AdminController::class, 'updateImage'])->name('admin.applicant.update.image');
Route::delete('/admin/applicant/{id}', [AdminController::class, 'destroy'])->name('admin.applicant.destroy');
Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');

// Homepage content management
Route::get('/admin/homepage', [AdminController::class, 'homepage'])->name('admin.homepage');
Route::put('/admin/homepage', [AdminController::class, 'updateHomepage'])->name('admin.homepage.update');
Route::post('/admin/homepage/import', [AdminController::class, 'importHomepageData'])->name('admin.homepage.import');

// News/Announcements management
Route::get('/admin/posts', [AdminController::class, 'posts'])->name('admin.posts');
Route::get('/admin/posts/create', [AdminController::class, 'createPost'])->name('admin.posts.create');
Route::post('/admin/posts', [AdminController::class, 'storePost'])->name('admin.posts.store');
Route::get('/admin/posts/{id}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
Route::put('/admin/posts/{id}', [AdminController::class, 'updatePost'])->name('admin.posts.update');
Route::delete('/admin/posts/{id}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');