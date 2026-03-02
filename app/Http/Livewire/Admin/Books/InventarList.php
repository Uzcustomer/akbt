<?php

namespace App\Http\Livewire\Admin\Books;

use App\Models\Book;
use App\Models\BookInventar;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class InventarList extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search = "", $inventarNumber = "", $perPage=20, $rfid_tag;

    public function mount($rfid_tag){
        $this->rfid_tag = $rfid_tag;
    }

    public function render()
    {
//        $q = Book::query();
        $q = BookInventar::query();


        if (!empty($this->inventarNumber)) {
            $inventar = trim($this->inventarNumber);
            $q->where('inventar_number', '=', $inventar);
        }


        if ($this->search != '') {
            $keyword = trim($this->search);

            $q->whereHas('book', function ($query) use ($keyword) {
                $query->where('dc_authors', 'LIKE', "%$keyword%")
                    ->orWhere('dc_title', 'LIKE', "%$keyword%")
                    ->orWhere('location_index', 'LIKE', "%$keyword%")
                    ->orWhere('dc_UDK', 'LIKE', "%$keyword%")
                    ->orWhere('dc_BBK', 'LIKE', "%$keyword%")
                    ->orWhere('ISBN', 'LIKE', "%$keyword%")
                    ->orWhere('extra1', 'LIKE', "%$keyword%")
                    ->orWhere('dc_description', 'LIKE', "%$keyword%")
                    ->orWhere('published_year', 'LIKE', "%$keyword%")
                    ->orWhereHas('extraAuthorBooks', function ($subQuery) use ($keyword) {
                        $subQuery->where('name', 'LIKE', "%$keyword%");
                    });
            });

        }
        $q->whereNull('rfid_tag_id');

        $current_roles = Auth::user()->getRoleNames()->toArray();
        $current_user = Auth::user()->profile;
        if ($current_user != null) {
            $q->where('organization_id', '=', $current_user->organization_id);
        }

//        $inventars = $q->with(['booksType', 'booksType.translations', 'bookLanguage', 'bookInventar', 'bookLanguage.translations', 'bookFileType', 'bookFileType.translations'])->orderBy('id', 'desc')->paginate($this->perPage);
        $inventars = $q->with(['book', 'organization', 'organization.translations', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->paginate($this->perPage);



        $data = [
            'inventars' => $inventars,
        ];

        return view('livewire.admin.books.inventar-list', $data);
    }
}
