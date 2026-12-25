<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Services\Interfaces\IThemeChangeRequestService;
use App\Http\Controllers\Controller;
use App\Models\TenantThemeChangeRequest;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ThemeChangeRequestController extends Controller
{
    public function __construct(
        protected IThemeChangeRequestService $service
    ) {}

    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'pending');
        if (! in_array($status, ['pending', 'approved', 'rejected', 'cancelled', 'all'], true)) {
            $status = 'pending';
        }

        $requests = $this->service->listByStatus($status, 15);
        $pendingCount = $this->service->pendingCount();

        return view('landlord.theme_change_requests.index', compact('requests', 'status', 'pendingCount'));
    }

    public function approve(Request $request, TenantThemeChangeRequest $themeChangeRequest)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->service->approve($themeChangeRequest, (int) $request->user()->id, $validated['admin_note'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Theme change request approved. The cinema storefront and dashboard now use the new design.');
    }

    public function reject(Request $request, TenantThemeChangeRequest $themeChangeRequest)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->service->reject($themeChangeRequest, (int) $request->user()->id, $validated['admin_note'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Theme change request rejected.');
    }
}
