<?php

namespace App\Http\Controllers;

use App\Models\BookInventar;
use App\Models\Department;
use App\Models\InventoryDetail;
use App\Models\InventorySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Class InventorySessionController
 * @package App\Http\Controllers
 */
class InventorySessionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {
        $perPage = 20;
        $code = trim($request->get('code'));
        $department_id = trim($request->get('department_id'));
        $q = InventorySession::query();
        if (!empty($code)) {
            $q->orWhere('code', '=', $code);
        }
        if (!empty($department_id)) {
            $q->orWhere('department_id', '=', $department_id);
        }

        $departments = Cache::remember('departments_active_' . app()->getLocale(), 86400, function () {
            return Department::active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $inventorySessions = $q->with(['department', 'department.translations'])->orderBy('id', 'desc')->paginate($perPage);

        return view('inventory-session.index', compact('inventorySessions', 'department_id', 'departments', 'code'))
            ->with('i', (request()->input('page', 1) - 1) * $inventorySessions->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function create()
    {
        $inventorySession = new InventorySession();
        return view('inventory-session.create', compact('inventorySession'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        request()->validate(InventorySession::rules());

        $inventorySession = InventorySession::create(InventorySession::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('inventory-sessions.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function show($language, $id)
    {
        $inventorySession = InventorySession::find($id);
        $perPage = 20;
        $inventoryDetails = InventoryDetail::where('inventory_details.inventory_session_id', '=', $inventorySession->id)->orderBy('id', 'desc')->paginate($perPage);

        return view('inventory-session.show', compact('inventorySession', 'inventoryDetails'))
            ->with('i', (request()->input('page', 1) - 1) * $inventoryDetails->perPage());
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $inventorySession = InventorySession::find($id);

        return view('inventory-session.edit', compact('inventorySession'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param InventorySession $inventorySession
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, InventorySession $inventorySession)
    {

        request()->validate(InventorySession::rules());

        $inventorySession->update(InventorySession::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('inventory-sessions.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
//        $inventorySession = InventorySession::find($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('inventory-sessions.index', app()->getLocale());
    }

    public function finalize($language, $id, Request $request)
    {
        $inventorySession = InventorySession::findOrFail($id);
        $perPage = $request->get('per_page', 30);

        $departmentId = $inventorySession->department_id;

        $scannedIds = InventoryDetail::where('inventory_session_id', $inventorySession->id)
            ->pluck('book_inventar_id')
            ->toArray();

        $scannedMap = array_flip($scannedIds);

        // 2️⃣ Shu bo‘limdagi barcha BookInventar larni pagination bilan olamiz
        $inventories = BookInventar::where('deportmetn_id', $departmentId)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        $correctPlaceCount=0;
        // 3️⃣ Kitoblarning holatini aniqlash
        $inventories->getCollection()->transform(function ($item) use ($departmentId, $scannedMap, $correctPlaceCount) {
            $item->is_scanned = isset($scannedMap[$item->id]);     // RFID skan qilinganmi?

            $item->is_correct_place = $item->deportmetn_id == $departmentId; // joyi to‘g‘rimi?
            if($item->is_correct_place){
                $correctPlaceCount +=1;
            }

            return $item;
        });

        // 4️⃣ STATISTIKA — Bu juda muhim
        // Skan qilinganlar soni
//        $countScanned = count($scannedIds);
//        echo $inventories->total();
//        dd($correctPlaceCount);
        return view('inventory-session.finalize', compact('inventorySession', 'inventories'))
            ->with('i', (request()->input('page', 1) - 1) * $inventories->perPage());

    }


}
