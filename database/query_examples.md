# Eloquent Query Examples

1. Tampilkan 5 produk dengan harga tertinggi beserta nama kategorinya:

```php
use App\Models\Product;

$topProducts = Product::with('category')
    ->orderByDesc('price')
    ->limit(5)
    ->get();

foreach ($topProducts as $product) {
    echo $product->name . ' - ' . $product->category->name . ' - ' . $product->price . PHP_EOL;
}
```

2. Tampilkan jumlah produk per kategori:

```php
use App\Models\Category;

$categoryCounts = Category::withCount('products')->get();

foreach ($categoryCounts as $category) {
    echo $category->name . ': ' . $category->products_count . PHP_EOL;
}
```

3. Tampilkan semua produk yang memiliki tag 'promo' dan stok > 0:

```php
use App\Models\Product;

$promoProducts = Product::whereHas('tags', fn ($query) =>
    $query->where('name', 'promo')
)->where('stock', '>', 0)->get();

foreach ($promoProducts as $product) {
    echo $product->name . ' (' . $product->stock . ' stok)' . PHP_EOL;
}
```
