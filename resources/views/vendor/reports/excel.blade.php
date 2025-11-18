@extends('vendor.layout')

@section('title', 'Excel Raporları')
@section('page-title', 'Excel Raporları')
@section('page-subtitle', 'Raporlarınızı Excel formatında indirin')

@section('content')

<div class="card">
    <div class="card-body">
        <form action="{{ route('vendor.excel-reports.export') }}" method="GET">
            <div class="mb-3">
                <label for="report_type" class="form-label">Rapor Tipi</label>
                <select class="form-select" id="report_type" name="report_type" required>
                    <option value="">Seçiniz...</option>
                    @foreach($availableReports as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Başlangıç Tarihi</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ now()->subDays(30)->format('Y-m-d') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_date" class="form-label">Bitiş Tarihi</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ now()->format('Y-m-d') }}">
                </div>
            </div>
            
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-download me-2"></i>Excel Olarak İndir
            </button>
        </form>
    </div>
</div>

@endsection

