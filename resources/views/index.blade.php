<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
        }

        .top-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .hero-section {
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            padding: 80px 0;
            position: relative;
        }

        .hero-section::before {
            /* show a computer icon inside a rounded badge */
            content: '💻';
            position: absolute;
            top: 24px;
            right: 24px;
            width: 96px;
            height: 96px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: rgba(255,255,255,0.95);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.2);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .hero-description {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .btn-guide {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-guide:hover {
            background: linear-gradient(135deg, #ffd166 0%, #ffb700 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .content-section {
            padding: 60px 0;
            background-color: #f0f2f5;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #4cc9f0 0%, #4361ee 100%);
            border-radius: 2px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
            height: 100%;
            border: 1px solid #d1d5db;
        }

        .info-card:hover {
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.2);
            border-color: #ffb700;
        }

        .info-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }

        .info-item {
            margin-bottom: 1rem;
            font-size: 1rem;
            line-height: 1.6;
        }

        .info-label {
            font-weight: 600;
            color: #2c3e50;
        }

        .info-value {
            color: #4361ee;
        }

        /* News Cards */
        .news-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
            height: 100%;
            border: 1px solid #d1d5db;
            border-left: 4px solid #4cc9f0;
            transition: all 0.3s ease;
        }

        .news-card:hover {
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.2);
            border-left-color: #ffb700;
            transform: translateY(-5px);
        }

        .news-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .news-year {
            font-size: 0.9rem;
            color: #4361ee;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .news-description {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* Achievement Cards */
        .achievement-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.1);
            height: 100%;
            border: 1px solid #d1d5db;
            border-left: 4px solid #4361ee;
            transition: all 0.3s ease;
        }

        .achievement-card:hover {
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.2);
            border-left-color: #ffb700;
            transform: translateY(-5px);
        }

        .achievement-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        .achievement-description {
            font-size: 0.95rem;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .achievement-meta {
            font-size: 0.9rem;
            color: #4361ee;
            font-weight: 500;
            margin-bottom: 0;
        }

        /* Faculty Section Styles */
        .faculty-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        
        .faculty-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
            border: 1px solid #d1d5db;
            transition: all 0.3s ease;
        }
        
        .faculty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.2);
            border-color: #ffb700;
        }
        
        .faculty-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }
        
        .faculty-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .faculty-title {
            font-size: 0.95rem;
            color: #4361ee;
            margin-bottom: 5px;
        }
        
        .faculty-department {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .faculty-email {
            font-size: 0.85rem;
            color: #4361ee;
        }

        @media (max-width: 768px) {
            .faculty-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="top-header">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <span>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</span>
                </div>
                <div class="col-md-4 text-end">
                    @auth
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.dashboard') }}" class="auth-btn" style="background:linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                                @csrf
                                <button class="auth-btn secondary" type="submit">Logout</button>
                            </form>
                        </div>
                    @else
                        <a class="auth-btn" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title">{{ $program->program_name_th ?? 'ยังไม่ได้ตั้งค่าหลักสูตร' }}</h1>
                    <h2 class="hero-subtitle">{{ $program->program_name_en ?? '' }}</h2>
                    <p class="hero-description">
                        หลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์
                    </p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        <a href="{{ route('curriculum') }}" class="btn btn-guide">คู่มือหลักสูตร</a>
                        <a href="{{ route('academic') }}" class="btn btn-guide">หน้าวิชาการ</a>
                        <a href="{{ route('showcase') }}" class="btn btn-guide">อาจารย์และผลงาน</a>
                        @auth
                            <a href="{{ route('program.edit') }}" class="btn btn-guide">แก้ไขหลักสูตร</a>
                        @endauth
                    </div>
                    @if(isset($updatedAt))
                        <div style="margin-top:12px;color:rgba(255,255,255,0.9)">อัปเดตล่าสุด: {{ $updatedAt->format('Y-m-d H:i') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <h2 class="section-title">ภาพรวมหลักสูตร</h2>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="info-card">
                        <h3 class="info-title">ข้อมูลหลักสูตร</h3>

                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (ไทย):</span>
                            <span class="info-value">{{ $program->degree_th ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (อังกฤษ):</span>
                            <span class="info-value">{{ $program->degree_en ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">จำนวนหน่วยกิตที่ต้องเรียน:</span>
                            <span class="info-value">{{ $program->credits_required ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="info-card">
                        <h3 class="info-title">รายละเอียดการศึกษา</h3>

                        <div class="info-item">
                            <span class="info-label">ภาษาที่ใช้ในการสอน:</span>
                            <span class="info-value">{{ $program->language_th ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">ค่าลงทะเบียนต่อปี:</span>
                            <span class="info-value">{{ ($program && $program->tuition_fee) ? number_format($program->tuition_fee) . ' บาท' : '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">หลักสูตรปี:</span>
                            <span class="info-value">{{ $program->curriculum_year ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Faculty Section -->
            <div class="mt-5">
                 <h2 class="section-title">อาจารย์ผู้สอน</h2>
            <div class="faculty-grid">
                @forelse($faculties as $faculty)
                <div class="faculty-card">
                    <h4 class="faculty-name">{{ $faculty->name_th }}</h4>
                    <p class="faculty-title">{{ $faculty->title_th }}</p>
                    @if($faculty->email)
                        <p class="faculty-email">{{ $faculty->email }}</p>
                    @endif
                </div>
                @empty
                <div class="faculty-card">
                    <h4 class="faculty-name">ผศ.ดร.อุษณีย์ ภักดีตระกูลวงศ์</h4>
                <p class="faculty-title">ประธานคณะ สาขาวิชา</p>
                </div>

                <div class="faculty-card">
                    <h4 class="faculty-name">ผศ.ดร. วรเชษฐ์ อุทธา</h4>
                    <p class="faculty-title">รองประธานคณะ (ประธานสาขา)</p>
                </div>

                <div class="faculty-card">
                    <h4 class="faculty-name">ผศ.สมเกียรติ ช่อเหมือน</h4>
                    <p class="faculty-title">รองประธานฯ ฝ่ายนโยบายและแผน</p>
                </div>

                <div class="faculty-card">
                    <h4 class="faculty-name">ผศ.นฤพล สุวรรณวิจิตร</h4>
                    <p class="faculty-title">รองประธานฯ ฝ่ายประกันคุณภาพฯ</p>
                </div>

                <div class="faculty-card">
                    <h4 class="faculty-name">อาจารย์ ดร.สุพิฌาย์ จันทร์เรือง</h4>
                    <p class="faculty-title">รองประธานคณะ ฝ่ายกิจการนักศึกษา</p>
                </div>
                @endforelse
            </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>