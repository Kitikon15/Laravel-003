<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Video;
use App\Models\Achievement;
use App\Models\Faculty;
use App\Models\Program;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'news_count' => News::count(),
            'videos_count' => Video::count(),
            'achievements_count' => Achievement::count(),
            'faculty_count' => Faculty::count(),
            'recent_news' => News::recent()->take(5)->get(),
            'recent_videos' => Video::recent()->take(5)->get(),
        ];
        
        return view('admin.new_dashboard', compact('stats'));
    }

    // News Methods
    public function newsIndex()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.news.index', compact('news'));
    }
    
    public function newsCreate()
    {
        return view('admin.news.create');
    }
    
    public function newsStore(Request $request)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_th' => 'required|string',
            'content_en' => 'nullable|string',
            'publish_date' => 'required|date',
            'category' => 'nullable|string|max:50',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_home' => 'nullable|boolean',
            'cover_image' => 'nullable|url',
        ]);
        
        News::create([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'content_th' => $request->content_th,
            'content_en' => $request->content_en,
            'publish_date' => $request->publish_date,
            'category' => $request->category,
            'is_published' => $request->is_published ?? false,
            'is_featured' => $request->is_featured ?? false,
            'is_home' => $request->is_home ?? false,
            'cover_image' => $request->cover_image,
        ]);
        
        return redirect()->route('admin.news.index')->with('success', 'เพิ่มข่าวสารเรียบร้อยแล้ว');
    }
    
    public function newsEdit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }
    
    public function newsUpdate(Request $request, News $news)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_th' => 'required|string',
            'content_en' => 'nullable|string',
            'publish_date' => 'required|date',
            'category' => 'nullable|string|max:50',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_home' => 'nullable|boolean',
            'cover_image' => 'nullable|url',
        ]);
        
        $news->update([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'content_th' => $request->content_th,
            'content_en' => $request->content_en,
            'publish_date' => $request->publish_date,
            'category' => $request->category,
            'is_published' => $request->is_published ?? false,
            'is_featured' => $request->is_featured ?? false,
            'is_home' => $request->is_home ?? false,
            'cover_image' => $request->cover_image,
        ]);
        
        return redirect()->route('admin.news.index')->with('success', 'อัปเดตข่าวสารเรียบร้อยแล้ว');
    }
    
    public function newsDestroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'ลบข่าวสารเรียบร้อยแล้ว');
    }

    // Videos Methods
    public function videosIndex()
    {
        $videos = Video::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.videos.index', compact('videos'));
    }
    
    public function videosCreate()
    {
        return view('admin.videos.create');
    }
    
    public function videosStore(Request $request)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url' => 'required|url',
            'publish_date' => 'required|date',
            'duration' => 'nullable|string|max:20',
            'is_published' => 'nullable|boolean',
            'thumbnail_url' => 'nullable|url',
            'view_count' => 'nullable|integer|min:0',
        ]);
        
        Video::create([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'description_th' => $request->description_th,
            'description_en' => $request->description_en,
            'video_url' => $request->video_url,
            'publish_date' => $request->publish_date,
            'duration' => $request->duration,
            'is_published' => $request->is_published ?? false,
            'thumbnail_url' => $request->thumbnail_url,
            'view_count' => $request->view_count ?? 0,
        ]);
        
        return redirect()->route('admin.videos.index')->with('success', 'เพิ่มวิดีโอเรียบร้อยแล้ว');
    }
    
    public function videosEdit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }
    
    public function videosUpdate(Request $request, Video $video)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url' => 'required|url',
            'publish_date' => 'required|date',
            'duration' => 'nullable|string|max:20',
            'is_published' => 'nullable|boolean',
            'thumbnail_url' => 'nullable|url',
            'view_count' => 'nullable|integer|min:0',
        ]);
        
        $video->update([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'description_th' => $request->description_th,
            'description_en' => $request->description_en,
            'video_url' => $request->video_url,
            'publish_date' => $request->publish_date,
            'duration' => $request->duration,
            'is_published' => $request->is_published ?? false,
            'thumbnail_url' => $request->thumbnail_url,
            'view_count' => $request->view_count ?? 0,
        ]);
        
        return redirect()->route('admin.videos.index')->with('success', 'อัปเดตวิดีโอเรียบร้อยแล้ว');
    }
    
    public function videosDestroy(Video $video)
    {
        $video->delete();
        return redirect()->route('admin.videos.index')->with('success', 'ลบวิดีโอเรียบร้อยแล้ว');
    }

    // Achievements Methods
    public function achievementsIndex()
    {
        $achievements = Achievement::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.achievements.index', compact('achievements'));
    }
    
    public function achievementsCreate()
    {
        return view('admin.achievements.create');
    }
    
    public function achievementsStore(Request $request)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'achievement_date' => 'nullable|date',
            'category' => 'required|string|max:50',
            'student_name' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
            'image_url' => 'nullable|url',
        ]);
        
        Achievement::create([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'description_th' => $request->description_th,
            'description_en' => $request->description_en,
            'achievement_date' => $request->achievement_date,
            'category' => $request->category,
            'student_name' => $request->student_name,
            'is_published' => $request->is_published ?? false,
            'image_url' => $request->image_url,
        ]);
        
        return redirect()->route('admin.achievements.index')->with('success', 'เพิ่มผลงานนักศึกษาเรียบร้อยแล้ว');
    }
    
    public function achievementsEdit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }
    
    public function achievementsUpdate(Request $request, Achievement $achievement)
    {
        $request->validate([
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_th' => 'nullable|string',
            'description_en' => 'nullable|string',
            'achievement_date' => 'nullable|date',
            'category' => 'required|string|max:50',
            'student_name' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
            'image_url' => 'nullable|url',
        ]);
        
        $achievement->update([
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'description_th' => $request->description_th,
            'description_en' => $request->description_en,
            'achievement_date' => $request->achievement_date,
            'category' => $request->category,
            'student_name' => $request->student_name,
            'is_published' => $request->is_published ?? false,
            'image_url' => $request->image_url,
        ]);
        
        return redirect()->route('admin.achievements.index')->with('success', 'อัปเดตผลงานนักศึกษาเรียบร้อยแล้ว');
    }
    
    public function achievementsDestroy(Achievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('admin.achievements.index')->with('success', 'ลบผลงานนักศึกษาเรียบร้อยแล้ว');
    }

    // Faculty Methods
    public function facultyIndex()
    {
        $faculty = Faculty::orderBy('sort_order')->paginate(10);
        return view('admin.faculty.index', compact('faculty'));
    }
    
    public function facultyCreate()
    {
        return view('admin.faculty.create');
    }
    
    public function facultyStore(Request $request)
    {
        $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'department_th' => 'nullable|string|max:255',
            'department_en' => 'nullable|string|max:255',
            'bio_th' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'research_areas' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'image_url' => 'nullable|url',
        ]);
        
        Faculty::create([
            'name_th' => $request->name_th,
            'name_en' => $request->name_en,
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'department_th' => $request->department_th,
            'department_en' => $request->department_en,
            'bio_th' => $request->bio_th,
            'bio_en' => $request->bio_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'website' => $request->website,
            'research_areas' => $request->research_areas,
            'is_active' => $request->is_active ?? true,
            'sort_order' => $request->sort_order ?? 0,
            'image_url' => $request->image_url,
        ]);
        
        return redirect()->route('admin.faculty.index')->with('success', 'เพิ่มข้อมูลอาจารย์เรียบร้อยแล้ว');
    }
    
    public function facultyEdit(Faculty $faculty)
    {
        return view('admin.faculty.edit', compact('faculty'));
    }
    
    public function facultyUpdate(Request $request, Faculty $faculty)
    {
        $request->validate([
            'name_th' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'title_th' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'department_th' => 'nullable|string|max:255',
            'department_en' => 'nullable|string|max:255',
            'bio_th' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'research_areas' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'image_url' => 'nullable|url',
        ]);
        
        $faculty->update([
            'name_th' => $request->name_th,
            'name_en' => $request->name_en,
            'title_th' => $request->title_th,
            'title_en' => $request->title_en,
            'department_th' => $request->department_th,
            'department_en' => $request->department_en,
            'bio_th' => $request->bio_th,
            'bio_en' => $request->bio_en,
            'email' => $request->email,
            'phone' => $request->phone,
            'website' => $request->website,
            'research_areas' => $request->research_areas,
            'is_active' => $request->is_active ?? true,
            'sort_order' => $request->sort_order ?? 0,
            'image_url' => $request->image_url,
        ]);
        
        return redirect()->route('admin.faculty.index')->with('success', 'อัปเดตข้อมูลอาจารย์เรียบร้อยแล้ว');
    }
    
    public function facultyDestroy(Faculty $faculty)
    {
        $faculty->delete();
        return redirect()->route('admin.faculty.index')->with('success', 'ลบข้อมูลอาจารย์เรียบร้อยแล้ว');
    }
}