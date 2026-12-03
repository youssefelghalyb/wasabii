<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Admin\Http\Requests\ShowcaseRequest;
use Modules\Core\Models\ShowcaseProject;
use Modules\Core\Services\ShowcaseService;

class ShowcaseController extends Controller
{
    public function __construct(private ShowcaseService $showcase) {}

    public function index()
    {
        return view('admin::showcase.index', ['projects' => ShowcaseProject::orderBy('position')->orderByDesc('id')->get()]);
    }

    public function create()
    {
        return view('admin::showcase.form', ['project' => new ShowcaseProject(['category' => 'software', 'is_published' => true])]);
    }

    public function store(ShowcaseRequest $request)
    {
        $this->showcase->create($request->payload(), $request->file('image'));

        return redirect()->route('admin.showcase.index')->with('success', 'Project added to the website.');
    }

    public function edit(ShowcaseProject $showcase)
    {
        return view('admin::showcase.form', ['project' => $showcase]);
    }

    public function update(ShowcaseRequest $request, ShowcaseProject $showcase)
    {
        $this->showcase->update($showcase, $request->payload(), $request->file('image'));

        return redirect()->route('admin.showcase.index')->with('success', 'Project updated.');
    }

    public function destroy(ShowcaseProject $showcase)
    {
        $this->showcase->delete($showcase);

        return back()->with('success', 'Project removed from the website.');
    }
}
