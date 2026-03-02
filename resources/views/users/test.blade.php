
@extends('layouts.app')

@section('template_title')
    {{ __('Users') }}
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card-header">
                    <h1>{{$data->total()}}</h1>
                </div>
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover">
                            <thead class="thead">
                            <tr>
                                <th>#</th>
                                <th class="text-center">{{ __('is RFID isset?') }}</th>
                                <th>{{ __('IsActive') }}</th>
                                <th>{{ __('Bar code') }}</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Aboniment Id') }}</th>
                                <th>{{ __('Roles') }}</th>
                                <th width="280px">{{ __('Action') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($data as $key => $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        {!! $user->rfid_tag_id != null
                                        ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                        : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}
                                        <br>
                                        {{ $user->rfid_tag_id }}
                                    </td>
                                    <td>{!! $user->status == 1 ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>' : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}</td>
                                    <td class="text-center">
                                        @if(($user->inventar_number))

                                            @if (env('USER_BAR_CODE_TYPE')=='QRCODE')
                                                {!! QrCode::size(100)->generate($user->inventar_number); !!}
                                            @else
                                                @php
                                                    $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                    echo $generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128, 2.30);

//                                                        echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128)) . '">';
                                                @endphp
                                            @endif
                                        @endif
                                        <br>
                                        {{ $user->inventar_number }}
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->aboniment_id }}
                                        @if($user->aboniment_id != null)
                                            <a class="btn btn-sm btn-primary "
                                               href="{{ route('users.showcard', [app()->getLocale(), $user->id]) }}" target="_blank" > {{ __('Show Card') }}</a>
                                        @endif

                                    </td>


                                    <td>
                                        @if(!empty($user->getRoleNames()))
                                            @foreach($user->getRoleNames() as $val)
                                                <label class="badge badge-purple">{{ $val }}</label>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $role = $user->getRoleNames()->toArray();
                                        @endphp
                                        @if((in_array('SuperAdmin', $role) || in_array('Admin', $role) || in_array('Manager', $role) ) && !Auth::user()->hasRole('SuperAdmin'))



                                        @else
                                            <form action="{{ route('users.destroy',[app()->getLocale(), $user->id]) }}"
                                                  method="POST">
                                                <a class="btn btn-sm btn-primary "
                                                   href="{{ route('users.show', [app()->getLocale(), $user->id]) }}"> {{ __('Show') }}</a>

                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('users.edit', [app()->getLocale(), $user->id]) }}"> {{ __('Edit') }}</a>

                                                <a class="btn btn-info"
                                                   href="{{ route('users.card', [app()->getLocale(), 'userid'=>$user->id]) }}"
                                                   target="__blank"><i
                                                        class="mdi  mdi-account-card-details"></i></a>
                                                <a href="{{ route('users.inventaroneuser', [app()->getLocale(), $user->id]) }}"
                                                   rel="noopener" target="_blank" class="btn-sm btn btn-success "
                                                   target="__blank"><i class="mdi mdi-18px mdi-barcode"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">{{ __('Delete') }}</button>
                                            </form>
                                        @endif

                                        @if (Auth::user()->hasRole('SuperAdmin'))
                                            <br>
                                            <form method="POST"
                                                  action="{{ route('users.delete', [app()->getLocale(), 'id'=>$user->id]) }}">
                                                @csrf
                                                <input name="type" type="hidden" value="DELETE">
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger btn-flat show_confirm"
                                                        data-toggle="tooltip">{{ __('Delete from DataBase') }}</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                    @if ($data->count() > 0)
                        {!! $data->appends(Request::all())->links('vendor.pagination.default') !!}
                    @endif
                </div>
            </div>
        </div>
    </div>



@endsection
