<?php

namespace App\Exports;

use App\Models\Debtor;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExportDebtors implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    protected $keyword, $status, $barcode, $title, $department_id, $faculty_id, $startMonth, $endMonth;

    public function __construct($keyword, $status, $barcode, $title, $department_id, $faculty_id, $startMonth, $endMonth)
    {
        $this->keyword = $keyword;
        $this->status = $status;
        $this->barcode = $barcode;
        $this->title = $title;
        $this->department_id = $department_id;
        $this->faculty_id = $faculty_id;
        $this->startMonth = $startMonth;
        $this->endMonth = $endMonth;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $keyword = trim($this->keyword);
        $status = trim($this->status);
        $barcode = trim($this->barcode);
        $title = trim($this->title);
        $faculty_id = trim($this->faculty_id);
        $department_id = trim($this->department_id);
        $startMonth = trim($this->startMonth);
        $endMonth = trim($this->endMonth);
        $q = Debtor::query();

        if($status != null && $status != 'all'){
            $q->where('status', $status);
        }


        if ($keyword != null) {
            $q->whereHas('reader', function ($query) use ($keyword) {
                $query->where('name', '=', $keyword )
                    ->orWhere('email', '=', $keyword )
                    ->orWhere('inventar_number', '=', $keyword);
            });
        }

        if ($startMonth !== null) {
            $q->whereBetween('created_at', [$startMonth, $endMonth]);
        }

        if ($faculty_id) {
            $q->whereHas('reader.profile', fn($query) =>
            $query->where('faculty_id', $faculty_id)
            );
        }

        if ($department_id) {
            $q->whereHas('reader.profile', fn($query) =>
            $query->where('department_id', $department_id)
            );
        }

        if ($barcode != null) {
            $q->whereHas('bookInventar', function ($query) use ($barcode) {
                $query->where('bar_code', '=', $barcode);
            });
        }

        if ($title != null) {
            $q->whereHas('book', function ($query) use ($title) {
                $query->where('dc_title', '=', $title)
                    ->orWhere('location_index', '=', $title)
                    ->orWhere('dc_UDK', '=', $title)
                    ->orWhere('dc_BBK', '=', $title)
                    ->orWhere('ISBN', '=', $title)
                    ->orWhere('extra1', '=', $title);
            });
        }

        $q->whereNotNull('reader_id');
        return $q->with(['reader', 'reader.profile', 'bookInventar', 'book', 'createdBy', 'updatedBy'])->distinct()->get();
    }

    public function map($debtor): array
    {
        return [
            $debtor->id, // Code
            $debtor->reader ? $debtor->reader->name : '', // FIO
            $debtor->reader && $debtor->reader->profile ? $debtor->reader->profile->pnf_code : '', // JSHSHIR (ПИНФЛ)
            $debtor->reader && $debtor->reader->profile ? $debtor->reader->profile->kursi : '', // Kursi
            $debtor->reader && $debtor->reader->profile ? ($debtor->reader->profile->referenceGender ? $debtor->reader->profile->referenceGender->title : '') : '', // Jinsi
            $debtor->reader && $debtor->reader->profile ? ($debtor->reader->profile->userType ? $debtor->reader->profile->userType->title : '') : '', // Foydalanuvchi turi
            $debtor->reader->profile->faculty->title ?? '', // Fakultet
            $debtor->reader->profile->department->title ?? '', // Departamanet bo'lim
            $debtor->reader->profile->group->title ?? '', // Guruh
            html_entity_decode(strip_tags(\App\Models\Book::GetBibliographicById($debtor->book_id))), // Kitob
            $debtor->bookInventar ? $debtor->bookInventar->bar_code : '', // Shtrixli kod
            html_entity_decode(strip_tags(Debtor::GetStatus($debtor->status))), // Holati
            $debtor->taken_time, // Olgan vaqti
            $debtor->return_time, // Qaytarish vaqti
            $debtor->returned_time, // Qaytargan vaqti
            $debtor->how_many_days, // Nechchi kunga
            $debtor->createdBy ? $debtor->createdBy->name : '', // Kim bergan
            $debtor->updatedBy ? $debtor->updatedBy->name : '', // Kim olgan
        ];
    }

    public function headings(): array
    {
        return [
            __('Code'),
            __('Reader'),
            __('PIN'),
            __('Course'),
            __('Reference Gender'),
            __('User Type'),
            __('Faculty'),
            __('Department'),
            __('Group'),
            __('Book'),
            __('Bar code'),
            __('Status'),
            __('Taken Time'),
            __('Return Time'),
            __('Returned Time'),
            __('How Many Days'),
            __('Given By'),
            __('Taken By'),
        ];
    }
}
