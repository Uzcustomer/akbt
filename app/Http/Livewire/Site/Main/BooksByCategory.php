<?php

namespace App\Http\Livewire\Site\Main;

use App\Models\Book;
use App\Models\BooksType;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Livewire\WithPagination;


class BooksByCategory extends Component
{
    use WithPagination;

    public $book_type_id = null;

    public function render()
    {
        $cacheKey = "books_list_{$this->book_type_id}_page_" . ($this->page ?? 1);

        // Agar cache bo'lsa shu qaytadi
        $books = Cache::remember($cacheKey, now()->addHours(12), function () {
            $query = Book::active()
                ->with(['booksType', 'booksType.translations'])
                ->latest();

            if ($this->book_type_id) {
                $query->where('books_type_id', $this->book_type_id);
            }

            return $query->paginate(12);
        });
        $locale = app()->getLocale();

        $bookTypes = Cache::remember("books_types_site_{$locale}", now()->addDays(2), function () use ($locale) {
            return BooksType::with('translations')
                ->active()
                ->translatedIn($locale)
                ->listsTranslations('title')
                ->paginate(6);
        });

        return view('livewire.site.main.books-by-category', [
            'books' => $books,
            'bookTypes' => $bookTypes
        ]);
    }


    public function getBooks($id)
    {
        $this->book_type_id = (int) $id;
        $this->resetPage(); // Pagination qaytadi
    }

}
