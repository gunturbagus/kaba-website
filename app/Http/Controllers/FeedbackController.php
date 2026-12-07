<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Product;
use Illuminate\Http\Request;

/** FR-13: pelanggan mengirim rating dan komentar. */
class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with(['user', 'product'])->where('is_visible', true)->latest()->get();

        return view('feedback', [
            'feedbacks' => $feedbacks,
            'rata' => $feedbacks->avg('rating'),
            'produk' => Product::aktif()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        Feedback::create($data + ['user_id' => $request->user()->id, 'is_visible' => true]);

        return redirect()->route('feedback.index')->with('ok', 'Terima kasih atas feedback Anda.');
    }
}
