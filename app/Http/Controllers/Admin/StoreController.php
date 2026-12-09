<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StorePlan;
use App\Enums\StoreStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStorePlanRequest;
use App\Http\Requests\Admin\UpdateStoreStatusRequest;
use App\Models\Store;
use App\Services\StoreService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    /**
     * Suspend or activate the given store.
     */
    public function updateStatus(
        UpdateStoreStatusRequest $request,
        Store $store,
        StoreService $stores,
    ): RedirectResponse {
        $stores->updateStatus($store, StoreStatus::from($request->validated('status')));

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'وضعیت فروشگاه به‌روزرسانی شد.');
    }

    /**
     * Change the subscription plan of the given store.
     */
    public function updatePlan(
        UpdateStorePlanRequest $request,
        Store $store,
        StoreService $stores,
    ): RedirectResponse {
        $stores->updatePlan($store, StorePlan::from($request->validated('plan')));

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'پلن فروشگاه به‌روزرسانی شد.');
    }

    /**
     * Delete the given store when it has no accounting history.
     */
    public function destroy(Store $store, StoreService $stores): RedirectResponse
    {
        $stores->delete($store);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'فروشگاه حذف شد.');
    }
}
