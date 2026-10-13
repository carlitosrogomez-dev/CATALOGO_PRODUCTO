<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Brimstone',
                'quote' => 'Blood laser barrage',
                'description' => 'Replaces tears with a devastating charging blood laser that pierces enemies and obstacles.',
                'price' => 15,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'brimstone',
            ],
            [
                'name' => 'Godhead',
                'quote' => 'God tears',
                'description' => 'Grants homing tears surrounded by a damaging holy aura that radiates divine power.',
                'price' => 30,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'godhead',
            ],
            [
                'name' => 'Sacred Heart',
                'quote' => 'Homing shots + DMG up',
                'description' => 'Massive damage multiplier, homing tears, full health recovery, and an extra heart container.',
                'price' => 30,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'sacred-heart',
            ],
            [
                'name' => 'The D6',
                'quote' => 'Reroll your destiny',
                'description' => 'Rerolls all pedestals and collectibles in the room into items from the current room pool.',
                'price' => 15,
                'quality' => 4,
                'item_type' => 'Active',
                'charges' => 6,
                'item_key' => 'the-d6',
            ],
            [
                'name' => 'Magic Mushroom',
                'quote' => 'All stats up!',
                'description' => 'Increases all stats, applies a 1.5x damage multiplier, and recovers health completely.',
                'price' => 15,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'magic-mushroom',
            ],
            [
                'name' => 'Polyphemus',
                'quote' => 'Mega tears',
                'description' => 'Fires colossal tears dealing extreme damage that pierce enemies while carrying leftover force.',
                'price' => 20,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'polyphemus',
            ],
            [
                'name' => 'Mutant Spider',
                'quote' => 'Quad shot',
                'description' => 'Fires four tears simultaneously in a tight volley, overwhelming bosses with raw firepower.',
                'price' => 15,
                'quality' => 3,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'mutant-spider',
            ],
            [
                'name' => "Cricket's Head",
                'quote' => 'DMG up',
                'description' => 'Provides +0.5 flat damage, a 1.5x damage multiplier, and increased tear knockback.',
                'price' => 15,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'crickets-head',
            ],
            [
                'name' => 'Holy Mantle',
                'quote' => 'Holy shield protection',
                'description' => 'Shields Isaac by absorbing the first hit of damage received in every single room.',
                'price' => 20,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'holy-mantle',
            ],
            [
                'name' => 'Spoon Bender',
                'quote' => 'Homing tears',
                'description' => 'Imbues tears with psychic energy, bending their flight trajectory directly into foes.',
                'price' => 15,
                'quality' => 3,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'spoon-bender',
            ],
            [
                'name' => 'The Sad Onion',
                'quote' => 'Tears up',
                'description' => 'Significantly boosts fire rate (+0.7 tears up), letting Isaac weep with unrelenting speed.',
                'price' => 15,
                'quality' => 3,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'the-sad-onion',
            ],
            [
                'name' => "Guppy's Head",
                'quote' => 'Reusable fly friend',
                'description' => 'Summons between 2 and 4 aggressive blue attack flies that track down and dive-bomb enemies.',
                'price' => 10,
                'quality' => 2,
                'item_type' => 'Active',
                'charges' => 1,
                'item_key' => 'guppys-head',
            ],
            [
                'name' => "Mom's Knife",
                'quote' => 'Stab stab stab',
                'description' => 'Replaces tears with a sharp ritual knife that can be launched forward or used in melee.',
                'price' => 25,
                'quality' => 4,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'moms-knife',
            ],
            [
                'name' => 'Breakfast',
                'quote' => 'HP up',
                'description' => 'Grants one empty heart container and restores one red heart to sustain the descent.',
                'price' => 7,
                'quality' => 1,
                'item_type' => 'Passive',
                'charges' => null,
                'item_key' => 'breakfast',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
