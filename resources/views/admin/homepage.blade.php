@extends('admin.layout')

@section('title', 'จัดการหน้าแรก')
@section('page-title', 'จัดการหน้าแรก')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="admin-card p-6 mb-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-home mr-3 text-blue-600"></i>
                ข้อมูลทั่วไป
            </h3>
            <form method="POST" action="{{ route('admin.homepage.import') }}" class="inline">
                @csrf
                <button type="submit" class="admin-btn admin-btn-secondary text-sm">
                    <i class="fas fa-sync-alt mr-2"></i> นำเข้าข้อมูลจากหน้าแรก
                </button>
            </form>
        </div>
        
        <form method="POST" action="{{ route('admin.homepage.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="admin-form-label">ชื่อปริญญา (ภาษาไทย)</label>
                    <input type="text" name="general_info[degree_th]" value="{{ old('general_info.degree_th', $homepageContent->general_info['degree_th'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div>
                    <label class="admin-form-label">ชื่อปริญญา (ภาษาอังกฤษ)</label>
                    <input type="text" name="general_info[degree_en]" value="{{ old('general_info.degree_en', $homepageContent->general_info['degree_en'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div>
                    <label class="admin-form-label">รูปแบบหลักสูตร</label>
                    <input type="text" name="general_info[course_type]" value="{{ old('general_info.course_type', $homepageContent->general_info['course_type'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div>
                    <label class="admin-form-label">จำนวนหน่วยกิต</label>
                    <input type="text" name="general_info[credits]" value="{{ old('general_info.credits', $homepageContent->general_info['credits'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div>
                    <label class="admin-form-label">ภาษาที่ใช้</label>
                    <input type="text" name="general_info[language]" value="{{ old('general_info.language', $homepageContent->general_info['language'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div>
                    <label class="admin-form-label">ค่าเรียน</label>
                    <input type="text" name="general_info[tuition]" value="{{ old('general_info.tuition', $homepageContent->general_info['tuition'] ?? '') }}" class="admin-form-control">
                </div>
                
                <div class="md:col-span-2">
                    <label class="admin-form-label">เพิ่มเติม</label>
                    <input type="text" name="general_info[additional]" value="{{ old('general_info.additional', $homepageContent->general_info['additional'] ?? '') }}" class="admin-form-control">
                </div>
            </div>
            
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-briefcase mr-3 text-green-600"></i>
                อาชีพหลังสำเร็จการศึกษา
            </h3>
            
            <div class="mb-6">
                <div id="career-opportunities">
                    @if(!empty($homepageContent->career_opportunities))
                        @foreach($homepageContent->career_opportunities as $index => $career)
                        <div class="flex items-center mb-3">
                            <input type="text" name="career_opportunities[{{ $index }}]" value="{{ $career }}" class="admin-form-control flex-1 mr-2">
                            <button type="button" onclick="removeCareer(this)" class="admin-btn admin-btn-danger px-3 py-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" onclick="addCareer()" class="admin-btn admin-btn-secondary">
                    <i class="fas fa-plus mr-2"></i> เพิ่มอาชีพ
                </button>
            </div>
            
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-chalkboard-teacher mr-3 text-purple-600"></i>
                อาจารย์ประจำหลักสูตร
            </h3>
            
            <div id="regular-faculty">
                @if(!empty($homepageContent->regular_faculty))
                    @foreach($homepageContent->regular_faculty as $index => $faculty)
                    <div class="faculty-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                                <input type="text" name="regular_faculty[{{ $index }}][name]" value="{{ $faculty['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">ตำแหน่ง</label>
                                <input type="text" name="regular_faculty[{{ $index }}][position]" value="{{ $faculty['position'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="regular_faculty[{{ $index }}][image]" value="{{ $faculty['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">คำอธิบาย</label>
                                <input type="text" name="regular_faculty[{{ $index }}][description]" value="{{ $faculty['description'] ?? '' }}" class="admin-form-control">
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeFaculty(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addRegularFaculty()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มอาจารย์
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-user-tie mr-3 text-indigo-600"></i>
                อาจารย์พิเศษและนักวิจัย
            </h3>
            
            <div id="special-faculty">
                @if(!empty($homepageContent->special_faculty))
                    @foreach($homepageContent->special_faculty as $index => $faculty)
                    <div class="faculty-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                                <input type="text" name="special_faculty[{{ $index }}][name]" value="{{ $faculty['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">ตำแหน่ง</label>
                                <input type="text" name="special_faculty[{{ $index }}][position]" value="{{ $faculty['position'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="special_faculty[{{ $index }}][image]" value="{{ $faculty['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">คำอธิบาย</label>
                                <input type="text" name="special_faculty[{{ $index }}][description]" value="{{ $faculty['description'] ?? '' }}" class="admin-form-control">
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeSpecialFaculty(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addSpecialFaculty()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มอาจารย์พิเศษ
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-flask mr-3 text-yellow-600"></i>
                ห้องปฏิบัติการ
            </h3>
            
            <div id="laboratories">
                @if(!empty($homepageContent->laboratories))
                    @foreach($homepageContent->laboratories as $index => $lab)
                    <div class="lab-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อห้องปฏิบัติการ</label>
                                <input type="text" name="laboratories[{{ $index }}][name]" value="{{ $lab['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="laboratories[{{ $index }}][image]" value="{{ $lab['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div class="md:col-span-2">
                                <label class="admin-form-label">คำอธิบาย</label>
                                <textarea name="laboratories[{{ $index }}][description]" class="admin-form-control">{{ $lab['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeLab(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addLab()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มห้องปฏิบัติการ
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-video mr-3 text-red-600"></i>
                วิดีโอแนะนำสาขา
            </h3>
            
            <div id="videos">
                @if(!empty($homepageContent->video_urls))
                    @foreach($homepageContent->video_urls as $index => $video)
                    <div class="flex items-center mb-3">
                        <input type="text" name="video_urls[{{ $index }}]" value="{{ $video }}" class="admin-form-control flex-1 mr-2" placeholder="https://www.youtube.com/embed/VIDEO_ID">
                        <button type="button" onclick="removeVideo(this)" class="admin-btn admin-btn-danger px-3 py-2">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addVideo()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มวิดีโอ
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-star mr-3 text-orange-600"></i>
                กิจกรรมเด่น
            </h3>
            
            <div id="activities">
                @if(!empty($homepageContent->activities))
                    @foreach($homepageContent->activities as $index => $activity)
                    <div class="activity-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อกิจกรรม</label>
                                <input type="text" name="activities[{{ $index }}][name]" value="{{ $activity['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="activities[{{ $index }}][image]" value="{{ $activity['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div class="md:col-span-2">
                                <label class="admin-form-label">คำอธิบาย</label>
                                <textarea name="activities[{{ $index }}][description]" class="admin-form-control">{{ $activity['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeActivity(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addActivity()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มกิจกรรม
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-trophy mr-3 text-teal-600"></i>
                ผลงานนักศึกษา
            </h3>
            
            <div id="student-works">
                @if(!empty($homepageContent->student_works))
                    @foreach($homepageContent->student_works as $index => $work)
                    <div class="work-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อผลงาน</label>
                                <input type="text" name="student_works[{{ $index }}][name]" value="{{ $work['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="student_works[{{ $index }}][image]" value="{{ $work['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div class="md:col-span-2">
                                <label class="admin-form-label">คำอธิบาย</label>
                                <textarea name="student_works[{{ $index }}][description]" class="admin-form-control">{{ $work['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeWork(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addWork()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มผลงาน
            </button>
            
            <h3 class="text-xl font-bold text-gray-800 my-6 flex items-center">
                <i class="fas fa-users mr-3 text-pink-600"></i>
                ศิษย์เก่า
            </h3>
            
            <div id="alumni">
                @if(!empty($homepageContent->alumni))
                    @foreach($homepageContent->alumni as $index => $alumnus)
                    <div class="alumni-item border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                                <input type="text" name="alumni[{{ $index }}][name]" value="{{ $alumnus['name'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div>
                                <label class="admin-form-label">URL รูปภาพ</label>
                                <input type="text" name="alumni[{{ $index }}][image]" value="{{ $alumnus['image'] ?? '' }}" class="admin-form-control">
                            </div>
                            <div class="md:col-span-2">
                                <label class="admin-form-label">คำอธิบาย</label>
                                <textarea name="alumni[{{ $index }}][description]" class="admin-form-control">{{ $alumnus['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" onclick="removeAlumni(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                                <i class="fas fa-trash mr-1"></i> ลบ
                            </button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            
            <button type="button" onclick="addAlumni()" class="admin-btn admin-btn-secondary">
                <i class="fas fa-plus mr-2"></i> เพิ่มศิษย์เก่า
            </button>
            
            <div class="flex justify-end space-x-4 mt-6">
                <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> กลับ
                </a>
                <button type="submit" class="admin-btn admin-btn-primary">
                    <i class="fas fa-save mr-2"></i> บันทึก
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Initialize counters with safe default values
let careerIndex = 0;
let regularFacultyIndex = 0;
let specialFacultyIndex = 0;
let labIndex = 0;
let activityIndex = 0;
let workIndex = 0;
let alumniIndex = 0;
let videoIndex = 0;

// Set initial values after page load
document.addEventListener('DOMContentLoaded', function() {
    // Count existing items and set the indices accordingly
    const careerItems = document.querySelectorAll('#career-opportunities .flex.items-center');
    careerIndex = careerItems.length > 0 ? Math.max(careerIndex, careerItems.length) : careerIndex;
    
    const facultyItems = document.querySelectorAll('#regular-faculty .faculty-item');
    regularFacultyIndex = facultyItems.length > 0 ? Math.max(regularFacultyIndex, facultyItems.length) : regularFacultyIndex;
    
    const specialFacultyItems = document.querySelectorAll('#special-faculty .faculty-item');
    specialFacultyIndex = specialFacultyItems.length > 0 ? Math.max(specialFacultyIndex, specialFacultyItems.length) : specialFacultyIndex;
    
    const labItems = document.querySelectorAll('#laboratories .lab-item');
    labIndex = labItems.length > 0 ? Math.max(labIndex, labItems.length) : labIndex;
    
    const activityItems = document.querySelectorAll('#activities .activity-item');
    activityIndex = activityItems.length > 0 ? Math.max(activityIndex, activityItems.length) : activityIndex;
    
    const workItems = document.querySelectorAll('#student-works .work-item');
    workIndex = workItems.length > 0 ? Math.max(workIndex, workItems.length) : workIndex;
    
    const alumniItems = document.querySelectorAll('#alumni .alumni-item');
    alumniIndex = alumniItems.length > 0 ? Math.max(alumniIndex, alumniItems.length) : alumniIndex;
    
    const videoItems = document.querySelectorAll('#videos .flex.items-center');
    videoIndex = videoItems.length > 0 ? Math.max(videoIndex, videoItems.length) : videoIndex;
});

function addCareer() {
    const container = document.getElementById('career-opportunities');
    const div = document.createElement('div');
    div.className = 'flex items-center mb-3';
    div.innerHTML = `
        <input type="text" name="career_opportunities[${careerIndex}]" placeholder="กรอกอาชีพ" class="admin-form-control flex-1 mr-2">
        <button type="button" onclick="removeCareer(this)" class="admin-btn admin-btn-danger px-3 py-2">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
    careerIndex++;
}

function removeCareer(button) {
    button.parentElement.remove();
    // Re-index the remaining items
    reindexCareers();
}

function reindexCareers() {
    const careerItems = document.querySelectorAll('#career-opportunities .flex.items-center');
    careerItems.forEach((item, index) => {
        const input = item.querySelector('input');
        if (input) {
            input.name = `career_opportunities[${index}]`;
        }
    });
    careerIndex = careerItems.length;
}

function addRegularFaculty() {
    const container = document.getElementById('regular-faculty');
    const div = document.createElement('div');
    div.className = 'faculty-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="regular_faculty[${regularFacultyIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">ตำแหน่ง</label>
                <input type="text" name="regular_faculty[${regularFacultyIndex}][position]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="regular_faculty[${regularFacultyIndex}][image]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">คำอธิบาย</label>
                <input type="text" name="regular_faculty[${regularFacultyIndex}][description]" class="admin-form-control">
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeFaculty(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    regularFacultyIndex++;
}

function removeFaculty(button) {
    button.closest('.faculty-item').remove();
    // Re-index the remaining items
    reindexRegularFaculty();
}

function reindexRegularFaculty() {
    const facultyItems = document.querySelectorAll('#regular-faculty .faculty-item');
    facultyItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.name.includes('regular_faculty')) {
                input.name = input.name.replace(/regular_faculty\[\d+\]/, `regular_faculty[${index}]`);
            }
        });
    });
    regularFacultyIndex = facultyItems.length;
}

function addSpecialFaculty() {
    const container = document.getElementById('special-faculty');
    const div = document.createElement('div');
    div.className = 'faculty-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="special_faculty[${specialFacultyIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">ตำแหน่ง</label>
                <input type="text" name="special_faculty[${specialFacultyIndex}][position]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="special_faculty[${specialFacultyIndex}][image]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">คำอธิบาย</label>
                <input type="text" name="special_faculty[${specialFacultyIndex}][description]" class="admin-form-control">
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeSpecialFaculty(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    specialFacultyIndex++;
}

function removeSpecialFaculty(button) {
    button.closest('.faculty-item').remove();
    // Re-index the remaining items
    reindexSpecialFaculty();
}

function reindexSpecialFaculty() {
    const facultyItems = document.querySelectorAll('#special-faculty .faculty-item');
    facultyItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input');
        inputs.forEach(input => {
            if (input.name.includes('special_faculty')) {
                input.name = input.name.replace(/special_faculty\[\d+\]/, `special_faculty[${index}]`);
            }
        });
    });
    specialFacultyIndex = facultyItems.length;
}

function addLab() {
    const container = document.getElementById('laboratories');
    const div = document.createElement('div');
    div.className = 'lab-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อห้องปฏิบัติการ</label>
                <input type="text" name="laboratories[${labIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="laboratories[${labIndex}][image]" class="admin-form-control">
            </div>
            <div class="md:col-span-2">
                <label class="admin-form-label">คำอธิบาย</label>
                <textarea name="laboratories[${labIndex}][description]" class="admin-form-control"></textarea>
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeLab(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    labIndex++;
}

function removeLab(button) {
    button.closest('.lab-item').remove();
    // Re-index the remaining items
    reindexLabs();
}

function reindexLabs() {
    const labItems = document.querySelectorAll('#laboratories .lab-item');
    labItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('laboratories')) {
                input.name = input.name.replace(/laboratories\[\d+\]/, `laboratories[${index}]`);
            }
        });
    });
    labIndex = labItems.length;
}

function addActivity() {
    const container = document.getElementById('activities');
    const div = document.createElement('div');
    div.className = 'activity-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อกิจกรรม</label>
                <input type="text" name="activities[${activityIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="activities[${activityIndex}][image]" class="admin-form-control">
            </div>
            <div class="md:col-span-2">
                <label class="admin-form-label">คำอธิบาย</label>
                <textarea name="activities[${activityIndex}][description]" class="admin-form-control"></textarea>
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeActivity(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    activityIndex++;
}

function removeActivity(button) {
    button.closest('.activity-item').remove();
    // Re-index the remaining items
    reindexActivities();
}

function reindexActivities() {
    const activityItems = document.querySelectorAll('#activities .activity-item');
    activityItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('activities')) {
                input.name = input.name.replace(/activities\[\d+\]/, `activities[${index}]`);
            }
        });
    });
    activityIndex = activityItems.length;
}

function addWork() {
    const container = document.getElementById('student-works');
    const div = document.createElement('div');
    div.className = 'work-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อผลงาน</label>
                <input type="text" name="student_works[${workIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="student_works[${workIndex}][image]" class="admin-form-control">
            </div>
            <div class="md:col-span-2">
                <label class="admin-form-label">คำอธิบาย</label>
                <textarea name="student_works[${workIndex}][description]" class="admin-form-control"></textarea>
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeWork(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    workIndex++;
}

function removeWork(button) {
    button.closest('.work-item').remove();
    // Re-index the remaining items
    reindexWorks();
}

function reindexWorks() {
    const workItems = document.querySelectorAll('#student-works .work-item');
    workItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('student_works')) {
                input.name = input.name.replace(/student_works\[\d+\]/, `student_works[${index}]`);
            }
        });
    });
    workIndex = workItems.length;
}

function addAlumni() {
    const container = document.getElementById('alumni');
    const div = document.createElement('div');
    div.className = 'alumni-item border border-gray-200 rounded-lg p-4 mb-4';
    div.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="admin-form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="alumni[${alumniIndex}][name]" class="admin-form-control">
            </div>
            <div>
                <label class="admin-form-label">URL รูปภาพ</label>
                <input type="text" name="alumni[${alumniIndex}][image]" class="admin-form-control">
            </div>
            <div class="md:col-span-2">
                <label class="admin-form-label">คำอธิบาย</label>
                <textarea name="alumni[${alumniIndex}][description]" class="admin-form-control"></textarea>
            </div>
        </div>
        <div class="mt-2">
            <button type="button" onclick="removeAlumni(this)" class="admin-btn admin-btn-danger px-3 py-1 text-sm">
                <i class="fas fa-trash mr-1"></i> ลบ
            </button>
        </div>
    `;
    container.appendChild(div);
    alumniIndex++;
}

function removeAlumni(button) {
    button.closest('.alumni-item').remove();
    // Re-index the remaining items
    reindexAlumni();
}

function reindexAlumni() {
    const alumniItems = document.querySelectorAll('#alumni .alumni-item');
    alumniItems.forEach((item, index) => {
        const inputs = item.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('alumni')) {
                input.name = input.name.replace(/alumni\[\d+\]/, `alumni[${index}]`);
            }
        });
    });
    alumniIndex = alumniItems.length;
}

function addVideo() {
    const container = document.getElementById('videos');
    const div = document.createElement('div');
    div.className = 'flex items-center mb-3';
    div.innerHTML = `
        <input type="text" name="video_urls[${videoIndex}]" placeholder="https://www.youtube.com/embed/VIDEO_ID" class="admin-form-control flex-1 mr-2">
        <button type="button" onclick="removeVideo(this)" class="admin-btn admin-btn-danger px-3 py-2">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(div);
    videoIndex++;
}

function removeVideo(button) {
    button.parentElement.remove();
    // Re-index the remaining items
    reindexVideos();
}

function reindexVideos() {
    const videoItems = document.querySelectorAll('#videos .flex.items-center');
    videoItems.forEach((item, index) => {
        const input = item.querySelector('input');
        if (input) {
            input.name = `video_urls[${index}]`;
        }
    });
    videoIndex = videoItems.length;
}
</script>
@endsection