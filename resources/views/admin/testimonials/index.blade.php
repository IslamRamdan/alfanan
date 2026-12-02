@extends('adminlte::page')

@section('title', 'إدارة آراء العملاء')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="m-0 font-weight-bold">إدارة آراء العملاء</h1>
            <small class="text-muted">إضافة وتعديل وحذف تقييمات العملاء الظاهرة في الصفحة الرئيسية</small>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary font-weight-bold shadow-sm"
                style="border-radius: 8px;">
                <i class="fas fa-plus ml-1"></i> إضافة رأي جديد
            </a>
        </div>
    </div>
@endsection

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .testimonials-admin {
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            --pf-border: #d9dee7;
            --pf-radius: 10px;
        }

        .testimonials-admin .card {
            border: 1px solid var(--pf-border);
            border-radius: var(--pf-radius);
            box-shadow: none;
        }

        .testimonials-admin .table th {
            border-top: none;
            color: #334155;
            font-weight: 700;
            background-color: #f8fafc;
        }

        .testimonials-admin .table td {
            vertical-align: middle;
        }

        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #eaf2ff;
            color: #0d6efd;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-action {
            border-radius: 6px;
            padding: .3rem .6rem;
            font-size: .85rem;
        }
    </style>
@endsection

@section('content')
    <div class="testimonials-admin" dir="rtl">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert"
                style="border-radius: 8px;">
                <i class="fas fa-check-circle ml-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0 font-weight-bold" style="font-size: 1.05rem;">قائمة الآراء</h3>
                <span class="badge badge-secondary px-2 py-1">الإجمالي: {{ $testimonials->total() }}</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 text-right">
                        <thead>
                            <tr>
                                <th style="width: 55px">#</th>
                                <th style="width: 65px">الرمز</th>
                                <th>اسم العميل</th>
                                <th>التقييم (عربي)</th>
                                <th>التقييم (إنجليزي)</th>
                                <th class="text-center">النجوم</th>
                                <th class="text-center">الحالة</th>
                                <th style="width: 150px" class="text-center">التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testimonials as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="avatar-circle">{{ $item->avatar_letter }}</span></td>
                                    <td>
                                        <div class="font-weight-bold">{{ $item->customer_name_ar }}</div>
                                        <small class="text-muted" dir="ltr">{{ $item->customer_name_en }}</small>
                                    </td>
                                    <td style="max-width: 260px;">{{ Str::limit($item->review_ar, 80) }}</td>
                                    <td style="max-width: 260px;" dir="ltr" class="text-muted">
                                        {{ Str::limit($item->review_en, 80) }}
                                    </td>
                                    <td class="text-center text-warning">
                                        @for ($i = 0; $i < $item->rating; $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </td>
                                    <td class="text-center">
                                        @if ($item->is_active)
                                            <span class="badge badge-success">مفعّل</span>
                                        @else
                                            <span class="badge badge-secondary">مخفي</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.testimonials.edit', $item->id) }}"
                                                class="btn btn-sm btn-info btn-action ml-1">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            <form action="{{ route('admin.testimonials.destroy', $item->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الرأي؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-action">
                                                    <i class="fas fa-trash-alt"></i> حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fas fa-comments fa-2x mb-2 d-block"></i>
                                        لا توجد آراء مضافة حتى الآن.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($testimonials->hasPages())
                <div class="card-footer bg-white clearfix">
                    <div class="float-right">{{ $testimonials->links() }}</div>
                </div>
            @endif
        </div>
    </div>
@endsection
