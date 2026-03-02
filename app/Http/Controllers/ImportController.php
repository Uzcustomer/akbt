<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookAccessType;
use App\Models\BookFileType;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookSubject;
use App\Models\BookText;
use App\Models\BookTextType;
use App\Models\Import;
use App\Models\Subject;
use App\Models\Where;
use App\Models\Who;
use Illuminate\Http\Request;

/**
 * Class ImportController
 * @package App\Http\Controllers
 */
class ImportController extends Controller
{
    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {
        // $biblioRecords = Bibliographicrecord::whereBetween('id', [18370, 18500])->get();
        // $biblioRecords = Bibliographicrecord::where('id', '>', 18500)->get();
        // $biblioRecords = \DB::table('bibliographicrecords')->whereRaw('id < 3532')->get();
        // dd($biblioRecords);
        $data = [];

        // foreach ($biblioRecords as $k => $biblioRecord) {
        //     $res = Import::GetArrayFromIsoArmatPP($biblioRecord->record);

        //     if ($res === false) {
        //         $err = "INCORRECT_FORMAT";
        //         break;
        //     }
        //     $data = [];

        //     $data['price'] = 0;
        //     $data['status'] = 1;
        //     $data['published_year'] = null;
        //     $data['title'] = null;
        //     $data['published_city'] = null;
        //     $data['publisher'] = null;



        //     if (isset($res['20'])) {
        //         if (isset($res['20']['c'])) {
        //             $data['price'] = $res['20']['c'];
        //         }
        //         if (isset($res['20']['a'])) {
        //             $data['ISBN'] = $res['20']['a'];
        //         }
        //     }

        //     // if (isset($res['40'])) {
        //     //     if (isset($res['40']['b'])) {
        //     //         $data['price'] = $res['40']['b'];
        //     //     }

        //     // }
        //     // if (isset($res['675']) && isset($res['675']['3'])) {
        //     //     $UDK = substr(Import::converting($res['675'][3][0]), 1);
        //     //     $data['UDK'] = $UDK;
        //     // }

        //     if (isset($res['90'])) {
        //         if (isset($res['90']['x'])) {
        //             $data['authors_mark'] = $res['90']['x'];
        //         }
        //         if (isset($res['90']['a'])) {
        //             $data['location_index'] = $res['90']['a'];
        //         }
        //     }
        //     $all_authors = null;
        //     if (isset($res['100'])) {
        //         if (isset($res['100']['a'])) {
        //             $all_authors .= $res['100']['a'];
        //         }
        //     }
        //     if (isset($res['245'])) {
        //         if (isset($res['245']['a'])) {
        //             $data['title'] = $res['245']['a'];
        //         }
        //     }
        //     if (isset($res['260'])) {
        //         if (isset($res['260']['a'])) {
        //             $data['published_city'] = $res['260']['a'];
        //         }
        //         if (isset($res['260']['b'])) {
        //             $data['publisher'] = $res['260']['b'];
        //         }
        //         if (isset($res['260']['c'])) {
        //             $data['published_year'] = $res['260']['c'];
        //         }
        //     }

        //     if (isset($res['520'])) {
        //         if (isset($res['520']['a'])) {
        //             $data['description'] = trim($res['520']['a']);
        //         }
        //     }

        //     if (isset($res['700'])) {
        //         if (isset($res['700']['a'])) {
        //             $all_authors .=  trim($res['700']['a']);
        //         }
        //     }

        //     $data['authors'] = json_encode(explode(';', $all_authors));
        //     $data['extra1'] = json_encode($res);
        //     $data['extra4'] = $biblioRecord->id;

        //     // $old_data = Import::where('title', '=', $data['title'])->where('published_year', '=', $data['published_year'])->where('published_city', '=', $data['published_city'])->where('publisher', '=', $data['publisher'])->first();
        //     $old_data = Import::where('extra4', '=', $biblioRecord->id)->first();


        //     if ($old_data == null) {
        //         $data['status'] = 1;
        //         $import = Import::create($data);
        //     }
        //     //  else {
        //     //     $old_data->update($data);
        //     // }

        //     // $res = getArrayFromArmatPlus($biblioRecord->record);
        //     // $collection = Collection::fromString($biblioRecord->record);
        //     // dd($biblioRecord->record);


        //     // if ($res === false) {
        //     //     $err = "INCORRECT_FORMAT";
        //     //     break;
        //     // }
        //     // Import::importData($res, "irbis_2013");


        // }

        // MarcImportProcess::dispatch("str", "from_armatplus");


        $keyword = trim($request->get('keyword'));

        $perPage = 20;
        $id = trim($request->get('id'));
        $status = $request->input('status', 99);

        $name = trim($request->get('name'));
        $publisher = trim($request->get('publisher'));
        $publisher_city = trim($request->get('publisher_city'));
        $published_year = trim($request->get('date'));
        $isbn = trim($request->get('isbn'));

        $q = Import::query();

        if (!empty($id)) {
            $q->where('id', '=', $id);
        }
        if ($status != null && $status != 99) {

            $q->where('status', '=', $status);
        }

        if (!empty($name)) {
            $q->where('title', 'LIKE', "%$name%");
        }

        if (!empty($publisher)) {
            $q->where('publisher', 'LIKE', "%$publisher%");
        }

        if (!empty($publisher_city)) {
            $q->where('published_city', 'LIKE', "%$publisher_city%");
        }
        if (!empty($published_year)) {
            $q->where('published_year', '=', $published_year);
        }
        if (!empty($isbn)) {
            $q->where('ISBN', 'LIKE', "%$isbn%");
        }

        if ($keyword != null) {
            // $q->whereJsonContains('authors', 'LIKE', "%$keyword%");
            // $q->orWhereRaw("lower(authors) like ?", ['%'.strtolower($keyword).'%']);
            $q->where('authors', 'like', '%"' . $keyword . '"%');
            $q->orWhere('authors', 'like', "%$keyword%");
        }

        // $imports = Import::orderBy('status', 'asc')->paginate($perPage);
        $imports = $q->orderBy('id', 'desc')->paginate(20);

        return view('import.index', compact('imports', 'keyword', 'id', 'status', 'name', 'publisher', 'publisher_city', 'published_year', 'isbn'))
            ->with('i', (request()->input('page', 1) - 1) * $imports->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $import = new Import();
        return view('import.create', compact('import'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(
            Import::rules(),
            [
                'file.required' =>  __('The :attribute field is required.'),
            ],
            [
                'file' => __('Fayl'),
            ]
        );

        Import::GetData($request);
        // $import = Import::create(Import::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('imports.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $import = Import::find($id);

        return view('import.show', compact('import'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function edit($language, $id)
    {

        $import = Import::find($id);

        $book = new Book();
        $bookSubjects = BookSubject::getCache(function () {
                return BookSubject::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            });
        $bookAuthors = Author::getCache(function () {
            return Author::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTypes = BooksType::getCache(function () {
            return BooksType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $bookLanguages = BookLanguage::getCache(function () {
                return BookLanguage::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            });
        $bookTexts = BookText::getCache(function () {
                return BookText::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            });
        $bookTextTypes =  BookTextType::getCache(function () {
            return BookTextType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookAccessTypes = BookAccessType::getCache(function () {
            return BookAccessType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookFileTypes = BookFileType::getCache(function () {
            return BookFileType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $subjects = Subject::getCache(function () {
            return Subject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $wheres = Where::getCache(function () {
            return Where::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $whos =  Who::getCache(function () {
            return Who::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $book->dc_title = ($import->title) ? $import->title : $import->id;
        $book->dc_UDK = $import->UDK;
        $book->dc_publisher = $import->publisher;
        $book->dc_published_city = $import->published_city;
        $book->dc_date = $import->published_year;
        $book->published_year = $import->published_year;
        $book->dc_description = $import->description;
        $book->authors_mark = $import->authors_mark;

        $book->ISBN = $import->ISBN;
        $book->full_text_path = $import->full_text_path;
        $book->file_format = $import->file_format;
        $book->file_format_type = $import->file_format_type;
        $book->file_size = $import->file_size;
        $book->betlar_soni = $import->betlar_soni;
        $book->price = $import->price;
        $book->dc_authors = \App\Models\Author::GetIdByJsonName($import->authors);
        $resource = null;

        return view('book.create', compact( 'resource','import', 'book', 'bookSubjects', 'bookAuthors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'bookFileTypes', 'subjects', 'wheres', 'whos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Import $import
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, Import $import)
    {

        request()->validate(Import::rules());

        $import->update(Import::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('imports.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        // $import = Import::find($id)->delete();
        $import = Import::find($id);
        $import->status = 0;
        $import->save();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('imports.index', app()->getLocale());
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function delete($language, $id, Request $request)
    {
        $type = $request->input('type');

        // BooksType::find($id)->delete();
        $book = Import::find($id);
        if ($type == 'DELETE') {
            Import::find($id)->delete();
            // $booksType->isActive=false;
            // $booksType->Save();
            toast(__('Deleted successfully.'), 'info');
            return back();
        } else {
            return view('imports.show', compact('book'));
        }
    }
}
