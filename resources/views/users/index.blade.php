@extends('layouts.app')

@section('template_title')
    {{ __('Users') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Users') }}</h1>
                <p class="breadcrumbs"><span><a
                                href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Users') }}
                </p>
            </div>
            <div>
                <a href="{{ route('users.create', app()->getLocale()) }}" class="btn btn-primary float-right">
                    {{ __('Create') }}
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-12">


            </div>
            <div class="col-12">
                <div class="ec-vendor-list card card-default">
                    <div class="card-header">
                        <div class="accordion" id="accordionExample" style="width: 100%;">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                        {{ __('Advanced search') }}
                                    </button>
                                </h2>
                                <div id="collapseOne"
                                     class="accordion-collapse collapse  @if ($show_accardion) show @endif"
                                     aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <form action="{{ route('users.index', app()->getLocale()) }}" method="GET"
                                              accept-charset="UTF-8" role="search">
                                            <div class="row" style="margin-bottom: 20px;">

                                                <div class="col-md-12">
                                                    <input type="text" class="form-control" name="keyword"
                                                           placeholder="{{ __('Keyword') }}..." value="{{ $keyword }}">
                                                </div>

                                            </div>
                                            <div class="row">

                                                @php
                                                    $row_type="inline";
                                                @endphp
                                                <livewire:admin.depdrops.org-branch-dep :type="$row_type"
                                                                                        :organization_id="$organization_id"
                                                                                        :branch_id="$branch_id"
                                                                                        :department_id="$department_id"
                                                                                        :faculty_id="$faculty_id"
                                                                                        :chair_id="$chair_id"
                                                                                        :group_id="$group_id"/>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    @if ($userTypes->count() > 0)
                                                        <div class="form-group">
                                                            {!! Form::label('user_type_id', __('User Type')) !!} :
                                                            <br>
                                                            {!! Form::select('user_type_id', $userTypes, $user_type_id, [
                                                                'class' => 'border  p-2 bg-white',
                                                                'placeholder' => __('Choose'),
                                                            ]) !!}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    @if ($formEducations->count() > 0)
                                                        <div class="form-group">
                                                            {!! Form::label('formEducations', __('Form Of Education')) !!}
                                                            :
                                                            <br>
                                                            {!! Form::select('form_of_education_id', $formEducations, $form_of_education_id, [
                                                                'class' => 'border  p-2 bg-white',
                                                                'placeholder' => __('Choose'),
                                                            ]) !!}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    @if (count($kurslar) > 0)
                                                        <div class="form-group">
                                                            {!! Form::label('kursi', __('Course')) !!} :
                                                            <br>

                                                            {!! Form::select('kursi', $kurslar, $kursi, [
                                                                'class' => 'border  p-2 bg-white',
                                                                'placeholder' => __('Choose'),
                                                            ]) !!}
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control " name="from" id="from"
                                                               value="{{ $from }}"
                                                               placeholder="{{ __('from') }}"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control " name="to" id="to"
                                                               value="{{ $to }}" placeholder="{{ __('to') }}"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                <button type="submit"
                                                        class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>
                                                @if ($from || $to || $keyword || $organization_id || $branch_id || $department_id || $faculty_id || $chair_id || $group_id || $user_type_id)
                                                    <a class="btn btn-sm btn-primary " target="__blank"
                                                       href="{{ route('users.card', [app()->getLocale(), 'keyword'=>$keyword, 'organization_id'=>$organization_id, 'branch_id'=>$branch_id, 'department_id'=>$department_id, 'faculty_id'=>$faculty_id, 'chair_id'=>$chair_id, 'group_id'=>$group_id, 'page'=>$page, 'from'=>$from, 'to'=>$to, 'user_type_id'=>$user_type_id]) }}"><i
                                                                class="mdi mdi-10px mdi-printer"></i> {{ __('Print') }}
                                                    </a>
                                                @endif
                                                <a href="{{ route('users.index', app()->getLocale()) }}"
                                                   class="btn btn-sm btn-info float-right">{{ __('Clear') }}</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col">
                                {!! __('Users :attribute', ['attribute' => number_format($data->total(), 0, ',', ' ')]) !!}
                                                                @if (env('LOGIN_WITH_HEMIS')==true)
                                                                    <livewire:admin.hemis.get-references-component :referenceType="'student'"/>
                                                                @endif
                                <a href="{{ route('users.export', [app()->getLocale(), 'request' => $request->all()]) }}"
                                   class="btn btn-sm btn-success float-right">
                                    {{ __('Export to Excel') }}
                                </a>
                                {{-- , | {!!__("Number of books is :attribute",['attribute' => $books->total() ])!!} --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>{{ __('ID from to') }}</th>
                                    <th class="text-center">{{ __('is RFID isset?') }}</th>
                                    <th width="130px">{{ __('IsActive') }}</th>
                                    <th>{{ __('Bar code') }}</th>
                                    <th>{{ __('Name') }} | {{ __('Email') }}</th>
                                    <th>{{ __('Aboniment Id') }}</th>
                                    <th>{{ __('Roles') }}</th>
                                    <th width="280px">{{ __('Action') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <form action="{{ route('users.index', app()->getLocale()) }}" method="GET"
                                      accept-charset="UTF-8"
                                      role="search">
                                    <tr>
                                        <th style="text-align: center; vertical-align: middle;">
                                            <div class="form-group"
                                                 style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                                <input type="text" class="form-control " name="id" id="id"
                                                       value="{{ $id }}" placeholder="{{ __('ID') }}"/>
                                                |

                                                <input type="text" class="form-control " name="id_to"
                                                       id="id_to" value="{{ $idTo }}"
                                                       placeholder="{{ __('ID') }}"/>

                                            </div>
                                        </th>
                                        <th style="text-align: center; vertical-align: middle;">
                                            <div class="form-group"
                                                 style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                                <input type="checkbox" name="is_rfid" id="is_rfid"
                                                        {{ !empty($is_rfid) ? 'checked' : '' }}
                                                />
                                            </div>
                                        </th>
                                        <th>

                                            <div class="form-group ">
                                                {{--                                                <select class="form-select" id="is_active" name="is_active">--}}
                                                {{--                                                    <option value='1' @if ($is_active==1) selected @endif> {{ __('Active') }}</option>--}}
                                                {{--                                                    <option value='0' @if ($is_active==0) selected @endif > {{ __('Passive') }}</option>--}}
                                                {{--                                                </select>--}}
                                            </div>
                                        </th>
                                        <th>
                                            <div class="form-group">
                                                <input type="text" class="form-control " name="inventar_number"
                                                       id="inventar_number" value="{{ $inventar_number }}"
                                                       placeholder="{{ __('Bar code') }}"/>
                                            </div>
                                        </th>
                                        <th style="text-align: center; vertical-align: middle;">
                                            <div style="display: flex; justify-content: center; align-items: center; gap: 8px; width: 100%;">
                                                <input type="text" class="form-control " name="name" id="name"
                                                       value="{{ $name }}"
                                                       placeholder="{{ __('Name') }}"/>
                                                |
                                                <input type="text" class="form-control " name="email" id="email"
                                                       value="{{ $email }}"
                                                       placeholder="{{ __('Email') }}"/>
                                            </div>
                                        </th>
                                        <th>
                                            <div class="form-group">
                                                <input type="text" class="form-control " name="aboniment_id"
                                                       id="aboniment_id"
                                                       value="{{ $aboniment_id }}"
                                                       placeholder="{{ __('Aboniment Id') }}"/>
                                            </div>
                                        </th>
                                        <th>
                                            <div class="form-group">
                                                <select name="role_id" class="border shadow p-2 bg-white">
                                                    <option value=''>{{ __('Choose') }}</option>
                                                    @foreach ($roles as $role)
                                                        @if ($role_id == $role->id)
                                                            <option value={{ $role->id }} selected>
                                                                {{ $role->name }}</option>
                                                        @else
                                                            <option value={{ $role->id }}>{{ $role->name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </th>
                                        <th width="280px">
                                            <div class="input-group">
                                                <a href="{{ route('users.index', app()->getLocale()) }}"
                                                   class="btn btn-sm btn-info">{{ __('Clear') }}</a>
                                                <button type="submit"
                                                        class="btn btn-sm btn-primary float-right">{{ __('Search') }}</button>
                                            </div>
                                        </th>
                                    </tr>
                                </form>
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
                                        <td>
                                            {{ $user->name }}
                                            <br>
                                            {{ $user->email }}
                                        </td>
                                        <td>{{ $user->aboniment_id }}
                                            @if($user->aboniment_id != null)
                                                <a class="btn btn-sm btn-primary "
                                                   href="{{ route('users.showcard', [app()->getLocale(), $user->id]) }}"
                                                   target="_blank"> {{ __('Show Card') }}</a>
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

                                            <a class="btn btn-sm btn-primary "
                                               href="{{ route('users.show', [app()->getLocale(), $user->id]) }}"> {{ __('Show') }}</a>


                                                <form action="{{ route('users.destroy',[app()->getLocale(), $user->id]) }}"
                                                      method="POST">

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

                                            <a class="btn btn-info"
                                               href="{{ route('users.cardtemplate', [app()->getLocale(), 'userid'=>$user->id]) }}"
                                               target="__blank"><i
                                                        class="mdi mdi-account-card-details"></i></a>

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

    </div>
@endsection
