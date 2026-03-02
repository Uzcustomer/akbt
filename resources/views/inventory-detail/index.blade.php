@extends('layouts.app')

@section('template_title')
    {{ __('Inventory Detail') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Inventory Detail') }}</h1>
            <p class="breadcrumbs"><span><a
                        href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Inventory Detail') }}
            </p>
        </div>
        <div>
            <a href="{{ route('inventory-details.create', app()->getLocale()) }}" class="btn btn-primary float-right">
                {{ __('Create') }}  
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="ec-vendor-list card card-default">
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover">
                            <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    
										<th>Isactive</th>
										<th>Inventory Session Id</th>
										<th>Book Inventar Id</th>
										<th>Branch Id</th>
										<th>Department Id</th>
										<th>Is Correct Place</th>


                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($inventoryDetails as $inventoryDetail)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        
											<td>{{ $inventoryDetail->isActive }}</td>
											<td>{{ $inventoryDetail->inventory_session_id }}</td>
											<td>{{ $inventoryDetail->book_inventar_id }}</td>
											<td>{{ $inventoryDetail->branch_id }}</td>
											<td>{{ $inventoryDetail->department_id }}</td>
											<td>{{ $inventoryDetail->is_correct_place }}</td>

                                        <td>
                                            <form action="{{ route('inventory-details.destroy',[app()->getLocale(), $inventoryDetail->id]) }}" method="POST">
                                                <a class="btn btn-sm btn-primary " href="{{ route('inventory-details.show', [app()->getLocale(), $inventoryDetail->id]) }}"> {{ __('Show') }}</a>
                                                <a class="btn btn-sm btn-success" href="{{ route('inventory-details.edit', [app()->getLocale(), $inventoryDetail->id]) }}"> {{ __('Edit') }}</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach                                    
                            </tbody>
                        </table>
                    </div>
                    @if ($inventoryDetails->count() > 0)
                        {!! $inventoryDetails->appends(Request::all())->links('vendor.pagination.default') !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
