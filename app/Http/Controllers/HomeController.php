<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')->where('stock', '>', 0); // Only show books in stock
        $categories = Category::all();
        
        // Search functionality - trim and sanitize input
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('author', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }
        }
        
        // Filter by category
        if ($request->filled('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Sort functionality
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default: // latest
                $query->latest();
        }
        
        $books = $query->paginate(12)->withQueryString();
        
        return view('home', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        // Get related books from same category
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->limit(4)
            ->get();
            
        return view('books.show', compact('book', 'relatedBooks'));
    }

    public function about()
    {
        return view('about');
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->route('home');
        }
        
        $books = Book::with('category')
            ->where('title', 'like', '%' . $query . '%')
            ->orWhere('author', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->paginate(12);
            
        $categories = Category::all();
        
        return view('search', compact('books', 'categories', 'query'));
    }
}
