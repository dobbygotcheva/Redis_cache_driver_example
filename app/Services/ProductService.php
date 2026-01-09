<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService
{
    /**
     * Cache TTL in seconds (1 hour)
     */
    private const CACHE_TTL = 3600;

    /**
     * Get a product by ID
     * First request → DB query, result saved in Redis
     * Next requests → Redis only
     */
    public function getProduct(int $id): ?Product
    {
        $cacheKey = "product:{$id}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($id) {
            Log::info("Cache miss for product {$id}, fetching from database");
            
            return Product::find($id);
        });
    }

    /**
     * Get all products
     * First request → DB query, result saved in Redis
     * Next requests → Redis only
     */
    public function getAllProducts(): array
    {
        $cacheKey = Product::getListCacheKey();

        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            Log::info("Cache miss for product list, fetching from database");
            
            return Product::all()->toArray();
        });
    }

    /**
     * Create a new product
     * Product is saved to DB (source of truth)
     * Cache is cleared for product list
     */
    public function createProduct(array $data): Product
    {
        DB::beginTransaction();
        
        try {
            $product = Product::create($data);
            
            // Clear product list cache since we added a new product
            $this->clearProductListCache();
            
            DB::commit();
            
            Log::info("Product created: {$product->id}");
            
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update a product
     * Product is updated in DB (source of truth)
     * Cache is cleared for this specific product and product list
     */
    public function updateProduct(int $id, array $data): ?Product
    {
        DB::beginTransaction();
        
        try {
            $product = Product::find($id);
            
            if (!$product) {
                return null;
            }

            $product->update($data);
            
            // Clear cache for this specific product
            $this->clearProductCache($id);
            
            // Clear product list cache since product changed
            $this->clearProductListCache();
            
            DB::commit();
            
            Log::info("Product updated: {$id}, cache cleared");
            
            return $product->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete a product
     * Product is deleted from DB (source of truth)
     * Cache is cleared for this product and product list
     */
    public function deleteProduct(int $id): bool
    {
        DB::beginTransaction();
        
        try {
            $product = Product::find($id);
            
            if (!$product) {
                return false;
            }

            $deleted = $product->delete();
            
            // Clear cache for this specific product
            $this->clearProductCache($id);
            
            // Clear product list cache since product was deleted
            $this->clearProductListCache();
            
            DB::commit();
            
            Log::info("Product deleted: {$id}, cache cleared");
            
            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Clear cache for a specific product
     */
    private function clearProductCache(int $id): void
    {
        $cacheKey = "product:{$id}";
        Cache::forget($cacheKey);
        Log::info("Cleared cache for product: {$id}");
    }

    /**
     * Clear cache for product list
     */
    private function clearProductListCache(): void
    {
        $cacheKey = Product::getListCacheKey();
        Cache::forget($cacheKey);
        Log::info("Cleared product list cache");
    }

    /**
     * Clear all product-related cache
     * Useful for maintenance or bulk operations
     */
    public function clearAllProductCache(): void
    {
        $this->clearProductListCache();
        
        // Note: In production, you might want to track all product IDs
        // and clear them individually, or use cache tags if supported
        Log::info("Cleared all product cache");
    }
}

