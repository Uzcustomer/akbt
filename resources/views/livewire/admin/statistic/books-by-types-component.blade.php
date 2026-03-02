<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <div class="row">
        <div class="col-12">
            <h1>Salom statistik component</h1>
            <div class="card card-default p-3">
                <div class="row mb-3">

                    @if($bookTypes != null && $bookTypes->count()>0)
                        @php
                            $selected = $bookTypeIds instanceof \Illuminate\Support\Collection
                                ? $bookTypeIds->modelKeys()
                                : (array) ($bookTypeIds ?? []);
                        @endphp

                        <!-- Select Book Types -->
                        <div class="col-md-4">
                            {{-- Label --}}
                            {{ Form::label('books_type_id', __('Books Type'), ['class' => 'form-label']) }}

                            {{-- Multiple Select --}}

                            {!! Form::select('books_type_id', $bookTypes, $selected, [
                                'class' => 'js-example-basic-multiple form-select',
                                'multiple' => true,
                                'wire:model' => 'bookTypeIds',
                            ]) !!}
                        </div>

                    @endif

                    <!-- Date From -->
                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" wire:model="date_from" class="form-control">
                    </div>

                    <!-- Date To -->
                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" wire:model="date_to" class="form-control">
                    </div>

                    <!-- Button -->
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button wire:click="loadStats" class="btn btn-primary btn-block">
                            Show Results
                        </button>
                    </div>
                </div>

                @if (!empty($results))
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Book Type</th>
                            <th>Date</th>
                            <th>GIVEN</th>
                            <th>TAKEN</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($results as $bookTypeId => $rows)
                            @php $type = $bookTypes->firstWhere('id', $bookTypeId); @endphp

                            @foreach ($rows as $row)
                                <tr>
                                    <td>{{ $type }}</td>
                                    <td>{{ $row->day }}</td>
                                    <td>{{ $row->day }}</td>
                                    <td>{{ $row->day }}</td>
{{--                                    <td>{{ $row->status == \App\Models\Debtor::$GIVEN ? $row->total : '' }}</td>--}}
{{--                                    <td>{{ $row->status == \App\Models\Debtor::$TAKEN ? $row->total : '' }}</td>--}}
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</div>
