<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
 public function index()
{
    // دابا هاد الكود غايخدم حيت كريينا المستخدم فالقاعدة
    if (auth()->check() && auth()->user()->email === 'admin@citypulse.com') {
        $partners = \App\Models\Partner::all();
        return view('admin.dashboard', compact('partners'));
    }
    
    // إلى ما كانش داخل كـ أدمن، يصيفطو لصفحة الدخول
    return redirect()->route('login');
}

    public function storePartner(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:partners,email',
            'phone' => 'required|string',
            'city' => 'required|string',
            'type' => 'required|string',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        // توليد كود تفعيل تلقائي
        $code = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

        Partner::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'type' => $request->type,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'activation_code' => $code,
            'is_active' => false,
        ]);

        return back()->with('success', 'تم إضافة المؤسسة بنجاح وتوليد كود التفعيل!');
    }

    public function deletePartner($id)
    {
        $partner = Partner::findOrFail($id);
        $partner->delete();
        return back()->with('success', 'تم مسح المؤسسة بنجاح!');
    }
}