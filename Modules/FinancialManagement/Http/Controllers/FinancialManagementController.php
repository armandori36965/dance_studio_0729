<?php

namespace Modules\FinancialManagement\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FinancialManagementController extends BaseController
{
    public function __construct(
        \Modules\Shared\Infrastructure\Bus\CommandBus $commandBus,
        \Modules\Shared\Infrastructure\Bus\QueryBus $queryBus,
        \Modules\Shared\Infrastructure\Bus\EventBus $eventBus
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('financialmanagement::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('financialmanagement::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('financialmanagement::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('financialmanagement::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
