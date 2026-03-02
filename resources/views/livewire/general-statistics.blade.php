<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <div class="p-4">
        <div wire:ignore>
            <select id="facultySelect" multiple class="form-control">
                @foreach($faculties as $k => $f)
                    <option value="{{ $k }}">{{ $f }}</option>
                @endforeach
            </select>
        </div>

        <pre>{{ json_encode($faculty_id, JSON_PRETTY_PRINT) }}</pre>

        <div class="row mb-3">
            <div class="col">
                <label>From date:</label>
                <input type="date" wire:model="from_date" class="form-control">
            </div>

            <div class="col">
                <label>To date:</label>
                <input type="date" wire:model="to_date" class="form-control">
            </div>

            <div class="col d-flex align-items-end">
                <button wire:click="exportExcel" class="btn btn-success w-100">
                    📥 Excelga yuklash
                </button>
            </div>
        </div>

        <hr>

        <h4>📊 Statistika natijalari</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th>Jami olingan</th>
                <td>{{ $stats['total_taken'] }}</td>
            </tr>
            <tr>
                <th>Qaytgan</th>
                <td>{{ $stats['returned'] }}</td>
            </tr>
            <tr>
                <th>Qaytmagan</th>
                <td>{{ $stats['not_returned'] }}</td>
            </tr>
            <tr>
                <th>Muddatidan oshgan</th>
                <td>{{ $stats['overdue'] }}</td>
            </tr>
            <tr>
                <th>Uzaytirilgan</th>
                <td>{{ $stats['prolonged'] }}</td>
            </tr>
        </table>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            $('#facultySelect').select2();

            $('#facultySelect').on('change', function () {
                Livewire.emit('facultyChanged', $(this).val());
            });
        });
        $(document).ready(function() {

            $(".bootstrap-tagsinput").addClass('form-control');

            $('#author-dropdown').select2({
                tags: true,
            });

            $('#subject-dropdown').select2({
                tags: true,
            });

        });
    </script>
@endpush
