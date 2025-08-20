<?php

namespace Modules\SystemAdministration\Http\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SystemAdministrationController extends BaseController
{
    public function __construct(
        \Modules\Shared\Application\CommandBus $commandBus,
        \Modules\Shared\Application\QueryBus $queryBus,
        \Modules\Shared\Application\EventBus $eventBus,
        \Modules\Shared\Infrastructure\Security\PermissionService $permissionService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('systemadministration::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('systemadministration::create');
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
        return view('systemadministration::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('systemadministration::edit');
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
