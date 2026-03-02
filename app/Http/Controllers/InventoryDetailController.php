<?php

namespace App\Http\Controllers;

use App\Models\InventoryDetail;
use Illuminate\Http\Request;

/**
 * Class InventoryDetailController
 * @package App\Http\Controllers
 */
class InventoryDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $perPage = 20;
        $inventoryDetails = InventoryDetail::orderBy('id', 'desc')->paginate($perPage);

        return view('inventory-detail.index', compact('inventoryDetails'))
            ->with('i', (request()->input('page', 1) - 1) * $inventoryDetails->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $inventoryDetail = new InventoryDetail();
        return view('inventory-detail.create', compact('inventoryDetail'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(InventoryDetail::rules());

        $inventoryDetail = InventoryDetail::create(InventoryDetail::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('inventory-details.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $inventoryDetail = InventoryDetail::find($id);

        return view('inventory-detail.show', compact('inventoryDetail'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $inventoryDetail = InventoryDetail::find($id);

        return view('inventory-detail.edit', compact('inventoryDetail'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  InventoryDetail $inventoryDetail
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, InventoryDetail $inventoryDetail)
    {

        request()->validate(InventoryDetail::rules());

        $inventoryDetail->update(InventoryDetail::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('inventory-details.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        $inventoryDetail = InventoryDetail::find($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('inventory-details.index', app()->getLocale());
    }
}
