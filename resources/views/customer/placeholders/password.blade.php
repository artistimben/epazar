@extends('customer.layout')
@section('title','Şifre Değişikliği')
@section('content')
<div class="container-fluid">
  <div class="card border-0 shadow-sm"><div class="card-body p-4 text-muted">
    <form class="mx-auto" style="max-width:480px;">
      <div class="mb-3">
        <label class="form-label">Mevcut Şifre</label>
        <input type="password" class="form-control" disabled placeholder="Demo form">
      </div>
      <div class="mb-3">
        <label class="form-label">Yeni Şifre</label>
        <input type="password" class="form-control" disabled placeholder="Demo form">
      </div>
      <div class="mb-3">
        <label class="form-label">Yeni Şifre (Tekrar)</label>
        <input type="password" class="form-control" disabled placeholder="Demo form">
      </div>
      <button type="button" class="btn btn-primary" disabled>Kaydet (Demo)</button>
    </form>
  </div></div>
</div>
@endsection


