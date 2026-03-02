<?php

namespace App\Services;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BookFilterService
{

    /**
     * Asosiy filter funksiyasi
     */
    public function applyFilters(Builder $q, $request, $current_user)
    {
        $this->filterByOrganization($q, $request, $current_user);
        $this->filterBySimpleFields($q, $request);
        $this->filterByJsonFields($q, $request);
        $this->filterByKeyword($q, $request);

        return $q;
    }

    /**
     * Tashkilot bo‘yicha filtrlash
     */
    private function filterByOrganization(Builder $q, $request, $current_user)
    {
        if (!empty($organization_id) && $organization_id > 0) {
            $q->where('organization_id', $organization_id);
        } else {
            $q->where('organization_id', $current_user->organization_id);
        }
    }

    /**
     * Oddiy maydonlar bo‘yicha filter
     */
    private function filterBySimpleFields(Builder $q, $request)
    {
        $fields = [
            'books_type_id',
            'book_language_id',
            'book_text_id',
            'book_text_type_id',
            'book_access_type_id',
            'book_file_type_id',
            'subject_id',
            'subject_id',
            'dc_date',
            'id',
            'ISBN',
        ];

        foreach ($fields as $field) {
            $value = trim($request->get($field));

            if (!empty($value)) {
                $q->where($field, $value);
            }
        }

        // Title
        if ($request->filled('title')) {
            $q->where('dc_title', 'LIKE', '%' . trim($request->title) . '%');
        }

        if ($request->filled('isbn')) {
            $q->where('ISBN', '=', $request->isbn);
        }
        if ($request->filled('muallif')) {
            $muallif = $request->muallif;
            $q->where('extra1', '=', $muallif)
                ->orWhere(function ($query) use ($muallif) {
                    $query->orWhere('dc_authors', '=',  $muallif);
                });
        }


        // Location Index
        if ($request->filled('location_index')) {
            $q->where('location_index', '=', trim($request->location_index));
        }

        // Status
        if ($request->filled('status')) {
            $status = trim($request->get('status'));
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
            $q->where('status', '=', 1);
        }
    }

    /**
     * JSON maydonlar uchun filter (mualliflar, fanlar)
     */
    private function filterByJsonFields(Builder $q, $request)
    {
        // Fan (dc_subjects)
        if ($request->filled('fields_science_id')) {
            $dc_subjects = \App\Models\BookSubject::GetTitleById($request->fields_science_id);
            $q->whereJsonContains('dc_subjects', $dc_subjects);
        }

        // Mualliflar (dc_authors)
        if ($request->filled('book_author_id')) {
            $author = \App\Models\Author::GetTitleById($request->book_author_id);
            $q->whereJsonContains('dc_authors', $author);
        }
    }

    /**
     * Keyword bo‘yicha qidiruv
     */
    private function filterByKeyword(Builder $q, $request)
    {
        $keyword = trim($request->get('keyword'));

        if (!empty($keyword)) {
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
    }

}
