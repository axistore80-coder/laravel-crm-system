<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $deals = Deal::where('user_id', auth()->id())
            ->with('customer')
            ->paginate(15);
        
        return view('deals.index', compact('deals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $customers = Customer::where('user_id', auth()->id())
            ->get();
        
        return view('deals.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'customer_id' => 'required|exists:customers,id',
            'stage' => 'required|in:lead,proposal,negotiation,won,lost',
            'expected_close_date' => 'nullable|date',
            'probability' => 'required|integer|min:0|max:100',
        ]);

        $validated['user_id'] = auth()->id();

        Deal::create($validated);

        return redirect()->route('deals.index')
            ->with('success', 'تم إنشاء الصفقة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Deal $deal): View
    {
        $this->authorize('view', $deal);
        
        return view('deals.show', compact('deal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Deal $deal): View
    {
        $this->authorize('update', $deal);
        
        $customers = Customer::where('user_id', auth()->id())
            ->get();
        
        return view('deals.edit', compact('deal', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'customer_id' => 'required|exists:customers,id',
            'stage' => 'required|in:lead,proposal,negotiation,won,lost',
            'expected_close_date' => 'nullable|date',
            'probability' => 'required|integer|min:0|max:100',
        ]);

        $deal->update($validated);

        return redirect()->route('deals.show', $deal)
            ->with('success', 'تم تحديث الصفقة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Deal $deal): RedirectResponse
    {
        $this->authorize('delete', $deal);

        $deal->delete();

        return redirect()->route('deals.index')
            ->with('success', 'تم حذف الصفقة بنجاح');
    }
}
