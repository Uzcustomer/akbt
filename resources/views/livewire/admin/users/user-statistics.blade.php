<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <div>
        @if(!$dataLoaded)
            <div class="text-center my-3">
                <button wire:click="loadStatistics"
                        wire:loading.attr="disabled"
                        class="btn btn-primary btn-lg">
                    <span wire:loading.remove>📊 Load Statistics</span>
                    <span wire:loading><i class="fa fa-spinner fa-spin"></i> Loading...</span>
                </button>

                <button wire:click="clearCache"
                        wire:loading.attr="disabled"
                        class="btn btn-warning btn-lg ml-2">
                    🧹 Clear Cache
                </button>
            </div>
        @else
            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover">
                    <thead class="thead">
                    <tr>
                        <th>{{ __('Title') }}</th>
                        @foreach ($months as $month)
                            <th>{{ $month }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td colspan="13" class="text text-center">
                            <h3>{{__('Statistics on inclusion of books in the database')}}</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="text text-right">
                            {{__('Bibliographic record')}}: <br>
                            {{__('Those attached to the branch')}}: <br>
                            {{ __('In copy') }}: <br>
                        </td>
                        @foreach ($months as $k => $month)
                            <td>
                                <b>{{ $statistics[$k]['book'] ?? '-' }}</b><br>
                                <b>{{ $statistics[$k]['info'] ?? '-' }}</b><br>
                                <b>{{ $statistics[$k]['copy'] ?? '-' }}</b>
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        <td colspan="13" class="text text-center">
                            <h3>{{__('Receiving and issuing books')}}</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="text text-right">
                            {{__('Issue of books')}}: <br>
                            {{__('Number of books count')}}: <br>
                        </td>
                        @foreach ($months as $k => $month)
                            <td>
                                <b>{{ $statistics[$k]['given'] ?? '-' }}</b><br>
                                <b>{{ $statistics[$k]['taken'] ?? '-' }}</b>
                            </td>
                        @endforeach
                    </tr>

                    <tr>
                        <td colspan="13" class="text text-center">
                            <h3>{{__('Add users to the program')}}</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="text text-right">{{__('Users added')}}:</td>
                        @foreach ($months as $k => $month)
                            <td><b>{{ $statistics[$k]['users'] ?? '-' }}</b></td>
                        @endforeach
                    </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
