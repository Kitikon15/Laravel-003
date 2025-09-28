<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5;
        }

        .top-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .main-header {
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }

        .program-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .program-subtitle {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .program-details {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .stats-section {
            background: white;
            padding: 40px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: -30px;
            position: relative;
            z-index: 3;
            border-radius: 15px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            background: #f0f2f5;
            margin: 0 10px;
            transition: all 0.3s ease;
            border: 1px solid #d1d5db;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 209, 102, 0.2);
            border-color: #ffb700;
        }

        .stat-icon {
            font-size: 2.5rem;
            color: #4361ee;
            margin-bottom: 15px;
        }

        .stat-label {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .content-section {
            padding: 60px 0;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
            position: relative;
            display: flex;
            align-items: center;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #4361ee 0%, #3a0ca3 100%);
            border-radius: 2px;
        }

        .section-title i {
            margin-right: 15px;
            color: #4361ee;
        }

        .filter-tabs {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid #d1d5db;
        }

        .tab-button {
            background: transparent;
            border: 2px solid #d1d5db;
            padding: 12px 25px;
            margin: 5px;
            border-radius: 30px;
            color: #6c757d;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .tab-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            z-index: -1;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.5s ease;
        }

        .tab-button:hover {
            border-color: #ffb700;
            color: #ffb700;
        }

        .tab-button.active {
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            border-color: #4361ee;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .news-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #d1d5db;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(255, 209, 102, 0.2);
            border-color: #ffb700;
        }

        .news-image {
            height: 180px;
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .news-date {
            background: #f0f2f5;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .news-date i {
            color: #4361ee;
            margin-right: 8px;
        }

        .news-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .news-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2b2d42;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .news-description {
            color: #6c757d;
            font-size: 1rem;
            line-height: 1.7;
            flex-grow: 1;
        }

        .news-meta {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .news-category {
            background: #4361ee;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .video-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-top: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #d1d5db;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .video-card {
            background: #f0f2f5;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #d1d5db;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255, 209, 102, 0.2);
            border-color: #ffb700;
        }

        .video-thumbnail {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 2px solid #d1d5db;
        }

        .video-thumbnail::before {
            content: '\f04b';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: white;
            font-size: 2.5rem;
            background: rgba(0,0,0,0.3);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-thumbnail:hover::before {
            background: rgba(0,0,0,0.5);
            transform: scale(1.1);
        }

        .video-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .video-description {
            color: #6c757d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .video-meta i {
            color: #4361ee;
            margin-right: 5px;
        }

        .watch-btn {
            background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
        }

        .watch-btn:hover {
            background: linear-gradient(135deg, #ffd166 0%, #ffb700 100%);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(255, 209, 102, 0.4);
            color: #fff;
        }

        .watch-btn i {
            margin-right: 8px;
        }

        .search-container {
            position: relative;
        }

        .search-container input {
            padding-left: 40px;
            border-radius: 30px;
            border: 2px solid #d1d5db;
        }

        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .footer {
            background: #2c3e50;
            color: white;
            padding: 50px 0 20px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: #4361ee;
        }

        .footer-text {
            color: #bdc3c7;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .contact-info {
            color: #bdc3c7;
        }

        .contact-info p {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .contact-info i {
            margin-right: 10px;
            color: #4cc9f0;
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #bdc3c7;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .program-title {
                font-size: 2.2rem;
            }
            .main-header {
                padding: 40px 0;
            }
            .news-grid,
            .video-grid {
                grid-template-columns: 1fr;
            }
            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .stats-section {
                margin-top: -10px;
            }
        }
    </style>
</head>

<body>
    <div class="top-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</span>
                </div>
                <div class="col-md-4 text-end">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-success me-2">
                            <i class="fas fa-cog"></i> Admin
                        </a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
                        </form>
                    @else
                        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <section class="main-header">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="program-title">วิศวกรรมซอฟต์แวร์</h1>
                    <p class="program-subtitle">Software Engineering</p>
                    <p class="program-details">
                        วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์) | Bachelor of Science (Software Engineering)
                    </p>
                    <p class="program-details">
                        จำนวนหน่วยกิต: 128 | ค่าเล่าเรียน: 11,400.00 บาท/เทอม
                    </p>
                </div>
                <div class="col-lg-4 text-end">
                    <i class="fas fa-laptop fa-5x text-white"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-language"></i>
                        </div>
                        <div class="stat-label">ภาษาที่ใช้</div>
                        <div class="stat-value">ไทย/Thai</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-label">หลักสูตรปี</div>
                        <div class="stat-value">2564</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-label">จำนวนอาจารย์</div>
                        <div class="stat-value">5 คน</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="filter-tabs">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-4">
                    <div class="d-flex flex-wrap">
                        <button class="tab-button active" data-filter="all">
                            <i class="fas fa-home"></i> ทั้งหมด
                        </button>
                        <button class="tab-button" data-filter="news">
                            <i class="fas fa-newspaper"></i> ข่าวสาร
                        </button>
                        <button class="tab-button" data-filter="activity">
                            <i class="fas fa-calendar-check"></i> กิจกรรม
                        </button>
                        <button class="tab-button" data-filter="research">
                            <i class="fas fa-flask"></i> ผลงาน
                        </button>
                        <button class="tab-button" data-filter="contact">
                            <i class="fas fa-phone"></i> ติดต่อเรา
                        </button>
                    </div>
                    <div class="search-container" style="width: 300px;">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" id="searchInput" placeholder="ค้นหาข่าวสาร...">
                    </div>
                </div>
            </div>

            <div class="news-grid" id="newsGrid">
                <!-- ข่าว 1 -->
                <div class="news-card" data-category="news">
                    <div class="news-image">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="news-date">
                        <i class="fas fa-calendar"></i> 29 September 2025
                    </div>
                    <div class="news-content">
                        <h4 class="news-title">สัมมนาหัวข้อ Software Architecture Patterns</h4>
                        <p class="news-description">สัมมนาพิเศษจากผู้เชี่ยวชาญด้าน Software Architecture</p>
                        <div class="news-meta">
                            <span class="news-category">ข่าวสาร</span>
                        </div>
                    </div>
                </div>

                <!-- กิจกรรม 1 -->
                <div class="news-card" data-category="activity">
                    <div class="news-image">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="news-date">
                        <i class="fas fa-calendar"></i> 15 October 2025
                    </div>
                    <div class="news-content">
                        <h4 class="news-title">กิจกรรม Hackathon 2025</h4>
                        <p class="news-description">แข่งขันพัฒนาแอปพลิเคชันภายใน 24 ชั่วโมง</p>
                        <div class="news-meta">
                            <span class="news-category">กิจกรรม</span>
                        </div>
                    </div>
                </div>

                <!-- ผลงาน 1 -->
                <div class="news-card" data-category="research">
                    <div class="news-image">
                        <i class="fas fa-flask"></i>
                    </div>
                    <div class="news-date">
                        <i class="fas fa-calendar"></i> 5 November 2025
                    </div>
                    <div class="news-content">
                        <h4 class="news-title">ผลงานวิจัย: AI for Code Review</h4>
                        <p class="news-description">นักศึกษาได้รับทุนวิจัยจาก NSTDA</p>
                        <div class="news-meta">
                            <span class="news-category">ผลงาน</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="video-section">
        <div class="container">
            <h2 class="section-title">
                <i class="fas fa-play-circle"></i>
                วิดีโอแนะนำ
            </h2>
            
            <div class="video-grid">
                <div class="video-card">
                    <div class="video-thumbnail" data-video-url="https://youtu.be/jXyZb58_eMo">
                        <div style="background: url('https://img.youtube.com/vi/jXyZb58_eMo/maxresdefault.jpg') center/cover;"></div>
                    </div>
                    <h4 class="video-title">แนะนำสาขาวิศวกรรมซอฟต์แวร์</h4>
                    <p class="video-description">วิดีโอนำเสนอหลักสูตรและโอกาสทางการศึกษา</p>
                    <div class="video-meta">
                        <span><i class="fas fa-clock"></i> 5:30</span>
                        <span><i class="fas fa-eye"></i> 1,200 ครั้ง</span>
                    </div>
                    <button class="watch-btn" data-video-url="https://youtu.be/jXyZb58_eMo">
                        <i class="fas fa-play"></i> ดูวิดีโอ
                    </button>
                </div>

                <div class="video-card">
                    <div class="video-thumbnail" data-video-url="https://youtu.be/zdRODl64m0A?si=qwkscB5DaJMKqGLF">
                        <div style="background: url('https://img.youtube.com/vi/zdRODl64m0A/maxresdefault.jpg') center/cover;"></div>
                    </div>
                    <h4 class="video-title">กิจกรรมนักศึกษาในสาขา</h4>
                    <p class="video-description">ภาพบรรยากาศกิจกรรมของนักศึกษาในสาขา</p>
                    <div class="video-meta">
                        <span><i class="fas fa-clock"></i> 3:45</span>
                        <span><i class="fas fa-eye"></i> 850 ครั้ง</span>
                    </div>
                    <button class="watch-btn" data-video-url="https://youtu.be/zdRODl64m0A?si=qwkscB5DaJMKqGLF">
                        <i class="fas fa-play"></i> ดูวิดีโอ
                    </button>
                </div>
                
                <div class="video-card">
                    <div class="video-thumbnail" data-video-url="https://youtu.be/example3">
                        <div style="background: linear-gradient(135deg, #4cc9f0 0%, #4361ee 100%);"></div>
                    </div>
                    <h4 class="video-title">โครงการพัฒนาแอปพลิเคชัน</h4>
                    <p class="video-description">นักศึกษาสร้างแอปพลิเคชันเพื่อชุมชน</p>
                    <div class="video-meta">
                        <span><i class="fas fa-clock"></i> 4:20</span>
                        <span><i class="fas fa-eye"></i> 950 ครั้ง</span>
                    </div>
                    <button class="watch-btn" data-video-url="https://youtu.be/example3">
                        <i class="fas fa-play"></i> ดูวิดีโอ
                    </button>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <h4 class="footer-title">ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</h4>
                    <p class="footer-text">
                        ข้อมูลหลักสูตร ข่าวสาร และกิจกรรมที่เกี่ยวข้องกับหลักสูตรวิศวกรรมซอฟต์แวร์
                    </p>
                </div>
                <div>
                    <h4 class="footer-title">ติดต่อเรา</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> ภาควิชาวิศวกรรมซอฟต์แวร์ คณะวิศวกรรมศาสตร์</p>
                        <p><i class="fas fa-phone"></i> โทรศัพท์: 02-XXX-XXXX</p>
                        <p><i class="fas fa-envelope"></i> อีเมล: se@university.edu</p>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์. สงวนลิขสิทธิ์.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.tab-button');
            const newsCards = document.querySelectorAll('.news-card');
            const searchInput = document.getElementById('searchInput');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');
                    
                    newsCards.forEach(card => {
                        const cardCategory = card.getAttribute('data-category');
                        
                        if (filter === 'all' || cardCategory === filter) {
                            card.style.display = 'block';
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.transition = 'all 0.4s ease';
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                newsCards.forEach(card => {
                    const title = card.querySelector('.news-title').textContent.toLowerCase();
                    const description = card.querySelector('.news-description').textContent.toLowerCase();
                    if (title.includes(searchTerm) || description.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            const videoElements = document.querySelectorAll('.video-thumbnail, .watch-btn');
            videoElements.forEach(el => {
                el.addEventListener('click', function() {
                    const url = this.getAttribute('data-video-url');
                    if (url && url !== '#') {
                        window.open(url, '_blank');
                    }
                });
            });
        });
    </script>
</body>

</html>