<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BooksWithInventarsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithChunkReading, ShouldAutoSize
{

    use Exportable;

    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }


    public function collection()
    {
        $request = $this->request->get('request');

        $q = Book::query();
        $organization_id = $request['organization_id'] ?? "1";
        $dc_date = $request['dc_date'] ?? null;

        $book_bookType_id = $request['book_type_id'] ?? null;
        $book_bookLanguage_id = $request['book_language_id'] ?? null;
        $book_bookText_id = $request['book_text_id'] ?? null;
        $book_bookTextType_id = $request['book_text_type_id'] ?? null;

        $book_access_type_id = $request['book_access_type_id'] ?? null;
        $book_file_type_id = $request['book_file_type_id'] ?? null;
        $fields_science_id = $request['fields_science_id'] ?? null;

        $book_author_id = $request['book_author_id'] ?? null;
        $status = $request['status'] ?? null;
        $keyword = $request['keyword'] ?? null;
        $book_subject_id = $request['book_subject_id'] ?? null;
        $id = $request['id'] ?? null;

        $isbn = $request['isbn'] ?? null;
        $title = $request['title'] ?? null;
        $muallif = $request['muallif'] ?? null;
        $location_index = $request['location_index'] ?? null;
        $perPage = 15;

        $current_user = Auth::user()->profile;

        if ($book_bookType_id != null && $book_bookType_id > 0) {
            $q->where('books_type_id', '=', $book_bookType_id);
        }

        if ($organization_id != null) {
            $q->where('organization_id', $organization_id);
        } else {
            $q->where('organization_id', $current_user->organization_id);
        }

        if ($book_bookLanguage_id != null && $book_bookLanguage_id > 0) {
            $q->where('book_language_id', '=', $book_bookLanguage_id);
        }

        if ($dc_date != null && $dc_date > 0) {
            $q->where('dc_date', '=', $dc_date);
        }
        if ($book_bookText_id != null && $book_bookText_id > 0) {
            $q->where('book_text_id', '=', $book_bookText_id);
        }
        if ($book_bookTextType_id != null && $book_bookTextType_id > 0) {
            $q->where('book_text_type_id', '=', $book_bookTextType_id);
        }
        if ($book_access_type_id != null && $book_access_type_id > 0) {
            $q->where('book_access_type_id', '=', $book_access_type_id);
        }
        if ($book_file_type_id != null && $book_file_type_id > 0) {
            $q->where('book_file_type_id', '=', $book_file_type_id);
        }

        if ($book_subject_id != null && $book_subject_id > 0) {
            $q->where('subject_id', '=', $book_subject_id);
        }

        if ($fields_science_id != null && $fields_science_id > 0) {
            $dc_subjects = \App\Models\BookSubject::GetTitleById($fields_science_id);
            $q->whereJsonContains('dc_subjects', $dc_subjects);
        }

        if ($book_author_id != null && $book_author_id > 0) {
            $author = \App\Models\Author::GetTitleById($book_author_id);
            $q->whereJsonContains('dc_authors', $author);

        }

        if ($status != null) {
            if ($status > 2) {
                if ($status == 3) {
                    $q->where('full_text_path', '<>', "");
                }
                if ($status == 4) {
                    $q->where('dc_source', '<>', "");
                }

            } else {
                $q->where('status', '=', $status);
            }
        } else {
            $status = "1";
        }
        if ($keyword != null) {
            $q->where(function ($query) use ($keyword) {
                $query->orWhere('dc_authors', 'LIKE', "%$keyword%")
                    ->orWhere('dc_title', 'LIKE', "%$keyword%")
                    ->orWhere('location_index', 'LIKE', "%$keyword%")
                    ->orWhere('dc_UDK', 'LIKE', "%$keyword%")
                    ->orWhere('dc_BBK', 'LIKE', "%$keyword%")
                    ->orWhere('ISBN', 'LIKE', "%$keyword%")
                    ->orWhere('extra1', 'LIKE', "%$keyword%")
                    ->orWhere('dc_description', 'LIKE', "%$keyword%")
                    ->orWhere('published_year', 'LIKE', "%$keyword%")
                    ->orWhereHas('extraAuthorBooks', function ($q2) use ($keyword) {
                        $q2->where('name', 'LIKE', "%$keyword%");
                    });
            });
        }

        if ($id != null && $id > 0) {

            $q->where('id', '=', $id);
        }

        if ($isbn != null && $isbn > 0) {
            $q->where('ISBN', '=', $isbn);
        }
        if ($title != "") {
            $q->where('dc_title', 'LIKE', '%' . trim($title) . '%');
        }

//        if ($muallif != "") {
//            $q->where('extra1', 'LIKE', "%$muallif%")
//                ->orWhere(function ($query) use ($muallif) {
//                    $query->orWhere('dc_authors', 'LIKE', '%' . $muallif . '%');
//                });
//        }

        if ($location_index != "") {
            $q->where('location_index', '=', $location_index);
        }
        $page = $request['page'] ?? 1;

        $paginator = $q->orderBy('id', 'desc')->paginate($perPage, ['*'], 'page', $page);

        $collection = $paginator->getCollection()->map(function ($item) use ($page) {
            $item->page_number = $page;

            return $item;
        });

        return $collection;

//        $page = request()->get('page', 1); // joriy sahifa
//
//        $perPage = 15;         // fallback agar null bo‘lsa
//        return $q->orderBy('id', 'desc')->orderBy('id', 'desc')->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Chunk size for processing
     */
    public function chunkSize(): int
    {
        return 1000; // adjust as needed
    }


    public function map($book): array
    {
        $createdAt = $book->created_at
            ? $book->created_at->format('Y-m-d')
            : null;
        // Collect inventar numbers (already eager loaded)
        $inventarNumbers = $book->inventars->pluck('inventar_number')->implode(', ');
        $inventarCount = $book->inventars->count();

        return [
            $book->id,
            html_entity_decode(strip_tags(Book::GetBibliographicById($book->id))),
            $createdAt,
            $inventarNumbers,
            $inventarCount,
            number_format(intval($book->price), 0, ',', ' '),
            number_format(intval($inventarCount) * intval($book->price), 0, ',', ' '),
        ];
    }


    /**
     * @return \Illuminate\Support\Collection
     */
    public function headings(): array
    {
        return [
            'Id',
            __('Bibliographic record'),
            __('Created At'),
            __('Inventar Numbers'),
            __('Copies'),
            __('Price'),
            __('Total price')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],

            // Styling a specific cell by coordinate.
            'B' => ['font' => ['italic' => true]],

            // Styling an entire column.
            'F' => ['font' => ['size' => 16]],
        ];
    }
}
