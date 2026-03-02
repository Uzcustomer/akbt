@extends('layouts.app')

@section('template_title')
    {{ __('User Profile') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('User Profile') }}</h1>
            <p class="breadcrumbs"><span><a
                        href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span>{{ __('User Profile') }}
            </p>
        </div>
        <div>
            <a href="{{ route('user-profiles.create', app()->getLocale()) }}" class="btn btn-primary float-right">
                {{ __('Create') }}
            </a>
        </div>
    </div>
    <div class="row">

        <div class="col-12">
            <div class="ec-vendor-list card card-default">
                <div class="card-header">
                    <h1>{{$userProfiles->total()}}</h1>
                </div>
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover">
                            <thead class="thead">
                                <tr>
                                    <th>No</th>

										<th>ID</th>
										<th>Kursi</th>
										<th>User Id</th>


                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($userProfiles as $userProfile)
                                    <tr>
                                        <td>{{ ++$i }}</td>

											<td>{{ $userProfile->id }}</td>
											<td>{{ $userProfile->kursi }}</td>
											<td>{{ $userProfile->user_id }}</td>

                                        <td>
                                            <form action="{{ route('user-profiles.destroy',[app()->getLocale(), $userProfile->id]) }}" method="POST">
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
                    @if ($userProfiles->count() > 0)
                        {!! $userProfiles->appends(Request::all())->links('vendor.pagination.default') !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
