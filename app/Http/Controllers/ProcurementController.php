<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\RawMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Procurement::with(['rawMaterial', 'requester', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $procurements = $query->latest('procurement_date')->latest('id')->paginate(10)->withQueryString();

        return view('procurements.index', compact('procurements'));
    }

    public function create(): View
    {
        return view('procurements.create', [
            'procurement' => new Procurement([
                'procurement_date' => now()->toDateString(),
                'status' => 'requested',
                'qty_accepted' => 0,
                'qty_rejected' => 0,
                'total_cost' => 0,
            ]),
            'materials' => RawMaterial::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:procurements,code'],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'procurement_date' => ['required', 'date'],
            'supplier' => ['nullable', 'string', 'max:120'],
            'qty_requested' => ['required', 'numeric', 'min:0.01'],
            'qty_accepted' => ['nullable', 'numeric', 'min:0'],
            'qty_rejected' => ['nullable', 'numeric', 'min:0'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'receipt_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'no_receipt_note' => ['nullable', 'string', 'max:255'],
            'quality_note' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['requested', 'purchased', 'received'])],
        ]);

        if (! $request->hasFile('receipt_photo') && empty($validated['no_receipt_note']) && $validated['status'] !== 'requested') {
            return back()
                ->withErrors(['no_receipt_note' => 'Wajib unggah foto nota atau isi catatan alasan tanpa nota.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $validated) {
            $qtyAccepted = (float) ($validated['qty_accepted'] ?? 0);
            $qtyRejected = (float) ($validated['qty_rejected'] ?? 0);
            $photoPath = $request->hasFile('receipt_photo')
                ? $request->file('receipt_photo')->store('receipts', 'public')
                : null;

            Procurement::create([
                'code' => $validated['code'],
                'raw_material_id' => $validated['raw_material_id'],
                'requested_by' => $request->user()->id,
                'approved_by' => $validated['status'] === 'received' ? $request->user()->id : null,
                'procurement_date' => $validated['procurement_date'],
                'supplier' => $validated['supplier'] ?? null,
                'qty_requested' => $validated['qty_requested'],
                'qty_accepted' => $qtyAccepted,
                'qty_rejected' => $qtyRejected,
                'total_cost' => $validated['total_cost'] ?? 0,
                'receipt_photo' => $photoPath,
                'no_receipt_note' => $validated['no_receipt_note'] ?? null,
                'quality_note' => $validated['quality_note'] ?? null,
                'status' => $validated['status'],
            ]);

            if ($validated['status'] === 'received' && $qtyAccepted > 0) {
                $material = RawMaterial::whereKey($validated['raw_material_id'])
                    ->lockForUpdate()
                    ->firstOrFail();
                $material->increment('current_stock', $qtyAccepted);
            }
        });

        return redirect()->route('procurements.index')
            ->with('success', 'Data pengadaan bahan baku berhasil disimpan.');
    }

    public function show(Procurement $procurement): View
    {
        $procurement->load(['rawMaterial', 'requester', 'approver']);
        return view('procurements.show', compact('procurement'));
    }

    public function edit(Procurement $procurement): View
    {
        return view('procurements.edit', [
            'procurement' => $procurement,
            'materials' => RawMaterial::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Procurement $procurement): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('procurements', 'code')->ignore($procurement->id)],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'procurement_date' => ['required', 'date'],
            'supplier' => ['nullable', 'string', 'max:120'],
            'qty_requested' => ['required', 'numeric', 'min:0.01'],
            'qty_accepted' => ['nullable', 'numeric', 'min:0'],
            'qty_rejected' => ['nullable', 'numeric', 'min:0'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'receipt_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'no_receipt_note' => ['nullable', 'string', 'max:255'],
            'quality_note' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['requested', 'purchased', 'received'])],
        ]);

        DB::transaction(function () use ($request, $validated, $procurement) {
            $oldAccepted = $procurement->status === 'received' ? (float) $procurement->qty_accepted : 0.0;
            $newAccepted = $validated['status'] === 'received' ? (float) ($validated['qty_accepted'] ?? 0) : 0.0;

            if ($oldAccepted > 0) {
                $oldMaterial = RawMaterial::whereKey($procurement->raw_material_id)->lockForUpdate()->firstOrFail();
                $oldMaterial->decrement('current_stock', $oldAccepted);
            }

            $photoPath = $procurement->receipt_photo;
            if ($request->hasFile('receipt_photo')) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $request->file('receipt_photo')->store('receipts', 'public');
            }

            $procurement->update([
                'code' => $validated['code'],
                'raw_material_id' => $validated['raw_material_id'],
                'approved_by' => $validated['status'] === 'received' ? $request->user()->id : $procurement->approved_by,
                'procurement_date' => $validated['procurement_date'],
                'supplier' => $validated['supplier'] ?? null,
                'qty_requested' => $validated['qty_requested'],
                'qty_accepted' => (float) ($validated['qty_accepted'] ?? 0),
                'qty_rejected' => (float) ($validated['qty_rejected'] ?? 0),
                'total_cost' => $validated['total_cost'] ?? 0,
                'receipt_photo' => $photoPath,
                'no_receipt_note' => $validated['no_receipt_note'] ?? null,
                'quality_note' => $validated['quality_note'] ?? null,
                'status' => $validated['status'],
            ]);

            if ($newAccepted > 0) {
                $newMaterial = RawMaterial::whereKey($validated['raw_material_id'])->lockForUpdate()->firstOrFail();
                $newMaterial->increment('current_stock', $newAccepted);
            }
        });

        return redirect()->route('procurements.index')
            ->with('success', 'Data pengadaan bahan baku berhasil diperbarui.');
    }

    public function destroy(Procurement $procurement): RedirectResponse
    {
        DB::transaction(function () use ($procurement) {
            if ($procurement->status === 'received' && (float) $procurement->qty_accepted > 0) {
                $material = RawMaterial::whereKey($procurement->raw_material_id)->lockForUpdate()->first();
                if ($material) {
                    $material->decrement('current_stock', (float) $procurement->qty_accepted);
                }
            }

            if ($procurement->receipt_photo) {
                Storage::disk('public')->delete($procurement->receipt_photo);
            }

            $procurement->delete();
        });

        return redirect()->route('procurements.index')
            ->with('success', 'Data pengadaan berhasil dihapus.');
    }
}