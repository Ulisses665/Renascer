<?php

namespace App\Livewire;

use App\Models\Dish;
use App\Models\Order;
use App\Models\Review;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AdminDashboard extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $origin = '';
    public string $description = '';
    public string $price = '';
    public $image;
    public ?int $editingDishId = null;

    public function addDish(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'origin' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($this->image) {
            $validated['image'] = $this->image->store('dishes', 'public');
        } else {
            unset($validated['image']);
        }

        Dish::create($validated);
        $this->reset(['name', 'origin', 'description', 'price', 'image']);
    }

    public function startEdit(int $dishId): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $dish = Dish::findOrFail($dishId);
        $this->editingDishId = $dish->id;
        $this->name = $dish->name;
        $this->origin = $dish->origin ?? '';
        $this->description = $dish->description ?? '';
        $this->price = (string) $dish->price;
        $this->image = null;
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->editingDishId = null;
        $this->reset(['name', 'origin', 'description', 'price', 'image']);
        $this->resetValidation();
    }

    public function updateDish(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $dish = Dish::findOrFail($this->editingDishId);
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'origin' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($this->image) {
            $validated['image'] = $this->image->store('dishes', 'public');
            if ($dish->image && !str_starts_with($dish->image, '/')) {
                Storage::disk('public')->delete($dish->image);
            }
        } else {
            unset($validated['image']);
        }

        $dish->update($validated);
        $this->cancelEdit();
    }

    public function deleteDish(int $dishId): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $dish = Dish::findOrFail($dishId);
        if ($dish->image && !str_starts_with($dish->image, '/')) {
            Storage::disk('public')->delete($dish->image);
        }
        $dish->delete();

        if ($this->editingDishId === $dishId) {
            $this->cancelEdit();
        }
    }

    public function confirmDelivery(int $orderId): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'delivered']);
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.admin-dashboard', [
            'isAdmin' => $user?->role === 'admin',
            'dishes' => Dish::withCount('reviews')->latest()->get(),
            'dishCount' => Dish::count(),
            'reviews' => $user?->role === 'admin'
                ? Review::with(['user', 'dish'])->latest()->get()
                : collect(),
            'orders' => $user?->role === 'admin'
                ? Order::with(['user', 'dish'])->latest()->get()
                : Order::with('dish')->where('user_id', $user?->id)->latest()->get(),
        ]);
    }
}
