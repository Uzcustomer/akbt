<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="float-right">
                    <form method="get">
                        <div class="input-group">
                            <input type="text" name="message" placeholder="{{ __('Inventar Number') }}"
                                   wire:model="inventarNumber" class="form-control">
                            <input type="text" name="message" placeholder="{{ __('Keyword') }}..."
                                   wire:model="search" class="form-control">
                            <span class="input-group-append">
                                <button type="button" class="btn btn-primary">{{ __('Search') }}</button>
                            </span>
                        </div>
                    </form>
                    <div wire:loading>{{ __('Searching') }}...</div>
                    <div wire:loading.remove></div>
                    <span id="card_title">
                    </span>
                </div>


            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead">
                    <tr>
                        <th>No</th>
                        <th>{{ __('IsActive') }}</th>
                        <th class="text-center">{{ __('Bibliographic record') }}</th>
                        <th class="text-center">{{ __('Inventar Number') }}</th>
                        <th class="text-center">{{ __('Action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($inventars as $inventar)
                        <tr>
                            <td>{{ $inventar->book->id }}</td>

                            <td>

                                {!! $inventar->book->status == 1 ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>' : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}
                            </td>
                            <td>
                                {!! \App\Models\Book::GetBibliographicById($inventar->book_id) !!}
                            </td>
                            <td class="text-center">
                                {{ $inventar->inventar_number }}
                            </td>
                            <td>
                                    <a class="btn btn-sm btn-success"
                                       href="{{ route('books.rfidgive', [app()->getLocale(), $rfid_tag, $inventar->book->id, 'inventarNumber'=>$this->inventarNumber]) }}">
                                    {{ __('Give RFID') }}</a>

                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if ($inventars->count() > 0)
                {!! $inventars->appends(Request::all())->links() !!}
            @endif
        </div>

    </div>
</div>
