<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(15);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name_ar' => 'required|string|max:100',
            'customer_name_en' => 'required|string|max:100',
            'avatar'           => 'nullable|string|max:5',
            'review_ar'        => 'required|string',
            'review_en'        => 'required|string',
            'rating'           => 'required|integer|min:1|max:5',
            'is_active'        => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        if (empty($data['avatar'])) {
            $data['avatar'] = mb_substr(trim($data['customer_name_ar']), 0, 1);
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'تم إضافة رأي العميل بنجاح.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'customer_name_ar' => 'required|string|max:100',
            'customer_name_en' => 'required|string|max:100',
            'avatar'           => 'nullable|string|max:5',
            'review_ar'        => 'required|string',
            'review_en'        => 'required|string',
            'rating'           => 'required|integer|min:1|max:5',
            'is_active'        => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', false);
        if (empty($data['avatar'])) {
            $data['avatar'] = mb_substr(trim($data['customer_name_ar']), 0, 1);
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'تم تحديث رأي العميل بنجاح.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'تم حذف رأي العميل بنجاح.');
    }
}
