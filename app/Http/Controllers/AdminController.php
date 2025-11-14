<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();

        return view('admin.dashboard', compact('totalUsers', 'totalBooks', 'totalCategories', 'totalOrders'));
    }

    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function orders()
    {
        $orders = Order::with(['user', 'orderItems.book'])
            ->latest()
            ->paginate(15);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('admin.orders')->with('success', 'Order status updated successfully!');
    }

    public function contacts()
    {
        $contacts = Contact::with('user')
            ->latest()
            ->paginate(15);
        return view('admin.contacts', compact('contacts'));
    }

    public function replyContact(Request $request, Contact $contact)
    {
        $request->validate([
            'reply' => 'required|string|min:10'
        ]);

        $contact->update([
            'reply' => $request->reply,
            'status' => 'replied',
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.contacts')->with('success', 'Reply sent successfully!');
    }

    public function markAsRead(Contact $contact)
    {
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }

        return redirect()->route('admin.contacts');
    }

    public function payments()
    {
        $pendingPayments = Order::with(['user', 'orderItems.book'])
            ->where('payment_status', 'paid')
            ->latest('payment_date')
            ->get();

        $verifiedPayments = Order::with(['user', 'orderItems.book'])
            ->where('payment_status', 'verified')
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.payments', compact('pendingPayments', 'verifiedPayments'));
    }
}
