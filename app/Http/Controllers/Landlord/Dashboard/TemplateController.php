<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Domain\Landlord\Dashboard\Web\Template\DTO\TemplateDTO;
use App\Domain\Landlord\Dashboard\Web\Template\Services\Interfaces\ITemplateService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Landlord\UpdateTemplateRequest;
use App\Models\Template;
use App\Models\TemplatePalette;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function __construct(
        protected ITemplateService $templateService
    ) {}

    public function index()
    {
        $templates = $this->templateService->listAll();

        return view('landlord.templates.index', compact('templates'));
    }

    public function edit(Template $template)
    {
        $template = $this->templateService->findForEdit((int) $template->id);

        return view('landlord.templates.edit', compact('template'));
    }

    public function update(UpdateTemplateRequest $request, Template $template)
    {
        $data = (array) TemplateDTO::fromRequest($request->validated());
        $this->templateService->updateTemplate((int) $template->id, $data);

        return redirect()
            ->route('landlord.templates.index')
            ->with('success', 'Template updated successfully.');
    }

    public function updatePalette(Request $request, Template $template, TemplatePalette $palette)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $this->templateService->updatePalette($template, $palette, [
            'name' => $validated['name'],
            'is_active' => $request->boolean('is_active'),
            'is_default' => $request->boolean('is_default'),
        ]);

        return back()->with('success', "Palette \"{$validated['name']}\" updated.");
    }
}
