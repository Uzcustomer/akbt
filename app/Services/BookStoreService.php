<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Import;
use App\Models\Author;
use App\Models\BookSubject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookStoreService
{
    /**
     * Kitob yaratish
     */
    public function create(array $data)
    {
        DB::beginTransaction();
        try {

            $book = Book::create($data);

            DB::commit();
            return $book;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Kitobni yangilash
     */
    public function update(Book $book, array $data)
    {
        DB::beginTransaction();
        try {
            $book->update($data);
            DB::commit();
            return $book;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Avtor va predmetlarni tayyorlab berish
     */
    public function prepareAuthorsAndSubjects($request)
    {
        $subjectsAll = [];
        $authorsAll = [];
        $extra1 = "";

        if ($request->input('dc_subjects') != null) {
            $subject = BookSubject::find($request->input('dc_subjects'));
            if ($subject) {
                $subjectsAll[0] = $subject->title;
            }
        }

        if ($request->input('dc_authors') != null) {
            $tags = explode(",", $request->input('dc_authors'));
            foreach ($tags as $k => $v) {
                $author = Author::find($v);
                if ($author == null) {
                    // yangi muallifni yaratish
                    $authorData = [];
                    foreach (config('app.locales') as $til_code => $locale) {
                        $authorData[$til_code] = [
                            'title' => $v,
                            'slug' => now()->toDateTimeString(),
                        ];
                    }
                    Author::create($authorData);
                    $authorsAll[$k] = $v;
                    $extra1 .= $v . ", ";
                } else {
                    $extra1 .= $author->title . ", ";
                    $authorsAll[$k] = $author->title;
                }
            }
        }

        return [
            'subjects' => $subjectsAll,
            'authors' => $authorsAll,
            'extra1' => $extra1,
        ];
    }

    /**
     * Rasm yoki faylni saqlash
     */
    public function uploadImage($file)
    {
        if ($file) {
            $filePath = Auth::id() . '_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('books/face/images', $filePath, 'public');
            return "books/face/images/" . $filePath;
        }
        return null;
    }

    public function uploadFullText($file, $import = null)
    {
        if ($file) {
            $filePath = Auth::id() . '_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('books/fulltext', $filePath, 'public');

            return [
                'full_text_path' => "books/fulltext/" . $filePath,
                'file_format' => $file->getClientOriginalExtension(),
                'file_format_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ];
        }

        if ($import) {
            return [
                'full_text_path' => $import->full_text_path,
                'file_format' => $import->file_format,
                'file_format_type' => $import->file_format_type,
                'file_size' => $import->file_size,
            ];
        }

        return [
            'full_text_path' => null,
            'file_format' => null,
            'file_format_type' => null,
            'file_size' => null,
        ];
    }


}
