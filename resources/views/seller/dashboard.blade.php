@extends('layouts.seller')
@section('title', 'Seller Dashboard')
@section('page-title', 'Seller Dashboard')
@section('content')
    <div class="electro-page-grid">
        <x-ui.card>
            <div class="electro-stat-card">
                <div class="electro-stat-card__icon"> <i class="bi bi-cart-check-fill"></i> </div>
                <div>
                    <p class="electro-stat-card__label">Mis Ventas</p>
                    <h3 class="electro-stat-card__value">0</h3>
                </div>
            </div>
        </x-ui.card>
        <x-ui.card>
            <div class="electro-stat-card">
                <div class="electro-stat-card__icon"> <i class="bi bi-currency-dollar"></i> </div>
                <div>
                    <p class="electro-stat-card__label">Comisiones</p>
                    <h3 class="electro-stat-card__value">$0.00</h3>
                </div>
            </div>
        </x-ui.card>
    </div>
@endsection
