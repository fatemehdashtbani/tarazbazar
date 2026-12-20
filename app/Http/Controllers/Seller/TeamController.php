<?php

namespace App\Http\Controllers\Seller;

use App\Enums\StorePermission;
use App\Enums\StoreRole;
use App\Http\Controllers\Concerns\ResolvesCurrentStore;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\AddTeamMemberRequest;
use App\Http\Requests\Seller\UpdateTeamMemberRequest;
use App\Models\Store;
use App\Models\StoreMembership;
use App\Services\StoreMembershipService;
use App\Support\AdminStoreAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    use ResolvesCurrentStore;

    /**
     * Display the members of the current store.
     */
    public function index(Request $request): View
    {
        $store = $this->currentStore($request);

        return view('seller.team.index', [
            'store' => $store,
            'memberships' => $store->memberships()
                ->with('user')
                ->orderByRaw("case when role = 'owner' then 0 else 1 end")
                ->orderBy('id')
                ->get(),
            'roles' => StoreRole::cases(),
            'assignableRoles' => StoreRole::assignable(),
            'canManage' => AdminStoreAccess::activeStore($request) !== null
                || $request->user()->canDoInStore($store, StorePermission::MembersManage),
        ]);
    }

    /**
     * Add an existing user to the current store.
     */
    public function store(
        AddTeamMemberRequest $request,
        StoreMembershipService $memberships,
    ): RedirectResponse {
        $memberships->add(
            $this->currentStore($request),
            $request->user(),
            $request->validated('email'),
            StoreRole::from($request->validated('role')),
        );

        return redirect()
            ->route('seller.team.index')
            ->with('status', 'عضو جدید به فروشگاه اضافه شد.');
    }

    /**
     * Change the role of the given member.
     */
    public function update(
        UpdateTeamMemberRequest $request,
        StoreMembership $membership,
        StoreMembershipService $memberships,
    ): RedirectResponse {
        $store = $this->memberOfCurrentStore($request, $membership);

        $memberships->changeRole(
            $store,
            $request->user(),
            $membership,
            StoreRole::from($request->validated('role')),
        );

        return redirect()
            ->route('seller.team.index')
            ->with('status', 'نقش عضو به‌روزرسانی شد.');
    }

    /**
     * Remove the given member from the current store.
     */
    public function destroy(
        Request $request,
        StoreMembership $membership,
        StoreMembershipService $memberships,
    ): RedirectResponse {
        $store = $this->memberOfCurrentStore($request, $membership);

        $memberships->remove($store, $request->user(), $membership);

        return redirect()
            ->route('seller.team.index')
            ->with('status', 'عضو از فروشگاه حذف شد.');
    }

    /**
     * Resolve the membership only when it belongs to the current store (ACL-007).
     */
    private function memberOfCurrentStore(Request $request, StoreMembership $membership): Store
    {
        $store = $this->currentStore($request);

        abort_unless((int) $membership->store_id === (int) $store->getKey(), 404);

        return $store;
    }
}
