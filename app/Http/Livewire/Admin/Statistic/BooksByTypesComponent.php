<?php

namespace App\Http\Livewire\Admin\Statistic;

use App\Models\BooksType;
use App\Models\Debtor;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BooksByTypesComponent extends Component
{
    public $years;
    public $bookTypeIds = [];
    public $date_from;
    public $date_to;

    public $results = [];
    public function mount()
    {
        $this->bookTypeIds = []; // or set to existing selected ids: BooksType::where(...)->pluck('id')->toArray();

        $this->date_from = date('Y-m-01');
        $this->date_to = date('Y-m-d');
    }

    public function render()
    {
        $locale = app()->getLocale();
        $this->years = range(2022, date('Y'));

        $bookTypes = Cache::remember("book_types_stat_{$locale}", 3600, function () use ($locale) {
            return BooksType::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        });
        $data = [
            'bookTypes' => $bookTypes,
        ];

        return view('livewire.admin.statistic.books-by-types-component', $data);
    }

    public function loadStats()
    {

        if (empty($this->bookTypeIds)) {
            $this->results = [];
            return;
        }

        $query = Debtor::selectRaw('
                books.books_type_id,
                DATE(debtors.created_at) as day,
                debtors.status,
                COUNT(*) as total
            ')
            ->join('books', 'books.id', '=', 'debtors.book_id')
            ->whereBetween('debtors.created_at', [
                Carbon::parse($this->date_from)->startOfDay(),
                Carbon::parse($this->date_to)->endOfDay(),
            ])
            ->whereIn('books.books_type_id', $this->bookTypeIds)
            ->groupBy('books.books_type_id', 'day', 'debtors.status')
            ->get();

        $this->results = $query->groupBy('books_type_id');
    }

}
