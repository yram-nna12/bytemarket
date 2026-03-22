<?php

namespace App\Models;

class ProductModel extends BaseModel
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'seller_id',
        'title',
        'description',
        'product_feature',
        'how_it_works',
        'price',
        'category',
        'category_id',
        'subcategory_id',
        'file_path',
        'preview_path',
        'redirect_url',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getSellerProducts(int $sellerId): array
    {
        return $this->select('products.*, categories.name AS category_name, subcategories.name AS subcategory_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('subcategories', 'subcategories.id = products.subcategory_id', 'left')
            ->where('products.seller_id', $sellerId)
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
    }
}
