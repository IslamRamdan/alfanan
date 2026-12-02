@extends('adminlte::page')

@section('title', 'تعديل رأي العميل')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0 font-weight-bold">تعديل رأي العميل</h1>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary" style="border-radius: 8px;">
            <i class="fas fa-arrow-right ml-1"></i> رجوع
        </a>
    </div>
@endsection

@section('content')
    <div dir="rtl" style="font-family: 'Cairo', sans-serif;">
        <div class="card" style="border-radius: 10px;">
            <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label>اسم العميل (عربي) <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name_ar"
                                    class="form-control @error('customer_name_ar') is-invalid @enderror"
                                    value="{{ old('customer_name_ar', $testimonial->customer_name_ar) }}" required>
                                @error('customer_name_ar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Customer Name (English) <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name_en" dir="ltr"
                                    class="form-control @error('customer_name_en') is-invalid @enderror"
                                    value="{{ old('customer_name_en', $testimonial->customer_name_en) }}" required>
                                @error('customer_name_en')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>حرف الأفاتار</label>
                                <input type="text" name="avatar" maxlength="2"
                                    class="form-control @error('avatar') is-invalid @enderror"
                                    value="{{ old('avatar', $testimonial->avatar) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>نص التقييم (عربي) <span class="text-danger">*</span></label>
                                <textarea name="review_ar" rows="4" class="form-control @error('review_ar') is-invalid @enderror" required>{{ old('review_ar', $testimonial->review_ar) }}</textarea>
                                @error('review_ar')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Review Text (English) <span class="text-danger">*</span></label>
                                <textarea name="review_en" rows="4" dir="ltr" class="form-control @error('review_en') is-invalid @enderror"
                                    required>{{ old('review_en', $testimonial->review_en) }}</textarea>
                                @error('review_en')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>التقييم (عدد النجوم)</label>
                                <select name="rating" class="form-control">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}"
                                            {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>
                                            {{ $i }} نجوم
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="custom-control custom-switch mt-3">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                    value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="is_active">
                                    عرض الرأي في الموقع
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-left">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">
                        <i class="fas fa-save ml-1"></i> تحديث الرأي
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
