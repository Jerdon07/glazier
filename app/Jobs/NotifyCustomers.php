<?php

namespace App\Jobs;

use App\Models\Product;
use App\Models\User;
use App\Notifications\ProductCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Queue\Queueable;

class NotifyCustomers implements ShouldQueue
{
    use Queueable;

    public function __construct() {}

    public function handle(Product $product): void
    {
        $users = User::whereHas('roles', fn (Builder $q) => $q->where('name', 'customer'))->get();
        
        foreach ($users as $user) {
            $user->notify(new ProductCreated($product));
        }
    }
}
