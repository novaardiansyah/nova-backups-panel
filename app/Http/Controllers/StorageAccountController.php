<?php

namespace App\Http\Controllers;

use App\Models\StorageAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StorageAccountController extends Controller
{
  public function update(Request $request, StorageAccount $storageAccount): RedirectResponse
  {
    Gate::authorize('update', $storageAccount);

    /** @var User $user */
    $user = $request->user();

    $validated = $request->validate([
      'name' => ['required', 'string', 'max:150'],
    ]);

    $storageAccount->update([
      'name' => trim($validated['name']),
    ]);

    return back()->with('status', "Storage account {$storageAccount->name} updated.");
  }

  public function destroy(Request $request, StorageAccount $storageAccount): RedirectResponse
  {
    Gate::authorize('delete', $storageAccount);

    /** @var User $user */
    $user = $request->user();

    if ($storageAccount->scheduleDestinations()->exists() || $storageAccount->runDestinations()->exists() || $storageAccount->uploads()->exists()) {
      return back()->withErrors(['storage' => 'Cannot delete a storage account that is used by backup profiles or runs.']);
    }

    $name = $storageAccount->name;
    $id = $storageAccount->id;
    $storageAccount->delete();

    return back()->with('status', "Storage account {$name} removed.");
  }
}
