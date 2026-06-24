<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('lang')) {
            session(['app_locale' => $request->query('lang')]);
        }
        $locale = session('app_locale', config('app.locale'));
        App::setLocale($locale);

        return view('welcome', compact('locale'));
    }

    public function search(Request $request)
    {
        $locale = session('app_locale', config('app.locale'));
        App::setLocale($locale);

        // جلب الفلاتر من الـ URL
        $city = $request->query('city');
        $type = $request->query('type');

        // كويري لجلب البيانات من الـ Database مع تطبيق الفلاتر يلا كاينين
        $query = DB::table('partners')->where('is_active', true);

        if ($city) {
            $query->where('city', $city);
        }
        if ($type) {
            $query->where('type', $type);
        }

        $partners = $query->get();

        return view('search', compact('partners', 'locale', 'city', 'type'));
    }
}