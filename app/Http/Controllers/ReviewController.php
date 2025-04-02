<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the reviews.
     */
    public function index(Request $request): View
    {
        $query = Review::query();
    
        // Handle sorting
        $sort = $request->input('sort', 'date'); // Default sort by date
        $direction = $request->input('direction', 'desc'); // Default direction is descending
        
        switch ($sort) {
            case 'property_title':
                $query->join('properties', 'reviews.property_id', '=', 'properties.id')
                    ->select('reviews.*')
                    ->orderBy('properties.title', $direction);
                break;
            case 'user_name':
                $query->join('users', 'reviews.user_id', '=', 'users.id')
                    ->select('reviews.*')
                    ->orderBy('users.name', $direction);
                break;
            case 'rating':
                $query->orderBy('rating', $direction);
                break;
            case 'comment':
                $query->orderBy('comment', $direction);
                break;
            case 'date':
            default:
                $query->orderBy('date', $direction);
                break;
        }
        
        $reviews = $query->paginate(3);
        
        return view('reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new review.
     */
    public function create(): View
    {
        $properties = Property::all();
        
        return view('reviews.create', compact('properties'));
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'comment' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'date' => 'required|date',
        ]);

        Review::create([
            'user_id' => 1,
            'property_id' => $request->property_id,
            'comment' => $request->comment,
            'rating' => $request->rating,
            'date' => $request->date,
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Review created successfully.');
    }

    /**
     * Display the specified review.
     */
    public function show(Review $review): View
    {
        return view('reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified review.
     */
    public function edit(Review $review): View
    {
        // Check if the authenticated user is the owner of this review
        // $this->authorize('update', $review);
        
        $properties = Property::all();
        
        return view('reviews.edit', compact('review', 'properties'));
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, Review $review): RedirectResponse
    {
        // Check if the authenticated user is the owner of this review
        // $this->authorize('update', $review);
        
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'comment' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'date' => 'required|date',
        ]);

        $review->update([
            'property_id' => $request->property_id,
            'comment' => $request->comment,
            'rating' => $request->rating,
            'date' => $request->date,
        ]);

        return redirect()->route('reviews.index')
            ->with('success', 'Review updated successfully.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Review $review): RedirectResponse
    {
        // Check if the authenticated user is the owner of this review
       // $this->authorize('delete', $review);
        
        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}