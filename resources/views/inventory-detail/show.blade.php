@extends('layouts.app')

@section('template_title')
    {{ $inventoryDetail->name ?? __('Show') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Inventory Detail') }}</h1>
            <p class="breadcrumbs">
                <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i><a href="{{ url(app()->getLocale() . '/admin/inventory-details') }}">{{ __('Inventory Detail') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span> {{ $booksType->title ?? __('Show') }}
            </p>
        </div>
        <div>
        <a href="{{ url()->previous() }}"  class="btn btn-primary" >{{ __('Back') }}</a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="ec-cat-list card card-default">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Isactive:</strong>
                            {{ $inventoryDetail->isActive }}
                        </div>
                        <div class="form-group">
                            <strong>Inventory Session Id:</strong>
                            {{ $inventoryDetail->inventory_session_id }}
                        </div>
                        <div class="form-group">
                            <strong>Book Inventar Id:</strong>
                            {{ $inventoryDetail->book_inventar_id }}
                        </div>
                        <div class="form-group">
                            <strong>Branch Id:</strong>
                            {{ $inventoryDetail->branch_id }}
                        </div>
                        <div class="form-group">
                            <strong>Department Id:</strong>
                            {{ $inventoryDetail->department_id }}
                        </div>
                        <div class="form-group">
                            <strong>Is Correct Place:</strong>
                            {{ $inventoryDetail->is_correct_place }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
