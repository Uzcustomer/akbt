<?php

namespace App\Exports;

use App\Models\BooksType;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ExportBooksType implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting
{
    use Exportable;

    protected $keyword;

    public function __construct($keyword)
    {
        $this->keyword = $keyword;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $keyword=trim($this->keyword);
        $q = BooksType::query();
        if($keyword != null){
            $q->whereHas('translations', function ($query) use ($keyword) {
                if($keyword) {
                    $query->where('title', 'like', '%'.$keyword.'%');
                }
            });
        }
        return  $q->with('translations')->withCount([
            'books as books_count',
            'journals as journals_count',
            'activeBooks as active_books_count',
            'activeBookCopies as active_copies_count' // agar kerak bo‘lsa bu ikkalasini farqlash mumkin
        ])->orderBy('id', 'desc')->get();
    }
    public function map($bookstype): array
    {
         return[
             $bookstype->id,
             $bookstype->title,
             (int) $bookstype->journals_count,
             (int) $bookstype->books_count,
             (int) $bookstype->active_books_count,
             (int) $bookstype->active_copies_count,
         ];
    }
   /**
    * @return \Illuminate\Support\Collection
    */
    public function headings():array{
        return[
            'Id',
            __('Title'),
            __('Journals count'),
            __('Bibliographic record'),
            __('Number of books'),
            __('Books in Copy')
        ];
    }
    /**
     * Excel ustun formatlari
     */
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER,
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_NUMBER,
            'D' => NumberFormat::FORMAT_NUMBER,
            'E' => NumberFormat::FORMAT_NUMBER,
            'F' => NumberFormat::FORMAT_NUMBER,
        ];
    }
}
