<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookInventar;
use App\Models\BooksType;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return string
     */
    public function index($language, Request $request)
    {

        $roles = Auth::user()->getRoleNames()->toArray();
        if ($roles == []) {
            return redirect()->route('welcome', app()->getLocale());
        }
        $locale = app()->getLocale();
        $cacheTime = 86400; // 1 day in seconds

        if (in_array("SuperAdmin", $roles) || in_array("Admin", $roles) || in_array("Manager", $roles) || in_array("Accountant", $roles)) {

            $rolesWithUsersCount = Cache::remember("roles_with_users_count", $cacheTime, function () {
                return Role::withCount('users')->get();
            });
//            $new_users = User::orderBy('id', 'desc')->with('profile')->limit(6)->get();
//            $new_books = Book::active()->orderBy('id', 'desc')->with('BooksType')->with('BooksType.translations')->limit(3)->get();
//            $new_orders = Order::active()->orderBy('id', 'desc')->limit(5)->get();

            $new_users = Cache::remember("new_users_6", $cacheTime, function () {
                return User::orderBy('id', 'desc')->with('profile')->limit(6)->get();
            });

            $new_books = Cache::remember("new_books_3", $cacheTime, function () {
                return Book::active()->orderBy('id', 'desc')->with('BooksType')->with('BooksType.translations')->limit(3)->get();
            });

            $new_orders = Cache::remember("new_orders_5", $cacheTime, function () {
                return Order::active()->orderBy('id', 'desc')->limit(5)->get();
            });

            $year = trim($request->get('year')) ?: date('Y');
            if (!is_numeric($year) || $year < 2022) {
                $year = date('Y');
            }

            $months = BooksType::getMonths();
            $years = range(2022, strftime("%Y", time()));
            // Dashboard counts caching
            $total_books = Cache::remember("dashboard_total_books", $cacheTime, function () {
                return Book::count();
            });


            $total_books_all = Cache::remember("dashboard_total_books_all", $cacheTime, function () {
                return Book::totalAll(); // your custom method
            });
            $total_book_copies = Cache::remember("dashboard_total_book_copies", $cacheTime, function () {
                return BookInventar::bookActive()->count();
            });


            $total_users = Cache::remember("dashboard_total_users", $cacheTime, function () {
                return User::active()->count();
            });

            $total_pdf_books = Cache::remember("dashboard_total_pdf_books", $cacheTime, function () {
                return Book::scopeTotalAllPdf();
            });

            $total_external_links = Cache::remember("dashboard_total_external_links", $cacheTime, function () {
                return Book::scopeTotalAllDcSourcePdf();
            });

            return view('home', compact(
                'new_users',
                'new_books',
                'new_orders',
                'months',
                'years',
                'year',
                'rolesWithUsersCount',
                'total_books',
                'total_books_all',
                'total_book_copies',
                'total_users',
                'total_pdf_books',
                'total_external_links'
            ));
        } elseif (in_array("Author", $roles)) {
            return app()->getLocale() . '/admin/sisauthor';
        } elseif (in_array("Reader", $roles)) {
            return view('reader.dashboard');
        } elseif (in_array("User", $roles)) {
            return view('reader.dashboard');
        }
    }
}
