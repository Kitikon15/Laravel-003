<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    /**
     * Middleware to check if admin is logged in
     */
    public function __construct()
    {
        // You can add middleware here to protect all admin routes
        // For now, we'll check in each method
    }
    
    /**
     * Check if admin is logged in
     */
    private function checkAdminAuth()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'กรุณาเข้าสู่ระบบผู้ดูแลก่อน');
        }
        return null;
    }

    /**
     * Display the admin dashboard with statistics and applicant list
     */
    public function index()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $stats = [
            'total_applicants' => Applicant::count(),
            'recent_applicants' => Applicant::where('created_at', '>=', now()->subDays(7))->count(),
            'total_posts' => Post::count(),
        ];
        
        // Get data for daily applicants chart (last 7 days)
        $dailyApplicants = $this->getDailyApplicantsData();
        
        // Get data for monthly applicants chart
        $monthlyApplicants = $this->getMonthlyApplicantsData();
        
        // Get recent applicants for activity feed
        $recentApplicants = Applicant::latest()->take(5)->get();
        
        $applicants = Applicant::latest()->paginate(10);
        
        return view('admin.admin', compact('stats', 'applicants', 'dailyApplicants', 'monthlyApplicants', 'recentApplicants'));
    }
    
    /**
     * Display the admin dashboard overview
     */
    public function dashboard()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $stats = [
            'total_applicants' => Applicant::count(),
            'recent_applicants' => Applicant::where('created_at', '>=', now()->subDays(7))->count(),
            'total_posts' => Post::count(),
        ];
        
        // Get data for daily applicants chart (last 7 days)
        $dailyApplicants = $this->getDailyApplicantsData();
        
        // Get data for monthly applicants chart
        $monthlyApplicants = $this->getMonthlyApplicantsData();
        
        // Get recent applicants for activity feed
        $recentApplicants = Applicant::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'dailyApplicants', 'monthlyApplicants', 'recentApplicants'));
    }

    /**
     * Show the form for creating a new applicant
     */
    public function create()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        return view('admin.applicant_create');
    }

    /**
     * Store a newly created applicant in storage
     */
    public function store(Request $request)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:applicants|max:255',
            'phone' => 'required|unique:applicants|max:20',
            'birth_date' => 'required|date',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'กรุณากรอกชื่อ',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique' => 'อีเมลนี้มีในระบบแล้ว',
            'phone.required' => 'กรุณากรอกเบอร์โทรศัพท์',
            'phone.unique' => 'เบอร์โทรศัพท์นี้มีในระบบแล้ว',
            'birth_date.required' => 'กรุณาเลือกวันเกิด',
            'birth_date.date' => 'รูปแบบวันที่ไม่ถูกต้อง',
            'profile_image.image' => 'ไฟล์ที่อัปโหลดต้องเป็นรูปภาพ',
            'profile_image.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
        ]);

        try {
            $applicant = new Applicant;
            $applicant->name = $request->name;
            $applicant->email = $request->email;
            $applicant->phone = $request->phone;
            $applicant->birth_date = $request->birth_date;
            
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $image = $request->file('profile_image');
                $imageName = time() . '_' . $applicant->name . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/profile_images', $imageName);
                $applicant->profile_image = $imageName;
            }
            
            $applicant->save();

            return redirect()->route('admin')->with('success', 'เพิ่มข้อมูลผู้สมัครเรียบร้อยแล้ว!');
        } catch (\Exception $e) {
            return back()->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified applicant
     */
    public function edit($id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $applicant = Applicant::findOrFail($id);
        return view('admin.applicant_edit', compact('applicant'));
    }

    /**
     * Update the specified applicant in storage
     */
    public function update(Request $request, $id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $applicant = Applicant::findOrFail($id);
        
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:applicants,email,'.$applicant->id.'|max:255',
            'phone' => 'required|unique:applicants,phone,'.$applicant->id.'|max:20',
            'birth_date' => 'required|date',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'กรุณากรอกชื่อ',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'email.unique' => 'อีเมลนี้มีในระบบแล้ว',
            'phone.required' => 'กรุณากรอกเบอร์โทรศัพท์',
            'phone.unique' => 'เบอร์โทรศัพท์นี้มีในระบบแล้ว',
            'birth_date.required' => 'กรุณาเลือกวันเกิด',
            'birth_date.date' => 'รูปแบบวันที่ไม่ถูกต้อง',
            'profile_image.image' => 'ไฟล์ที่อัปโหลดต้องเป็นรูปภาพ',
            'profile_image.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
        ]);

        try {
            $applicant->name = $request->name;
            $applicant->email = $request->email;
            $applicant->phone = $request->phone;
            $applicant->birth_date = $request->birth_date;
            
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image if exists
                if ($applicant->profile_image) {
                    Storage::delete('public/profile_images/' . $applicant->profile_image);
                }
                
                $image = $request->file('profile_image');
                $imageName = time() . '_' . $applicant->name . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/profile_images', $imageName);
                $applicant->profile_image = $imageName;
            }
            
            $applicant->save();

            return redirect()->route('admin')->with('success', 'อัปเดตข้อมูลผู้สมัครเรียบร้อยแล้ว!');
        } catch (\Exception $e) {
            return back()->with('error', 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Get daily applicants data for the last 7 days
     */
    private function getDailyApplicantsData()
    {
        $dates = [];
        $counts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates[] = $date->format('d/m');
            $counts[] = Applicant::whereDate('created_at', $date)->count();
        }
        
        return [
            'labels' => $dates,
            'data' => $counts
        ];
    }
    
    /**
     * Get monthly applicants data
     */
    private function getMonthlyApplicantsData()
    {
        $months = [];
        $counts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->locale('th')->shortMonthName . ' ' . $month->year;
            $counts[] = Applicant::whereYear('created_at', $month->year)
                                ->whereMonth('created_at', $month->month)
                                ->count();
        }
        
        return [
            'labels' => $months,
            'data' => $counts
        ];
    }

    /**
     * Show the specified applicant
     */
    public function show($id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $applicant = Applicant::findOrFail($id);
        return response()->json($applicant);
    }

    /**
     * Update the specified applicant's image
     */
    public function updateImage(Request $request, $id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $applicant = Applicant::findOrFail($id);
        
        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($applicant->profile_image) {
                Storage::delete('public/profile_images/' . $applicant->profile_image);
            }
            
            $image = $request->file('profile_image');
            $imageName = time() . '_' . $applicant->name . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/profile_images', $imageName);
            $applicant->profile_image = $imageName;
            $applicant->save();
        }
        
        return redirect()->route('admin')->with('success', 'อัปเดตรูปภาพเรียบร้อยแล้ว');
    }

    /**
     * Remove the specified applicant from storage
     */
    public function destroy($id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $applicant = Applicant::findOrFail($id);
        
        // Delete profile image if exists
        if ($applicant->profile_image) {
            Storage::delete('public/profile_images/' . $applicant->profile_image);
        }
        
        $applicant->delete();
        
        return redirect()->route('admin')->with('success', 'ลบข้อมูลผู้สมัครเรียบร้อยแล้ว');
    }

    /**
     * Export applicants data
     */
    public function export()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }
        
        $applicants = Applicant::all();
        
        $filename = 'applicants_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($applicants) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Birth Date', 'Created At']);
            
            // Add data rows
            foreach ($applicants as $applicant) {
                fputcsv($file, [
                    $applicant->id,
                    $applicant->name,
                    $applicant->email,
                    $applicant->phone,
                    $applicant->birth_date,
                    $applicant->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display homepage content management page
     */
    public function homepage()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        // Get homepage content from database
        $homepageContent = \App\Models\HomepageContent::first();
        if (!$homepageContent) {
            // Create default content if none exists with all the data from the main page
            $homepageContent = \App\Models\HomepageContent::create([
                'general_info' => [
                    'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์) วท.บ.',
                    'degree_en' => 'Bachelor of Science (Software Engineering) B.Sc.',
                    'course_type' => 'ระดับปริญญาตรี หลักสูตร 4 ปี',
                    'credits' => 'ไม่น้อยกว่า 128 หน่วยกิต',
                    'language' => 'ไทย/Thai/泰สุ (Tàiyǔ)',
                    'tuition' => '11,400 บาท/เทอม',
                    'additional' => 'หลักสูตรปรับปรูป พ.ศ.2564'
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
                'video_url' => 'https://www.youtube.com/embed/jXyZb58_eMo',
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

        return view('admin.homepage', compact('homepageContent'));
    }

    /**
     * Update homepage content
     */
    public function updateHomepage(Request $request)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        // Validate and store homepage content
        $request->validate([
            'general_info.degree_th' => 'required|string|max:255',
            'general_info.degree_en' => 'required|string|max:255',
            'general_info.course_type' => 'required|string|max:255',
            'general_info.credits' => 'required|string|max:255',
            'general_info.language' => 'required|string|max:255',
            'general_info.tuition' => 'required|string|max:255',
            'general_info.additional' => 'required|string|max:255',
            'video_urls.*' => 'nullable|url',
            'career_opportunities.*' => 'nullable|string|max:255',
            'regular_faculty.*.name' => 'nullable|string|max:255',
            'regular_faculty.*.position' => 'nullable|string|max:255',
            'regular_faculty.*.image' => 'nullable|url',
            'regular_faculty.*.description' => 'nullable|string|max:500',
            'special_faculty.*.name' => 'nullable|string|max:255',
            'special_faculty.*.position' => 'nullable|string|max:255',
            'special_faculty.*.image' => 'nullable|url',
            'special_faculty.*.description' => 'nullable|string|max:500',
            'laboratories.*.name' => 'nullable|string|max:255',
            'laboratories.*.image' => 'nullable|url',
            'laboratories.*.description' => 'nullable|string|max:500',
            'activities.*.name' => 'nullable|string|max:255',
            'activities.*.image' => 'nullable|url',
            'activities.*.description' => 'nullable|string|max:500',
            'student_works.*.name' => 'nullable|string|max:255',
            'student_works.*.image' => 'nullable|url',
            'student_works.*.description' => 'nullable|string|max:500',
            'alumni.*.name' => 'nullable|string|max:255',
            'alumni.*.image' => 'nullable|url',
            'alumni.*.description' => 'nullable|string|max:500',
        ]);

        // Get or create the homepage content record
        $homepageContent = \App\Models\HomepageContent::first();
        if (!$homepageContent) {
            $homepageContent = \App\Models\HomepageContent::create();
        }

        // Prepare data for update
        $updateData = [
            'general_info' => $request->input('general_info'),
            'career_opportunities' => array_values($request->input('career_opportunities', [])),
            'regular_faculty' => array_values($request->input('regular_faculty', [])),
            'special_faculty' => array_values($request->input('special_faculty', [])),
            'laboratories' => array_values($request->input('laboratories', [])),
            'video_urls' => array_values($request->input('video_urls', [])),
            'activities' => array_values($request->input('activities', [])),
            'student_works' => array_values($request->input('student_works', [])),
            'alumni' => array_values($request->input('alumni', [])),
        ];

        // Update the content
        $homepageContent->update($updateData);

        return redirect()->route('admin.homepage')->with('success', 'อัปเดตข้อมูลหน้าแรกเรียบร้อยแล้ว!');
    }

    /**
     * Import data from the main page to populate the admin homepage content
     */
    public function importHomepageData()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        // Get the default data structure from the main page route
        $defaultData = [
            'general_info' => [
                'degree_th' => 'วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์) วท.บ.',
                'degree_en' => 'Bachelor of Science (Software Engineering) B.Sc.',
                'course_type' => 'ระดับปริญญาตรี หลักสูตร 4 ปี',
                'credits' => 'ไม่น้อยกว่า 128 หน่วยกิต',
                'language' => 'ไทย/Thai/泰สุ (Tàiyǔ)',
                'tuition' => '11,400 บาท/เทอม',
                'additional' => 'หลักสูตรปรับปรูป พ.ศ.2564'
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
        ];

        // Get or create the homepage content record
        $homepageContent = \App\Models\HomepageContent::first();
        if (!$homepageContent) {
            $homepageContent = \App\Models\HomepageContent::create($defaultData);
        } else {
            // Update existing record with the default data
            $homepageContent->update($defaultData);
        }

        return redirect()->route('admin.homepage')->with('success', 'นำเข้าข้อมูลจากหน้าแรกเรียบร้อยแล้ว!');
    }

    /**
     * Display posts management page
     */
    public function posts()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $posts = Post::latest()->paginate(10);
        
        return view('admin.posts', compact('posts'));
    }

    /**
     * Show the form for creating a new post
     */
    public function createPost()
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        return view('admin.post_create');
    }

    /**
     * Store a newly created post
     */
    public function storePost(Request $request)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ], [
            'title.required' => 'กรุณากรอกหัวเรื่อง',
            'content.required' => 'กรุณากรอกรายละเอียด',
        ]);

        try {
            $postData = $request->only(['title', 'content']);
            Post::create($postData);

            return redirect()->route('admin.posts')->with('success', 'เพิ่มข่าวประชาสัมพันธ์เรียบร้อยแล้ว!');
        } catch (\Exception $e) {
            return back()->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified post
     */
    public function editPost($id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $post = Post::findOrFail($id);
        return view('admin.post_edit', compact('post'));
    }

    /**
     * Update the specified post
     */
    public function updatePost(Request $request, $id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ], [
            'title.required' => 'กรุณากรอกหัวเรื่อง',
            'content.required' => 'กรุณากรอกรายละเอียด',
        ]);

        try {
            $post = Post::findOrFail($id);
            $postData = $request->only(['title', 'content']);
            $post->update($postData);

            return redirect()->route('admin.posts')->with('success', 'อัปเดตข่าวประชาสัมพันธ์เรียบร้อยแล้ว!');
        } catch (\Exception $e) {
            return back()->with('error', 'เกิดข้อผิดพลาดในการอัปเดตข้อมูล: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified post
     */
    public function deletePost($id)
    {
        $authCheck = $this->checkAdminAuth();
        if ($authCheck) {
            return $authCheck;
        }

        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.posts')->with('success', 'ลบข่าวประชาสัมพันธ์เรียบร้อยแล้ว');
    }
}