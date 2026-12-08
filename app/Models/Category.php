<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'parent_id',
        'description',
        'image',
        'status',
        'slug'
    ];

    public function products(){
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id', 'id')
        ->withDefault();
    }
    public function children(){
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }
    public function scopeFilter(Builder $builder, $filters)
{

    if ($name = $filters['name'] ?? '') {
        $builder->where('categories.name', 'like', "%{$name}%");
    }

    if ($status = $filters['status'] ?? '') {
        $builder->where('categories.status', $status);
    }
}
    public static function rules($id = 0){
        return[
            'name'      => "required|string|min:3|max:255|unique:categories,name, $id",
            'parent_id' => [
                'nullable','int', 'exists:categories,id',
            ],
            'image' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 'dimensions:min_width=100, min_height=100',
            'status' => 'required|in:active,archived',
        ];
    }

}
