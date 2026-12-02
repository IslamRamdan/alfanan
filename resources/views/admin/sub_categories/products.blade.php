@extends('adminlte::page')

@section('title', 'منتجات القسم: ' . ($subCategory->name_ar ?? $subCategory->name))

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="m-0 font-weight-bold">
                منتجات قسم: {{ $subCategory->name_ar ?? $subCategory->name }}
            </h1>
            <small class="text-muted">
                القسم الرئيسي: {{ $subCategory->category->name_ar ?? ($subCategory->category->name ?? 'غير محدد') }}
                @if ($subCategory->name_en)
                    — <span dir="ltr">{{ $subCategory->name_en }}</span>
                @endif
            </small>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('admin.sub-categories.index') }}" class="btn btn-secondary font-weight-bold"
                style="border-radius: 8px;">
                <i class="fas fa-arrow-right ml-1"></i> العودة للأقسام الفرعية
            </a>
        </div>
    </div>
@endsection

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .subcat-products {
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            --pf-border: #d9dee7;
            --pf-primary: #0d6efd;
            --pf-primary-soft: #eaf2ff;
            --pf-radius: 10px;
        }

        .subcat-products .card {
            border: 1px solid var(--pf-border);
            border-radius: var(--pf-radius);
            box-shadow: none;
            margin-bottom: 1.25rem;
        }

        .subcat-products .card-header {
            background: #fff;
            border-bottom: 1px solid var(--pf-border);
            border-radius: var(--pf-radius) var(--pf-radius) 0 0;
            padding: .9rem 1.25rem;
        }

        .subcat-products .table th {
            border-top: none;
            color: #334155;
            font-weight: 700;
            background-color: #f8fafc;
        }

        .subcat-products .table td {
            vertical-align: middle;
            color: #1f2937;
        }

        .product-thumbnail {
            width: 54px;
            height: 54px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--pf-border);
        }

        .badge-subcat {
            background-color: var(--pf-primary-soft);
            color: var(--pf-primary);
            font-weight: 600;
            padding: .35rem .75rem;
            border-radius: 20px;
            font-size: .8rem;
        }

        .btn-action {
            border-radius: 6px;
            padding: .3rem .6rem;
            font-size: .85rem;
        }
    </style>
@endsection

@section('content')
    <div class="subcat-products" dir="rtl">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert"
                style="border-radius: 8px;">
                <i class="fas fa-check-circle ml-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title m-0 font-weight-bold" style="font-size: 1.05rem;">
                    قائمة المنتجات ({{ $products->total() }})
                </h3>
                <span class="badge badge-primary px-2 py-1" style="font-size: 0.85rem;">
                    الإجمالي: {{ $products->total() }}
                </span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 text-right">
                        <thead>
                            <tr>
                                <th style="width: 60px">#</th>
                                <th style="width: 80px">الصورة</th>
                                <th>اسم المنتج (عربي)</th>
                                <th>Product Name (English)</th>
                                <th>السعر</th>
                                <th>القسم الفرعي</th>
                                <th style="width: 150px" class="text-center">التحكم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ asset($product->image) }}"
                                            alt="{{ $product->name_ar ?? $product->name }}" class="product-thumbnail">
                                    </td>
                                    <td class="font-weight-bold">
                                        {{ $product->name_ar ?? $product->name }}
                                    </td>
                                    <td class="text-muted" dir="ltr">
                                        {{ $product->name_en ?? '-' }}
                                    </td>
                                    <td>
                                        <span class="text-success font-weight-bold">{{ $product->price }}</span>
                                    </td>
                                    <td>
                                        <span class="badge-subcat">
                                            {{ $product->subCategory->name_ar ?? ($product->subCategory->name ?? ($subCategory->name_ar ?? $subCategory->name)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                                class="btn btn-sm btn-info btn-action ml-1" title="تعديل">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج نهائياً؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-action"
                                                    title="حذف">
                                                    <i class="fas fa-trash-alt"></i> حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                        لا توجد منتجات مضافة في هذا القسم الفرعي حالياً.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($products->hasPages())
                <div class="card-footer clearfix bg-white">
                    <div class="float-right">
                        {{ $products->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
