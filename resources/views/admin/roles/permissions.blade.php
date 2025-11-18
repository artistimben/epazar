@extends('layouts.admin')

@section('title', 'Yetki Matrisi')
@section('page-title', 'Rol Yetkileri')
@section('page-description', 'Her rolün sahip olduğu yetkileri görüntüleyin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Rol Yönetimine Dön
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Yetki Matrisi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40%;">Yetki</th>
                            <th class="text-center" style="width: 20%;">
                                <i class="bi bi-shield-fill-check text-danger"></i>
                                Admin
                            </th>
                            <th class="text-center" style="width: 20%;">
                                <i class="bi bi-shop text-warning"></i>
                                Satıcı
                            </th>
                            <th class="text-center" style="width: 20%;">
                                <i class="bi bi-person text-success"></i>
                                Müşteri
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Dashboard Erişimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['dashboard_access'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['dashboard_access'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['dashboard_access'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Kullanıcı Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['user_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['user_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['user_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Satıcı Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['vendor_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['vendor_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['vendor_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Ürün Yönetimi</strong>
                                <br><small class="text-muted">Satıcılar sadece kendi ürünlerini yönetir</small>
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['product_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['product_management'])
                                    <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;" title="Sadece kendi ürünleri"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['product_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Sipariş Yönetimi</strong>
                                <br><small class="text-muted">Satıcı/Müşteri sadece kendi siparişlerini görür</small>
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['order_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['order_management'])
                                    <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;" title="Sadece kendi siparişleri"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['order_management'])
                                    <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;" title="Sadece kendi siparişleri"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Finans Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['financial_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['financial_management'])
                                    <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;" title="Sadece kendi finansları"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['financial_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Pazarlama Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['marketing_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['marketing_management'])
                                    <i class="bi bi-check-circle-fill text-warning" style="font-size: 1.5rem;" title="Sadece kendi promosyonları"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['marketing_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Ödül Sistemi Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['rewards_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['rewards_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['rewards_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Sistem Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['system_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['system_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['system_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Ayarlar Yönetimi</strong></td>
                            <td class="text-center">
                                @if($rolePermissions['admin']['settings_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['vendor']['settings_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($rolePermissions['customer']['settings_management'])
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 1.5rem;"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <h6 class="text-primary">Açıklamalar:</h6>
                <ul>
                    <li><i class="bi bi-check-circle-fill text-success"></i> = Tam yetki</li>
                    <li><i class="bi bi-check-circle-fill text-warning"></i> = Kısıtlı yetki (sadece kendi verileri)</li>
                    <li><i class="bi bi-x-circle-fill text-danger"></i> = Yetki yok</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

