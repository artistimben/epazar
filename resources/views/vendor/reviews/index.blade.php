@extends('vendor.layout')

@section('title', 'Müşteri Yorumları')
@section('page-title', 'Müşteri Yorumları')
@section('page-subtitle', 'Ürünlerinize yapılan yorumları görüntüleyin')

@section('content')

<div class="card">
    <div class="card-body">
        @if($reviews->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th>Yorum</th>
                        <th>Puan</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                    <tr>
                        <td>{{ $review->product_name ?? '-' }}</td>
                        <td>{{ Str::limit($review->comment ?? '', 100) }}</td>
                        <td>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill text-warning' : '' }}"></i>
                            @endfor
                        </td>
                        <td>{{ \Carbon\Carbon::parse($review->created_at)->format('d.m.Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $reviews->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-star fs-1 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Henüz yorum bulunmuyor</p>
        </div>
        @endif
    </div>
</div>

@endsection
